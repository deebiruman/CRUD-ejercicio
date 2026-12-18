<script setup>
import { onMounted, onUnmounted } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: 'Confirmar eliminación',
    },
    message: {
        type: String,
        default: '¿Estás seguro que deseas borrar el registro?',
    },
    detail: {
        type: String,
        default: '',
    },
    confirmText: {
        type: String,
        default: 'Eliminar',
    },
    processing: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['confirm', 'cancel']);

const handleCancel = () => {
    if (!props.processing) {
        emit('cancel');
    }
};

const handleKeydown = (event) => {
    if (event.key === 'Escape' && props.show) {
        handleCancel();
    }
};

onMounted(() => {
    window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-100 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show"
                class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
                role="dialog"
                aria-modal="true"
                aria-labelledby="confirm-delete-title"
                @click.self="handleCancel"
            >
                <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl border border-slate-200">
                    <div class="flex items-start gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"
                                />
                            </svg>
                        </div>

                        <div class="flex-1">
                            <h2 id="confirm-delete-title" class="text-base font-semibold text-slate-900">
                                {{ title }}
                            </h2>
                            <p class="mt-1 text-sm text-slate-600">
                                {{ message }}
                            </p>
                            <p v-if="detail" class="mt-2 rounded-md bg-slate-50 px-3 py-2 text-xs text-slate-600 border border-slate-200">
                                {{ detail }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-2">
                        <button
                            type="button"
                            :disabled="processing"
                            class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 disabled:opacity-50 cursor-pointer"
                            @click="handleCancel"
                        >
                            Cancelar
                        </button>
                        <button
                            type="button"
                            :disabled="processing"
                            class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50 cursor-pointer"
                            @click="emit('confirm')"
                        >
                            {{ processing ? 'Eliminando...' : confirmText }}
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
