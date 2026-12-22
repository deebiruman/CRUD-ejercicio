<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const flash = computed(() => page.props.flash ?? {});
const currentUrl = computed(() => page.url ?? '');

const isActive = (prefix) => currentUrl.value.startsWith(prefix);
</script>

<template>
    <div class="bg-slate-50 text-slate-800 min-h-screen">
        <header class="bg-white border-b border-slate-200 shadow-xs">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <Link href="/empleados" class="text-lg font-semibold text-slate-900">
                    LEKO
                </Link>
                <nav class="flex items-center gap-2 sm:gap-4 text-sm font-medium">
                    <Link
                        href="/empleados"
                        :class="[
                            'px-3 py-2 rounded-md transition',
                            isActive('/empleados')
                                ? 'bg-slate-900 text-white'
                                : 'text-slate-600 hover:bg-slate-100',
                        ]"
                    >
                        Empleados
                    </Link>
                    <Link
                        href="/cargos"
                        :class="[
                            'px-3 py-2 rounded-md transition',
                            isActive('/cargos')
                                ? 'bg-slate-900 text-white'
                                : 'text-slate-600 hover:bg-slate-100',
                        ]"
                    >
                        Cargos
                    </Link>
                    <Link
                        href="/niveles"
                        :class="[
                            'px-3 py-2 rounded-md transition',
                            isActive('/niveles')
                                ? 'bg-slate-900 text-white'
                                : 'text-slate-600 hover:bg-slate-100',
                        ]"
                    >
                        Niveles
                    </Link>
                </nav>
            </div>
        </header>

        <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div
                v-if="flash.success"
                class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
            >
                {{ flash.success }}
            </div>

            <div
                v-if="flash.error"
                class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
            >
                {{ flash.error }}
            </div>

            <slot />
        </main>
    </div>
</template>
