<script setup>
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import EmpleadoForm from '@/Components/EmpleadoForm.vue';

const props = defineProps({
    empleado: {
        type: Object,
        required: true,
    },
    cargos: {
        type: Array,
        required: true,
    },
    niveles: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    _method: 'put',
    nombre: props.empleado.nombre,
    primer_apellido: props.empleado.primer_apellido,
    segundo_apellido: props.empleado.segundo_apellido,
    email: props.empleado.email,
    idcargo: props.empleado.idcargo,
    idnivel: props.empleado.idnivel,
    fecha_contraracion: props.empleado.fecha_contraracion
        ? String(props.empleado.fecha_contraracion).slice(0, 10)
        : '',
    foto: null,
    eliminar_foto: false,
});

const currentPhotoUrl = computed(() =>
    props.empleado.foto ? `/storage/${props.empleado.foto}` : null,
);

const empleadoFormRef = ref(null);

const submit = () => {
    if (!empleadoFormRef.value?.validate()) {
        return;
    }

    form.post(`/empleados/${props.empleado.idempleado}`);
};
</script>

<template>
    <Head title="Editar empleado" />

    <AppLayout>
        <div class="max-w-3xl mx-auto bg-white rounded-lg border border-slate-200 shadow-xs p-6">
            <h1 class="text-xl font-bold text-slate-900 mb-6">Editar empleado #{{ empleado.idempleado }}</h1>

            <form class="space-y-4" novalidate @submit.prevent="submit">
                <EmpleadoForm
                    ref="empleadoFormRef"
                    :form="form"
                    :cargos="cargos"
                    :niveles="niveles"
                    :current-photo-url="currentPhotoUrl"
                    is-edit
                />

                <div class="flex justify-end gap-2 pt-4">
                    <Link
                        href="/empleados"
                        class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Cancelar
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 disabled:opacity-50 cursor-pointer"
                    >
                        Actualizar empleado
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
