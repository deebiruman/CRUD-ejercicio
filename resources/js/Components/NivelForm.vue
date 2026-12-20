<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    form: {
        type: Object,
        required: true,
    },
});

const clientError = ref('');

const fieldError = computed(() => clientError.value || props.form.errors.salario || '');

const validate = () => {
    const raw = props.form.salario;
    const value = raw === null || raw === undefined ? '' : String(raw).trim();

    if (value === '') {
        clientError.value = 'Este campo es obligatorio.';
        return false;
    }

    const numericValue = Number(value);
    if (!Number.isFinite(numericValue)) {
        clientError.value = 'El salario debe ser un número válido.';
        return false;
    }

    if (numericValue < 0) {
        clientError.value = 'El salario no puede ser un valor negativo (debe ser mayor o igual a 0).';
        return false;
    }

    clientError.value = '';
    return true;
};

const onInput = () => {
    if (clientError.value) {
        validate();
    }
};

defineExpose({ validate });
</script>

<template>
    <div>
        <label for="salario" class="block text-sm font-medium text-slate-700 mb-1">
            Salario *
        </label>
        <input
            id="salario"
            v-model="form.salario"
            type="number"
            step="0.01"
            min="0"
            required
            :class="[
                'w-full rounded-md border px-3 py-2 text-sm focus:outline-none transition',
                fieldError
                    ? 'border-red-500 bg-red-50/40 focus:border-red-600'
                    : 'border-slate-300 focus:border-slate-900',
            ]"
            @blur="validate"
            @input="onInput"
        >
        <p v-if="fieldError" class="mt-1 text-xs text-red-600">
            {{ fieldError }}
        </p>
    </div>
</template>
