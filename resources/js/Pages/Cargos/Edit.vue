<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    cargo: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    nombre_cargo: props.cargo.nombre_cargo,
});

const submit = () => {
    form.put(`/cargos/${props.cargo.idcargo}`);
};
</script>

<template>
    <Head title="Editar cargo" />

    <AppLayout>
        <div class="max-w-lg mx-auto bg-white rounded-lg border border-slate-200 shadow-xs p-6">
            <h1 class="text-xl font-bold text-slate-900 mb-6">Editar cargo #{{ cargo.idcargo }}</h1>

            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label for="nombre_cargo" class="block text-sm font-medium text-slate-700 mb-1">
                        Nombre del cargo *
                    </label>
                    <input
                        id="nombre_cargo"
                        v-model="form.nombre_cargo"
                        type="text"
                        required
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                    >
                    <p v-if="form.errors.nombre_cargo" class="mt-1 text-xs text-red-600">
                        {{ form.errors.nombre_cargo }}
                    </p>
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <Link
                        href="/cargos"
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
