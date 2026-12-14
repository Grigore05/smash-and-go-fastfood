<script setup lang="ts">
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps<{
    status?: string;
}>();

const form = useForm({
    email: '',
});

function submit() {
    form.post(route('password.email'));
}
</script>

<template>
    <Head title="Recuperare parolă — Smash &amp; Go" />

    <GuestLayout>
        <h1 class="text-xl font-extrabold text-stone-900">Ai uitat parola?</h1>
        <p class="mt-1 text-sm text-stone-500">
            Introdu adresa de email și îți vom trimite un link pentru a seta o parolă nouă.
        </p>

        <div
            v-if="status"
            class="mt-4 rounded-xl bg-emerald-50 p-3 text-xs font-semibold text-emerald-700"
        >
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="mt-5 space-y-4">
            <div>
                <label for="email" class="block text-xs font-bold uppercase text-stone-600">Email</label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    required
                    autofocus
                    autocomplete="username"
                    class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                />
                <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full rounded-xl bg-gradient-to-r from-orange-600 to-red-600 py-3 text-sm font-extrabold text-white shadow-lg shadow-orange-600/20 transition hover:from-orange-700 hover:to-red-700 disabled:opacity-50"
            >
                {{ form.processing ? 'Se trimite...' : 'Trimite linkul de resetare' }}
            </button>
        </form>

        <div class="mt-6 border-t border-stone-100 pt-4 text-center text-sm text-stone-600">
            <Link :href="route('login')" class="font-bold text-orange-600 hover:underline">
                Înapoi la autentificare
            </Link>
        </div>
    </GuestLayout>
</template>