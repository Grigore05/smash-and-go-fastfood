<script setup lang="ts">
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps<{
    canResetPassword?: boolean;
    status?: string;
}>();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Autentificare — Smash &amp; Go" />

    <GuestLayout>
        <h1 class="text-xl font-extrabold text-stone-900">Intră în cont</h1>
        <p class="mt-1 text-sm text-stone-500">
            Autentifică-te pentru a comanda sau a gestiona bucătăria.
        </p>

        <div
            v-if="status"
            class="mt-4 rounded-xl bg-emerald-50 p-3 text-xs font-semibold text-emerald-700"
        >
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="mt-5 space-y-4">
            <div>
                <label for="email" class="block text-xs font-bold uppercase text-stone-600">
                    Email
                </label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="admin@fastfood.md"
                    class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                />
                <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">
                    {{ form.errors.email }}
                </p>
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-xs font-bold uppercase text-stone-600">
                        Parolă
                    </label>
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-xs font-semibold text-orange-600 hover:underline"
                    >
                        Ai uitat parola?
                    </Link>
                </div>
                <input
                    id="password"
                    v-model="form.password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                />
                <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">
                    {{ form.errors.password }}
                </p>
            </div>

            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input
                    v-model="form.remember"
                    type="checkbox"
                    class="rounded border-stone-300 text-orange-600 focus:ring-orange-500"
                />
                <span>Ține-mă minte</span>
            </label>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full rounded-xl bg-gradient-to-r from-orange-600 to-red-600 py-3 text-sm font-extrabold text-white shadow-lg shadow-orange-600/20 transition hover:from-orange-700 hover:to-red-700 disabled:opacity-50"
            >
                {{ form.processing ? 'Se autentifică...' : 'Intră în cont' }}
            </button>
        </form>

        <div class="mt-6 border-t border-stone-100 pt-4 text-center text-sm text-stone-600">
            Nu ai cont?
            <Link :href="route('register')" class="font-bold text-orange-600 hover:underline">
                Creează unul acum
            </Link>
        </div>

        <div class="mt-4 text-center">
            <Link :href="route('menu.index')" class="text-xs font-semibold text-stone-500 hover:text-stone-800">
                ← Înapoi la meniu
            </Link>
        </div>
    </GuestLayout>
</template>