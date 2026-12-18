<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ConfirmDeleteModal from '@/Components/ConfirmDeleteModal.vue';
import Pagination from '@/Components/Pagination.vue';
import { useConfirmDelete } from '@/Composables/useConfirmDelete';

defineProps({
    cargos: {
        type: Object,
        required: true,
    },
});

const { deleteModal, openDeleteModal, closeDeleteModal, confirmDelete } = useConfirmDelete();

const destroyCargo = (cargo) => {
    openDeleteModal({
        url: `/cargos/${cargo.idcargo}`,
        title: 'Eliminar cargo',
        detail: `Cargo: ${cargo.nombre_cargo}`,
    });
};
</script>

<template>
    <Head title="Cargos" />

    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Cargos</h1>
            <Link
                href="/cargos/create"
                class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
            >
                Nuevo cargo
            </Link>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Nombre del cargo</th>
                        <th class="px-4 py-3">Empleados activos</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <tr v-for="cargo in cargos.data" :key="cargo.idcargo" class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-slate-600">{{ cargo.idcargo }}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ cargo.nombre_cargo }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ cargo.empleados_count }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <Link :href="`/cargos/${cargo.idcargo}`" class="text-slate-600 hover:text-slate-900 underline">
                                Ver
                            </Link>
                            <Link :href="`/cargos/${cargo.idcargo}/edit`" class="text-blue-600 hover:text-blue-800 underline">
                                Editar
                            </Link>
                            <button
                                type="button"
                                class="text-red-600 hover:text-red-800 underline cursor-pointer"
                                @click="destroyCargo(cargo)"
                            >
                                Eliminar
                            </button>
                        </td>
                    </tr>
                    <tr v-if="cargos.data.length === 0">
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                            No hay cargos registrados todavía.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="cargos.links" />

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
