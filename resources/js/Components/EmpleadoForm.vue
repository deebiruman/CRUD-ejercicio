<script setup>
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

const formatMoney = (value) => Number(value).toLocaleString('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

const onFileChange = (event) => {
    const file = event.target.files?.[0] ?? null;
    props.form.foto = file;
};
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

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="nombre" class="block text-sm font-medium text-slate-700 mb-1">Nombre(s) *</label>
            <input
                id="nombre"
                v-model="form.nombre"
                type="text"
                required
                class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
            >
            <p v-if="form.errors.nombre" class="mt-1 text-xs text-red-600">{{ form.errors.nombre }}</p>
        </div>

        <div>
            <label for="primer_apellido" class="block text-sm font-medium text-slate-700 mb-1">Primer apellido *</label>
            <input
                id="primer_apellido"
                v-model="form.primer_apellido"
                type="text"
                required
                class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
            >
            <p v-if="form.errors.primer_apellido" class="mt-1 text-xs text-red-600">
                {{ form.errors.primer_apellido }}
            </p>
        </div>

        <div>
            <label for="segundo_apellido" class="block text-sm font-medium text-slate-700 mb-1">Segundo apellido *</label>
            <input
                id="segundo_apellido"
                v-model="form.segundo_apellido"
                type="text"
                required
                class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
            >
            <p v-if="form.errors.segundo_apellido" class="mt-1 text-xs text-red-600">
                {{ form.errors.segundo_apellido }}
            </p>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico *</label>
            <input
                id="email"
                v-model="form.email"
                type="email"
                required
                class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
            >
            <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
        </div>

        <div>
            <label for="idcargo" class="block text-sm font-medium text-slate-700 mb-1">Cargo *</label>
            <select
                id="idcargo"
                v-model="form.idcargo"
                required
                class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm bg-white focus:border-slate-900 focus:outline-none"
            >
                <option value="">Selecciona un cargo</option>
                <option v-for="cargo in cargos" :key="cargo.idcargo" :value="cargo.idcargo">
                    {{ cargo.nombre_cargo }}
                </option>
            </select>
            <p v-if="form.errors.idcargo" class="mt-1 text-xs text-red-600">{{ form.errors.idcargo }}</p>
        </div>

        <div>
            <label for="idnivel" class="block text-sm font-medium text-slate-700 mb-1">Nivel *</label>
            <select
                id="idnivel"
                v-model="form.idnivel"
                required
                class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm bg-white focus:border-slate-900 focus:outline-none"
            >
                <option value="">Selecciona un nivel</option>
                <option v-for="nivel in niveles" :key="nivel.idnivel" :value="nivel.idnivel">
                    Nivel {{ nivel.idnivel }} — ${{ formatMoney(nivel.salario) }}
                </option>
            </select>
            <p v-if="form.errors.idnivel" class="mt-1 text-xs text-red-600">{{ form.errors.idnivel }}</p>
        </div>

        <div>
            <label for="fecha_contraracion" class="block text-sm font-medium text-slate-700 mb-1">
                Fecha de contratación *
            </label>
            <input
                id="fecha_contraracion"
                v-model="form.fecha_contraracion"
                type="date"
                required
                class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
            >
            <p v-if="form.errors.fecha_contraracion" class="mt-1 text-xs text-red-600">
                {{ form.errors.fecha_contraracion }}
            </p>
        </div>

        <div>
            <label for="foto" class="block text-sm font-medium text-slate-700 mb-1">
                Foto (JPG, PNG, WEBP, máx. 2MB)
            </label>
            <input
                id="foto"
                type="file"
                accept="image/*"
                class="w-full rounded-md border border-slate-300 px-3 py-1.5 text-sm file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-medium"
                @change="onFileChange"
            >
            <p v-if="form.errors.foto" class="mt-1 text-xs text-red-600">{{ form.errors.foto }}</p>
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
