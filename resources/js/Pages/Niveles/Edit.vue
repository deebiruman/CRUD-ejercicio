<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import NivelForm from '@/Components/NivelForm.vue';

const props = defineProps({
    nivel: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    salario: props.nivel.salario,
});

const nivelFormRef = ref(null);

const submit = () => {
    if (!nivelFormRef.value?.validate()) {
        return;
    }

    form.put(`/niveles/${props.nivel.idnivel}`);
};
</script>

<template>
    <Head title="Editar nivel" />

    <AppLayout>
        <div class="max-w-lg mx-auto bg-white rounded-lg border border-slate-200 shadow-xs p-6">
            <h1 class="text-xl font-bold text-slate-900 mb-6">Editar nivel</h1>

            <form class="space-y-4" novalidate @submit.prevent="submit">
                <NivelForm ref="nivelFormRef" :form="form" />

                <div class="flex justify-end gap-2 pt-4">
                    <Link
                        href="/niveles"
                        class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Cancelar
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 disabled:opacity-50 cursor-pointer"
                    >
                        Actualizar
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
