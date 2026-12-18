<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ConfirmDeleteModal from '@/Components/ConfirmDeleteModal.vue';
import Pagination from '@/Components/Pagination.vue';
import { useConfirmDelete } from '@/Composables/useConfirmDelete';

defineProps({
    niveles: {
        type: Object,
        required: true,
    },
});

const { deleteModal, openDeleteModal, closeDeleteModal, confirmDelete } = useConfirmDelete();

const formatMoney = (value) => Number(value).toLocaleString('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

const destroyNivel = (nivel) => {
    openDeleteModal({
        url: `/niveles/${nivel.idnivel}`,
        title: 'Eliminar nivel',
        detail: `Nivel #${nivel.idnivel} — Salario $${formatMoney(nivel.salario)}`,
    });
};
</script>

<template>
    <Head title="Niveles" />

    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Niveles</h1>
            <Link
                href="/niveles/create"
                class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
            >
                Nuevo nivel
            </Link>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Salario</th>
                        <th class="px-4 py-3">Empleados activos</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <tr v-for="nivel in niveles.data" :key="nivel.idnivel" class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-slate-600">{{ nivel.idnivel }}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">${{ formatMoney(nivel.salario) }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ nivel.empleados_count }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <Link :href="`/niveles/${nivel.idnivel}`" class="text-slate-600 hover:text-slate-900 underline">
                                Ver
                            </Link>
                            <Link :href="`/niveles/${nivel.idnivel}/edit`" class="text-blue-600 hover:text-blue-800 underline">
                                Editar
                            </Link>
                            <button
                                type="button"
                                class="text-red-600 hover:text-red-800 underline cursor-pointer"
                                @click="destroyNivel(nivel)"
                            >
                                Eliminar
                            </button>
                        </td>
                    </tr>
                    <tr v-if="niveles.data.length === 0">
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                            No hay niveles registrados todavía.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="niveles.links" />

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
