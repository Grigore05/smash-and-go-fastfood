<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const showingMenu = ref(false);
</script>

<template>
    <div class="min-h-screen bg-stone-50">
        <header class="border-b border-stone-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-6">
                        <Link :href="route('menu.index')" class="flex items-center gap-2">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-orange-500 to-red-600 text-sm font-black text-white"
                            >
                                S&amp;G
                            </div>
                            <span class="text-lg font-black tracking-tight text-stone-900">Smash &amp; Go</span>
                        </Link>

                        <nav class="hidden items-center gap-1 sm:flex">
                            <Link
                                :href="route('menu.index')"
                                class="rounded-lg px-3 py-2 text-sm font-semibold text-stone-600 hover:bg-stone-100 hover:text-stone-900"
                            >
                                Meniu
                            </Link>
                            <Link
                                v-if="$page.props.auth.user?.role === 'admin' || $page.props.auth.user?.role === 'kitchen'"
                                :href="route('admin.orders.index')"
                                class="rounded-lg px-3 py-2 text-sm font-semibold text-stone-600 hover:bg-stone-100 hover:text-stone-900"
                            >
                                Panou comenzi
                            </Link>
                            <Link
                                v-if="$page.props.auth.user?.role === 'admin'"
                                :href="route('admin.products.index')"
                                class="rounded-lg px-3 py-2 text-sm font-semibold text-stone-600 hover:bg-stone-100 hover:text-stone-900"
                            >
                                Produse
                            </Link>
                        </nav>
                    </div>

                    <div class="flex items-center gap-2">
                        <Link
                            :href="route('profile.edit')"
                            class="hidden rounded-lg px-3 py-2 text-sm font-semibold text-stone-600 hover:bg-stone-100 sm:inline-flex"
                        >
                            {{ $page.props.auth.user.name }}
                        </Link>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="rounded-lg px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50"
                        >
                            Ieșire
                        </Link>

                        <button
                            type="button"
                            @click="showingMenu = !showingMenu"
                            class="rounded-lg p-2 text-stone-500 hover:bg-stone-100 sm:hidden"
                        >
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path
                                    v-if="!showingMenu"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                                <path
                                    v-else
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>

                <div v-if="showingMenu" class="space-y-1 border-t border-stone-100 pb-3 pt-2 sm:hidden">
                    <Link
                        :href="route('menu.index')"
                        class="block rounded-lg px-3 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100"
                    >
                        Meniu
                    </Link>
                    <Link
                        v-if="$page.props.auth.user?.role === 'admin' || $page.props.auth.user?.role === 'kitchen'"
                        :href="route('admin.orders.index')"
                        class="block rounded-lg px-3 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100"
                    >
                        Panou comenzi
                    </Link>
                    <Link
                        v-if="$page.props.auth.user?.role === 'admin'"
                        :href="route('admin.products.index')"
                        class="block rounded-lg px-3 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100"
                    >
                        Produse
                    </Link>
                    <Link
                        :href="route('profile.edit')"
                        class="block rounded-lg px-3 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100"
                    >
                        Contul meu
                    </Link>
                </div>
            </div>
        </header>

        <header v-if="$slots.header" class="border-b border-stone-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <main>
            <slot />
        </main>
    </div>
</template>