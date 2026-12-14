<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref<HTMLInputElement | null>(null);
const currentPasswordInput = ref<HTMLInputElement | null>(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

function updatePassword() {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value?.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value?.focus();
            }
        },
    });
}
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-extrabold text-stone-900">Schimbă parola</h2>
            <p class="mt-1 text-sm text-stone-500">
                Folosește o parolă lungă și aleatorie pentru a-ți menține contul în siguranță.
            </p>
        </header>

        <form @submit.prevent="updatePassword" class="mt-5 space-y-4">
            <div>
                <label for="current_password" class="block text-xs font-bold uppercase text-stone-600">
                    Parola curentă
                </label>
                <input
                    id="current_password"
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    autocomplete="current-password"
                    class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                />
                <p v-if="form.errors.current_password" class="mt-1 text-xs text-red-600">
                    {{ form.errors.current_password }}
                </p>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase text-stone-600">
                    Parola nouă
                </label>
                <input
                    id="password"
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    autocomplete="new-password"
                    class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                />
                <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase text-stone-600">
                    Confirmă parola nouă
                </label>
                <input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                />
                <p v-if="form.errors.password_confirmation" class="mt-1 text-xs text-red-600">
                    {{ form.errors.password_confirmation }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-xl bg-orange-600 px-5 py-2.5 text-sm font-extrabold text-white hover:bg-orange-700 disabled:opacity-50"
                >
                    Salvează parola
                </button>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p v-if="form.recentlySuccessful" class="text-sm font-semibold text-emerald-600">
                        Salvat!
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>