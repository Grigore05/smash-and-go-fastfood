<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard — Smash &amp; Go" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-extrabold text-stone-900">Panou de control</h2>
        </template>

        <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-stone-600">
                    Alege unde vrei să continui:
                </p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <Link
                        :href="route('menu.index')"
                        class="rounded-xl bg-orange-600 px-5 py-2.5 text-sm font-extrabold text-white hover:bg-orange-700"
                    >
                        Vezi meniul
                    </Link>
                    <Link
                        v-if="$page.props.auth.user?.role === 'admin' || $page.props.auth.user?.role === 'kitchen'"
                        :href="route('admin.orders.index')"
                        class="rounded-xl border border-stone-300 bg-white px-5 py-2.5 text-sm font-bold text-stone-800 hover:bg-stone-50"
                    >
                        Panou comenzi
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>