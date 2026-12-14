<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    order: {
        order_number: string;
        total: string;
        customer_name: string;
    };
    simulatedWebhook: {
        payload: string;
        signature: string;
        failed_payload: string;
        failed_signature: string;
    };
}>();

const processing = ref(false);
const errorMessage = ref('');

async function simulateCardPayment(succeed: boolean) {
    processing.value = true;
    errorMessage.value = '';

    try {
        const payloadToSend = succeed
            ? props.simulatedWebhook.payload
            : props.simulatedWebhook.failed_payload;
        const signatureToSend = succeed
            ? props.simulatedWebhook.signature
            : props.simulatedWebhook.failed_signature;

        const response = await fetch(route('webhooks.payment'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Signature': signatureToSend,
            },
            body: payloadToSend,
        });

        if (!response.ok) {
            errorMessage.value = 'Eroare la procesarea plății.';
            processing.value = false;
            return;
        }

        router.visit(route('orders.show', props.order.order_number));
    } catch {
        errorMessage.value = 'Conexiunea a eșuat.';
        processing.value = false;
    }
}
</script>

<template>
    <Head :title="`Plată comandă #${order.order_number}`" />

    <div class="flex min-h-screen items-center justify-center bg-stone-900 px-4 text-stone-900">
        <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
            <div class="flex items-center justify-between border-b border-stone-100 pb-4">
                <span class="text-xs font-extrabold uppercase tracking-wider text-stone-400">
                    Secure Card Gateway • Sandbox
                </span>
                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                    HMAC-SHA256
                </span>
            </div>

            <div class="mt-5">
                <p class="text-sm text-stone-500">Comanda #{{ order.order_number }}</p>
                <p class="mt-1 text-3xl font-black text-stone-900">
                    {{ Number(order.total).toFixed(2) }} MDL
                </p>
            </div>

            <div class="mt-6 rounded-2xl border border-stone-200 bg-stone-50 p-4 text-xs text-stone-600">
                <p class="font-bold text-stone-800">Card de test precompletat</p>
                <p class="mt-1 font-mono">4242 •••• •••• 4242 | EXP 12/28 | CVC 999</p>
            </div>

            <p v-if="errorMessage" class="mt-3 text-xs font-bold text-red-600">
                {{ errorMessage }}
            </p>

            <div class="mt-6 space-y-3">
                <button
                    type="button"
                    :disabled="processing"
                    @click="simulateCardPayment(true)"
                    class="w-full rounded-xl bg-emerald-600 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700 disabled:opacity-50"
                >
                    {{ processing ? 'Se procesează...' : `Autorizează plata (${Number(order.total).toFixed(0)} MDL)` }}
                </button>

                <button
                    type="button"
                    :disabled="processing"
                    @click="simulateCardPayment(false)"
                    class="w-full rounded-xl border border-stone-200 py-2.5 text-xs font-bold text-stone-600 hover:bg-stone-100"
                >
                    Simulează plată respinsă (invalid signature)
                </button>
            </div>
        </div>
    </div>
</template>