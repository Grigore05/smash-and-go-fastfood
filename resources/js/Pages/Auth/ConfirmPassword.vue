<script setup lang="ts">
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

function submit() {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset(),
    });
}
</script>

<template>
    <Head title="Confirmă parola — Smash &amp; Go" />

    <GuestLayout>
        <h1 class="text-xl font-extrabold text-stone-900">Confirmă parola</h1>
        <p class="mt-1 text-sm text-stone-500">
            Această zonă este protejată. Introdu parola pentru a continua.
        </p>

        <form @submit.prevent="submit" class="mt-5 space-y-4">
            <div>
                <label for="password" class="block text-xs font-bold uppercase text-stone-600">Parolă</label>
                <input
                    id="password"
                    v-model="form.password"
                    type="password"
                    required
                    autofocus
                    autocomplete="current-password"
                    class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                />
                <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full rounded-xl bg-gradient-to-r from-orange-600 to-red-600 py-3 text-sm font-extrabold text-white shadow-lg shadow-orange-600/20 transition hover:from-orange-700 hover:to-red-700 disabled:opacity-50"
            >
                {{ form.processing ? 'Se verifică...' : 'Confirmă' }}
            </button>
        </form>
    </GuestLayout>
</template>