<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref<HTMLInputElement | null>(null);

const form = useForm({
    password: '',
});

function confirmUserDeletion() {
    confirmingUserDeletion.value = true;
    nextTick(() => passwordInput.value?.focus());
}

function deleteUser() {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value?.focus(),
        onFinish: () => form.reset(),
    });
}

function closeModal() {
    confirmingUserDeletion.value = false;
    form.clearErrors();
    form.reset();
}
</script>

<template>
    <section class="space-y-4">
        <header>
            <h2 class="text-lg font-extrabold text-red-700">Șterge contul</h2>
            <p class="mt-1 text-sm text-stone-500">
                Odată ce contul este șters, toate resursele și datele lui vor fi șterse definitiv.
                Descarcă orice informație dorești să păstrezi înainte de a continua.
            </p>
        </header>

        <button
            type="button"
            @click="confirmUserDeletion"
            class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-extrabold text-white hover:bg-red-700"
        >
            Șterge contul
        </button>

        <div
            v-if="confirmingUserDeletion"
            class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/60 p-4"
            @click.self="closeModal"
        >
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-extrabold text-stone-900">
                    Sigur vrei să ștergi contul?
                </h3>
                <p class="mt-1 text-sm text-stone-500">
                    Toate datele tale vor fi șterse definitiv. Introduce parola pentru a confirma.
                </p>

                <div class="mt-4">
                    <label for="delete-password" class="block text-xs font-bold uppercase text-stone-600">
                        Parolă
                    </label>
                    <input
                        id="delete-password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-red-500 focus:ring-red-500"
                        @keyup.enter="deleteUser"
                    />
                    <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">
                        {{ form.errors.password }}
                    </p>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button
                        type="button"
                        @click="closeModal"
                        class="rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-bold text-stone-700 hover:bg-stone-50"
                    >
                        Anulează
                    </button>
                    <button
                        type="button"
                        :disabled="form.processing"
                        @click="deleteUser"
                        class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-extrabold text-white hover:bg-red-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Se șterge...' : 'Șterge definitiv' }}
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>