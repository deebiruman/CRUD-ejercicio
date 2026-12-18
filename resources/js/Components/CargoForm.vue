<script setup>
import { ref } from 'vue';

const props = defineProps({
    form: {
        type: Object,
        required: true,
    },
});

const blockedCharWarning = ref(false);

const onInput = (event) => {
    const raw = event.target.value;
    const sanitized = raw.replace(/[^\p{L}\s]/gu, '');

    blockedCharWarning.value = raw !== sanitized;
    props.form.nombre_cargo = sanitized;

    if (event.target.value !== sanitized) {
        event.target.value = sanitized;
    }
};
</script>

<template>
    <div>
        <label for="nombre_cargo" class="block text-sm font-medium text-slate-700 mb-1">
            Nombre del cargo *
        </label>
        <input
            id="nombre_cargo"
            :value="form.nombre_cargo"
            type="text"
            required
            pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ\s]+"
            title="Solo se permiten letras y espacios."
            class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
            @input="onInput"
        >
        <p v-if="blockedCharWarning" class="mt-1 text-xs text-amber-700">
            Solo se permiten letras y espacios (no números ni caracteres especiales).
        </p>
        <p v-if="form.errors.nombre_cargo" class="mt-1 text-xs text-red-600">
            {{ form.errors.nombre_cargo }}
        </p>
    </div>
</template>
