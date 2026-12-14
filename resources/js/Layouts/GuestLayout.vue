<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen flex-col justify-center bg-stone-50 px-4 py-10 text-stone-900 sm:px-6">
        <div class="mx-auto w-full max-w-md">
            <Link :href="route('menu.index')" class="flex items-center justify-center gap-2.5">
                <div
                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-orange-500 to-red-600 text-lg font-black text-white shadow-md shadow-orange-500/20"
                >
                    S&amp;G
                </div>
                <span class="text-2xl font-black tracking-tight text-stone-900">Smash &amp; Go</span>
            </Link>

            <div class="mt-6 rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
                <slot />
            </div>
        </div>
    </div>
</template>