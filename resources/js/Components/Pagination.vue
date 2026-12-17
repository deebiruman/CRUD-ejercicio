<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <nav v-if="links.length > 3" class="mt-4 flex flex-wrap gap-1">
        <template v-for="(link, idx) in links" :key="idx">
            <span
                v-if="!link.url"
                class="px-3 py-1.5 text-sm rounded-md border border-slate-200 text-slate-400 bg-white"
                v-html="link.label"
            />
            <Link
                v-else
                :href="link.url"
                preserve-scroll
                :class="[
                    'px-3 py-1.5 text-sm rounded-md border transition',
                    link.active
                        ? 'bg-slate-900 border-slate-900 text-white font-medium'
                        : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-100',
                ]"
                v-html="link.label"
            />
        </template>
    </nav>
</template>
