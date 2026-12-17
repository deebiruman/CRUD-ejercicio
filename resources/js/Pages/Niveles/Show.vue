<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    nivel: {
        type: Object,
        required: true,
    },
});

const formatMoney = (value) => Number(value).toLocaleString('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});
</script>

<template>
    <Head title="Detalle de nivel" />

    <AppLayout>
        <div class="max-w-3xl mx-auto bg-white rounded-lg border border-slate-200 shadow-xs p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-500">Nivel #{{ nivel.idnivel }}</p>
                    <h1 class="text-2xl font-bold text-slate-900">${{ formatMoney(nivel.salario) }}</h1>
                </div>
                <div class="flex gap-2">
                    <Link
                        :href="`/niveles/${nivel.idnivel}/edit`"
                        class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                    >
                        Editar
                    </Link>
                    <Link
                        href="/niveles"
                        class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Volver
                    </Link>
                </div>
            </div>

            <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500 mb-3">
                Empleados en este nivel
            </h2>
            <p v-if="!nivel.empleados || nivel.empleados.length === 0" class="text-sm text-slate-500">
                No hay empleados activos asignados a este nivel.
            </p>
            <ul v-else class="divide-y divide-slate-200 text-sm">
                <li
                    v-for="empleado in nivel.empleados"
                    :key="empleado.idempleado"
                    class="py-2 flex items-center justify-between"
                >
                    <Link :href="`/empleados/${empleado.idempleado}`" class="text-blue-600 hover:underline">
                        {{ empleado.nombre }} {{ empleado.primer_apellido }} {{ empleado.segundo_apellido }}
                    </Link>
                    <span class="text-slate-500">{{ empleado.cargo?.nombre_cargo ?? '—' }}</span>
                </li>
            </ul>
        </div>
    </AppLayout>
</template>
