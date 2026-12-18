import { reactive } from 'vue';
import { router } from '@inertiajs/vue3';

export function useConfirmDelete() {
    const state = reactive({
        show: false,
        url: '',
        title: 'Confirmar eliminación',
        message: '¿Estás seguro que deseas borrar el registro?',
        detail: '',
        confirmText: 'Eliminar',
        processing: false,
    });

    const open = ({
        url,
        title = 'Confirmar eliminación',
        message = '¿Estás seguro que deseas borrar el registro?',
        detail = '',
        confirmText = 'Eliminar',
    }) => {
        state.url = url;
        state.title = title;
        state.message = message;
        state.detail = detail;
        state.confirmText = confirmText;
        state.show = true;
    };

    const close = () => {
        if (!state.processing) {
            state.show = false;
        }
    };

    const confirm = () => {
        if (!state.url || state.processing) {
            return;
        }

        router.delete(state.url, {
            preserveScroll: true,
            onStart: () => {
                state.processing = true;
            },
            onFinish: () => {
                state.processing = false;
                state.show = false;
            },
        });
    };

    return {
        deleteModal: state,
        openDeleteModal: open,
        closeDeleteModal: close,
        confirmDelete: confirm,
    };
}
