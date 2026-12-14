<script setup lang="ts">
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    email: string;
    token: string;
}>();

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Parolă nouă — Smash &amp; Go" />

    <GuestLayout>
        <h1 class="text-xl font-extrabold text-stone-900">Setează o parolă nouă</h1>
        <p class="mt-1 text-sm text-stone-500">Alege o parolă sigură pentru contul tău.</p>

        <form @submit.prevent="submit" class="mt-5 space-y-4">
            <div>
                <label for="email" class="block text-xs font-bold uppercase text-stone-600">Email</label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    required
                    autocomplete="username"
                    class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                />
                <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase text-stone-600">Parolă nouă</label>
                <input
                    id="password"
                    v-model="form.password"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                />
                <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase text-stone-600">
                    Confirmă parola
                </label>
                <input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                />
                <p v-if="form.errors.password_confirmation" class="mt-1 text-xs text-red-600">
                    {{ form.errors.password_confirmation }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full rounded-xl bg-gradient-to-r from-orange-600 to-red-600 py-3 text-sm font-extrabold text-white shadow-lg shadow-orange-600/20 transition hover:from-orange-700 hover:to-red-700 disabled:opacity-50"
            >
                {{ form.processing ? 'Se salvează...' : 'Salvează parola' }}
            </button>
        </form>
    </GuestLayout>
</template>