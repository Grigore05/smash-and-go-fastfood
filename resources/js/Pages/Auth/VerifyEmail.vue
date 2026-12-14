<script setup lang="ts">
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    status?: string;
}>();

const form = useForm({});

function submit() {
    form.post(route('verification.send'));
}

const verificationLinkSent = computed(() => props.status === 'verification-link-sent');
</script>

<template>
    <Head title="Verificare email — Smash &amp; Go" />

    <GuestLayout>
        <h1 class="text-xl font-extrabold text-stone-900">Verifică adresa de email</h1>
        <p class="mt-1 text-sm text-stone-500">
            Ți-am trimis un link de verificare pe adresa de email. Dă click pe el pentru a-ți
            activa contul. Dacă nu l-ai primit, îl poți retrimite.
        </p>

        <div
            v-if="verificationLinkSent"
            class="mt-4 rounded-xl bg-emerald-50 p-3 text-xs font-semibold text-emerald-700"
        >
            Un nou link de verificare a fost trimis pe adresa ta de email.
        </div>

        <form @submit.prevent="submit" class="mt-5">
            <button
                type="submit"
                :disabled="form.processing"
                class="w-full rounded-xl bg-gradient-to-r from-orange-600 to-red-600 py-3 text-sm font-extrabold text-white shadow-lg shadow-orange-600/20 transition hover:from-orange-700 hover:to-red-700 disabled:opacity-50"
            >
                {{ form.processing ? 'Se trimite...' : 'Retrimite emailul de verificare' }}
            </button>
        </form>

        <div class="mt-6 border-t border-stone-100 pt-4 text-center text-sm text-stone-600">
            <Link :href="route('logout')" method="post" as="button" class="font-bold text-orange-600 hover:underline">
                Delogare
            </Link>
        </div>
    </GuestLayout>
</template>