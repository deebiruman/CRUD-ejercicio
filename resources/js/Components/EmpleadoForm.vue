<script setup>
import { reactive } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    form: {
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
    currentPhotoUrl: {
        type: String,
        default: null,
    },
    isEdit: {
        type: Boolean,
        default: false,
    },
});

const maxPhotoBytes = 2 * 1024 * 1024;
const allowedPhotoMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
const lettersRegex = /^[\p{L}\s]+$/u;
const emailRegex = /^[^\s@]+@(?:[^\s@.]+\.)+[A-Za-z]{2,}$/;
const letterFields = [
    { key: 'nombre', label: 'Nombre(s) *' },
    { key: 'primer_apellido', label: 'Primer apellido *' },
    { key: 'segundo_apellido', label: 'Segundo apellido *' },
];
const requiredFields = [
    'nombre',
    'primer_apellido',
    'segundo_apellido',
    'email',
    'idcargo',
    'idnivel',
    'fecha_contraracion',
];

const clientErrors = reactive({});
const blockedCharWarnings = reactive({
    nombre: false,
    primer_apellido: false,
    segundo_apellido: false,
});

const getLocalToday = () => {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
};

const maxHireDate = getLocalToday();

const formatMoney = (value) => Number(value).toLocaleString('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

const fieldError = (field) => clientErrors[field] || props.form.errors[field] || '';

const inputClass = (field, extra = '') => [
    'w-full rounded-md border px-3 py-2 text-sm focus:outline-none transition',
    extra,
    fieldError(field)
        ? 'border-red-500 bg-red-50/40 focus:border-red-600'
        : 'border-slate-300 focus:border-slate-900',
];

const validateField = (field) => {
    const raw = props.form[field];
    const value = raw === null || raw === undefined ? '' : String(raw).trim();

    if (value === '') {
        clientErrors[field] = 'Este campo es obligatorio.';
        return false;
    }

    if (['nombre', 'primer_apellido', 'segundo_apellido'].includes(field) && !lettersRegex.test(value)) {
        clientErrors[field] = 'Solo se permiten letras y espacios.';
        return false;
    }

    if (field === 'email' && !emailRegex.test(value)) {
        clientErrors.email = 'El correo debe incluir un dominio válido (ej. usuario@dominio.com).';
        return false;
    }

    if (field === 'fecha_contraracion' && value > getLocalToday()) {
        clientErrors.fecha_contraracion = 'La fecha de contratación no puede ser posterior a la fecha actual.';
        return false;
    }

    delete clientErrors[field];
    return true;
};

const validate = () => {
    let isValid = !clientErrors.foto;
    for (const field of requiredFields) {
        if (!validateField(field)) {
            isValid = false;
        }
    }
    return isValid;
};

const onLetterOnlyInput = (field, event) => {
    const raw = event.target.value;
    const sanitized = raw.replace(/[^\p{L}\s]/gu, '');

    blockedCharWarnings[field] = raw !== sanitized;
    props.form[field] = sanitized;

    if (event.target.value !== sanitized) {
        event.target.value = sanitized;
    }

    if (sanitized.trim() !== '') {
        delete clientErrors[field];
    }
};

const onFieldChange = (field) => {
    if (clientErrors[field]) {
        validateField(field);
    }
};

const onFileChange = (event) => {
    const file = event.target.files?.[0] ?? null;

    if (!file) {
        props.form.foto = null;
        delete clientErrors.foto;
        return;
    }

    if (!allowedPhotoMimeTypes.includes(file.type)) {
        props.form.foto = null;
        event.target.value = '';
        clientErrors.foto = 'La foto debe ser de tipo JPG, PNG o WEBP.';
        return;
    }

    if (file.size > maxPhotoBytes) {
        props.form.foto = null;
        event.target.value = '';
        clientErrors.foto = 'La foto no debe superar los 2 MB.';
        return;
    }

    delete clientErrors.foto;
    props.form.foto = file;
};

defineExpose({ validate });
</script>

<template>
    <div
        v-if="cargos.length === 0 || niveles.length === 0"
        class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800"
    >
        Antes de registrar un empleado necesitas al menos un
        <Link href="/cargos/create" class="font-semibold underline">cargo</Link>
        y un
        <Link href="/niveles/create" class="font-semibold underline">nivel</Link>.
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div v-for="field in letterFields" :key="field.key">
            <label :for="field.key" class="block text-sm font-medium text-slate-700 mb-1">{{ field.label }}</label>
            <input
                :id="field.key"
                :value="form[field.key]"
                type="text"
                required
                pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ\s]+"
                title="Solo se permiten letras y espacios."
                :class="inputClass(field.key)"
                @input="onLetterOnlyInput(field.key, $event)"
                @blur="validateField(field.key)"
            >
            <p v-if="blockedCharWarnings[field.key]" class="mt-1 text-xs text-amber-700">
                Solo se permiten letras y espacios (no números ni caracteres especiales).
            </p>
            <p v-if="fieldError(field.key)" class="mt-1 text-xs text-red-600">{{ fieldError(field.key) }}</p>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico *</label>
            <input
                id="email"
                v-model="form.email"
                type="email"
                required
                pattern="[^\s@]+@(?:[^\s@.]+\.)+[A-Za-z]{2,}"
                title="Ingresa un correo válido con dominio, por ejemplo: usuario@dominio.com"
                :class="inputClass('email')"
                @blur="validateField('email')"
                @input="onFieldChange('email')"
            >
            <p v-if="fieldError('email')" class="mt-1 text-xs text-red-600">{{ fieldError('email') }}</p>
        </div>

        <div>
            <label for="idcargo" class="block text-sm font-medium text-slate-700 mb-1">Cargo *</label>
            <select
                id="idcargo"
                v-model="form.idcargo"
                required
                :class="inputClass('idcargo', 'bg-white')"
                @change="onFieldChange('idcargo')"
                @blur="validateField('idcargo')"
            >
                <option value="">Selecciona un cargo</option>
                <option v-for="cargo in cargos" :key="cargo.idcargo" :value="cargo.idcargo">
                    {{ cargo.nombre_cargo }}
                </option>
            </select>
            <p v-if="fieldError('idcargo')" class="mt-1 text-xs text-red-600">{{ fieldError('idcargo') }}</p>
        </div>

        <div>
            <label for="idnivel" class="block text-sm font-medium text-slate-700 mb-1">Nivel *</label>
            <select
                id="idnivel"
                v-model="form.idnivel"
                required
                :class="inputClass('idnivel', 'bg-white')"
                @change="onFieldChange('idnivel')"
                @blur="validateField('idnivel')"
            >
                <option value="">Selecciona un nivel</option>
                <option v-for="(nivel, index) in niveles" :key="nivel.idnivel" :value="nivel.idnivel">
                    Nivel {{ index + 1 }} — ${{ formatMoney(nivel.salario) }}
                </option>
            </select>
            <p v-if="fieldError('idnivel')" class="mt-1 text-xs text-red-600">{{ fieldError('idnivel') }}</p>
        </div>

        <div>
            <label for="fecha_contraracion" class="block text-sm font-medium text-slate-700 mb-1">
                Fecha de contratación *
            </label>
            <input
                id="fecha_contraracion"
                v-model="form.fecha_contraracion"
                type="date"
                :max="maxHireDate"
                required
                :class="inputClass('fecha_contraracion')"
                @change="onFieldChange('fecha_contraracion')"
                @blur="validateField('fecha_contraracion')"
            >
            <p v-if="fieldError('fecha_contraracion')" class="mt-1 text-xs text-red-600">
                {{ fieldError('fecha_contraracion') }}
            </p>
        </div>

        <div>
            <label for="foto" class="block text-sm font-medium text-slate-700 mb-1">
                Foto (JPG, PNG, WEBP, máx. 2MB)
            </label>
            <input
                id="foto"
                type="file"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                :class="[
                    'w-full rounded-md border px-3 py-1.5 text-sm file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-medium',
                    fieldError('foto')
                        ? 'border-red-500 bg-red-50/40'
                        : 'border-slate-300',
                ]"
                @change="onFileChange"
            >
            <p v-if="fieldError('foto')" class="mt-1 text-xs text-red-600">{{ fieldError('foto') }}</p>
        </div>
    </div>

    <div v-if="isEdit && currentPhotoUrl" class="pt-3 flex items-center gap-4">
        <img
            :src="currentPhotoUrl"
            alt="Foto actual"
            class="h-16 w-16 rounded-lg object-cover border border-slate-200"
        >
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input v-model="form.eliminar_foto" type="checkbox" class="rounded border-slate-300">
            Eliminar foto actual
        </label>
    </div>
</template>
