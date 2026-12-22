<script setup>
import { onUnmounted, ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ConfirmDeleteModal from '@/Components/ConfirmDeleteModal.vue';
import Pagination from '@/Components/Pagination.vue';
import TableActions from '@/Components/TableActions.vue';
import { useConfirmDelete } from '@/Composables/useConfirmDelete';
import { formatDate } from '@/utils/formatters';

const props = defineProps({
    empleados: {
        type: Object,
        required: true,
    },
    showingTrashed: {
        type: Boolean,
        default: false,
    },
    search: {
        type: String,
        default: '',
    },
});

const searchTerm = ref(props.search);
let searchDebounceTimer = null;

const clearSearchTimer = () => {
    if (searchDebounceTimer !== null) {
        clearTimeout(searchDebounceTimer);
        searchDebounceTimer = null;
    }
};

const runSearch = (rawTerm) => {
    const params = {};
    if (props.showingTrashed) {
        params.trashed = 1;
    }
    const trimmed = rawTerm.trim();
    if (trimmed !== '') {
        params.buscar = trimmed;
    }
    router.get('/empleados', params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const submitSearch = () => {
    clearSearchTimer();
    runSearch(searchTerm.value);
};

watch(searchTerm, (newValue) => {
    clearSearchTimer();

    if (newValue.trim() === props.search) {
        return;
    }

    searchDebounceTimer = setTimeout(() => {
        runSearch(newValue);
    }, 350);
});

watch(() => props.search, (newSearch) => {
    if (newSearch !== searchTerm.value) {
        clearSearchTimer();
        searchTerm.value = newSearch;
    }
});

onUnmounted(clearSearchTimer);

const formatMoney = (value) => Number(value).toLocaleString('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

const initials = (empleado) => {
    const a = (empleado.nombre ?? '').charAt(0);
    const b = (empleado.primer_apellido ?? '').charAt(0);
    return `${a}${b}`.toUpperCase();
};

const { deleteModal, openDeleteModal, closeDeleteModal, confirmDelete } = useConfirmDelete();

const fullName = (empleado) =>
    `${empleado.nombre} ${empleado.primer_apellido} ${empleado.segundo_apellido}`;

const softDeleteEmpleado = (empleado) => {
    openDeleteModal({
        url: `/empleados/${empleado.idempleado}`,
        title: 'Enviar a papelera',
        detail: `Empleado: ${fullName(empleado)} (se podrá restaurar desde Papelera).`,
        confirmText: 'Enviar a papelera',
    });
};

const restoreEmpleado = (empleado) => {
    router.patch(`/empleados/${empleado.idempleado}/restore`);
};

const forceDeleteEmpleado = (empleado) => {
    openDeleteModal({
        url: `/empleados/${empleado.idempleado}/force-delete`,
        title: 'Eliminar permanentemente',
        detail: `Empleado: ${fullName(empleado)}. Esta acción no se puede deshacer.`,
        confirmText: 'Eliminar definitivo',
    });
};
</script>

<template>
    <Head :title="showingTrashed ? 'Empleados en papelera' : 'Empleados'" />

    <AppLayout>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    {{ showingTrashed ? 'Empleados en papelera' : 'Empleados' }}
                </h1>
                <div class="mt-2 flex gap-2 text-sm">
                    <Link
                        href="/empleados"
                        :class="[
                            'px-3 py-1 rounded-full',
                            !showingTrashed
                                ? 'bg-slate-900 text-white'
                                : 'bg-slate-200 text-slate-700 hover:bg-slate-300',
                        ]"
                    >
                        Activos
                    </Link>
                    <Link
                        href="/empleados?trashed=1"
                        :class="[
                            'px-3 py-1 rounded-full',
                            showingTrashed
                                ? 'bg-slate-900 text-white'
                                : 'bg-slate-200 text-slate-700 hover:bg-slate-300',
                        ]"
                    >
                        Papelera
                    </Link>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form class="flex items-center gap-2" @submit.prevent="submitSearch">
                    <input
                        v-model="searchTerm"
                        type="text"
                        placeholder="Buscar nombre o cargo..."
                        class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer"
                    >
                        Buscar
                    </button>
                </form>

                <Link
                    href="/empleados/create"
                    class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                >
                    Nuevo empleado
                </Link>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-x-auto">
            <table class="w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-3 py-3">#</th>
                        <th class="px-3 py-3">Foto</th>
                        <th class="px-3 py-3">Nombre</th>
                        <th class="px-3 py-3">Primer apellido</th>
                        <th class="px-3 py-3">Segundo apellido</th>
                        <th class="px-3 py-3">Correo</th>
                        <th class="px-3 py-3">Cargo</th>
                        <th class="px-3 py-3">Salario</th>
                        <th class="px-3 py-3">Contratación</th>
                        <th class="px-3 py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <tr v-for="(empleado, index) in empleados.data" :key="empleado.idempleado" class="hover:bg-slate-50">
                        <td class="px-3 py-3 font-mono text-slate-600">
                            {{ (empleados.from ?? 1) + index }}
                        </td>
                        <td class="px-3 py-3">
                            <img
                                v-if="empleado.foto"
                                :src="`/storage/${empleado.foto}`"
                                :alt="empleado.nombre"
                                class="h-9 w-9 rounded-full object-cover border border-slate-200"
                            >
                            <div
                                v-else
                                class="h-9 w-9 rounded-full bg-slate-200 flex items-center justify-center text-xs font-semibold text-slate-600"
                            >
                                {{ initials(empleado) }}
                            </div>
                        </td>
                        <td class="px-3 py-3 font-medium text-slate-900">{{ empleado.nombre }}</td>
                        <td class="px-3 py-3 text-slate-800">{{ empleado.primer_apellido }}</td>
                        <td class="px-3 py-3 text-slate-800">{{ empleado.segundo_apellido }}</td>
                        <td class="px-3 py-3 text-slate-600 break-all">{{ empleado.email }}</td>
                        <td class="px-3 py-3 text-slate-700">{{ empleado.cargo?.nombre_cargo ?? '—' }}</td>
                        <td class="px-3 py-3 text-slate-700 whitespace-nowrap">
                            <span v-if="empleado.nivel">
                                ${{ formatMoney(empleado.nivel.salario) }}
                            </span>
                            <span v-else>—</span>
                        </td>
                        <td class="px-3 py-3 text-slate-600 whitespace-nowrap">{{ formatDate(empleado.fecha_contraracion) }}</td>
                        <td class="px-3 py-3 text-right space-x-2 whitespace-nowrap">
                            <template v-if="showingTrashed">
                                <button
                                    type="button"
                                    class="text-emerald-700 hover:text-emerald-900 underline cursor-pointer"
                                    @click="restoreEmpleado(empleado)"
                                >
                                    Restaurar
                                </button>
                                <button
                                    type="button"
                                    class="text-red-600 hover:text-red-800 underline cursor-pointer"
                                    @click="forceDeleteEmpleado(empleado)"
                                >
                                    Eliminar definitivo
                                </button>
                            </template>
                            <template v-else>
                                <TableActions
                                    :show-url="`/empleados/${empleado.idempleado}`"
                                    :edit-url="`/empleados/${empleado.idempleado}/edit`"
                                    @delete="softDeleteEmpleado(empleado)"
                                />
                            </template>
                        </td>
                    </tr>
                    <tr v-if="empleados.data.length === 0">
                        <td colspan="10" class="px-4 py-8 text-center text-slate-500">
                            {{ showingTrashed ? 'La papelera está vacía.' : 'No hay empleados registrados.' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="empleados.links" />

        <ConfirmDeleteModal
            :show="deleteModal.show"
            :title="deleteModal.title"
            :message="deleteModal.message"
            :detail="deleteModal.detail"
            :confirm-text="deleteModal.confirmText"
            :processing="deleteModal.processing"
            @cancel="closeDeleteModal"
            @confirm="confirmDelete"
        />
    </AppLayout>
</template>
