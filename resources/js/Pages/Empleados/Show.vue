<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    empleado: {
        type: Object,
        required: true,
    },
});

const initials = () => {
    const a = (props.empleado.nombre ?? '').charAt(0);
    const b = (props.empleado.primer_apellido ?? '').charAt(0);
    return `${a}${b}`.toUpperCase();
};

const formatMoney = (value) => Number(value).toLocaleString('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

const formatDate = (value) => (value ? String(value).slice(0, 10) : '—');
</script>

<template>
    <Head title="Detalle de empleado" />

    <AppLayout>
        <div class="max-w-2xl mx-auto bg-white rounded-lg border border-slate-200 shadow-xs p-6">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div class="flex items-center gap-4">
                    <img
                        v-if="empleado.foto"
                        :src="`/storage/${empleado.foto}`"
                        :alt="empleado.nombre"
                        class="h-20 w-20 rounded-xl object-cover border border-slate-200"
                    >
                    <div
                        v-else
                        class="h-20 w-20 rounded-xl bg-slate-200 flex items-center justify-center text-xl font-bold text-slate-600"
                    >
                        {{ initials() }}
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-500">
                            Empleado #{{ empleado.idempleado }}
                        </p>
                        <h1 class="text-2xl font-bold text-slate-900">
                            {{ empleado.nombre }} {{ empleado.primer_apellido }} {{ empleado.segundo_apellido }}
                        </h1>
                        <p class="text-sm text-slate-600">{{ empleado.email }}</p>
                    </div>
                </div>

                <div class="flex gap-2">
                    <Link
                        :href="`/empleados/${empleado.idempleado}/edit`"
                        class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                    >
                        Editar
                    </Link>
                    <Link
                        href="/empleados"
                        class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Volver
                    </Link>
                </div>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-200 pt-4 text-sm">
                <div>
                    <dt class="text-slate-500">Cargo</dt>
                    <dd class="font-medium text-slate-900">{{ empleado.cargo?.nombre_cargo ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Nivel y salario</dt>
                    <dd class="font-medium text-slate-900">
                        <span v-if="empleado.nivel">
                            Nivel {{ empleado.nivel.idnivel }} — ${{ formatMoney(empleado.nivel.salario) }}
                        </span>
                        <span v-else>—</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-slate-500">Fecha de contratación</dt>
                    <dd class="font-medium text-slate-900">{{ formatDate(empleado.fecha_contraracion) }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Registrado</dt>
                    <dd class="font-medium text-slate-900">{{ formatDate(empleado.created_at) }}</dd>
                </div>
            </dl>
        </div>
    </AppLayout>
</template>
