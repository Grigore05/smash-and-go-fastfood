<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{
    order: {
        order_number: string;
        status: string;
        delivery_type: string;
        customer_name: string;
        customer_phone: string;
        delivery_address: string | null;
        subtotal: string;
        delivery_fee: string;
        total: string;
        payment_method: string;
        payment_status: string;
        items: {
            id: number;
            product_name_snapshot: string;
            options_snapshot: { name: string }[] | null;
            quantity: number;
            total_price: string;
        }[];
    };
}>();

const statusLabels: Record<string, string> = {
    pending: 'În așteptare',
    paid: 'Plătită',
    preparing: 'În preparare',
    out_for_delivery: 'În livrare',
    delivered: 'Livrată',
    cancelled: 'Anulată',
};

const paymentStatusLabels: Record<string, string> = {
    unpaid: 'Neachitată',
    paid: 'Achitată',
    failed: 'Eșuată',
    refunded: 'Rambursată',
};

const canRetryPayment = computed(
    () => props.order.payment_method === 'card' && props.order.payment_status !== 'paid',
);
</script>

<template>
    <Head :title="`Comanda ${order.order_number}`" />

    <div class="min-h-screen bg-stone-50 px-4 py-8 text-stone-900 sm:py-12">
        <div class="mx-auto max-w-xl rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <div
                :class="[
                    'inline-flex rounded-full px-3 py-1 text-xs font-bold',
                    order.payment_status === 'paid' || order.payment_method === 'cash'
                        ? 'bg-emerald-100 text-emerald-800'
                        : 'bg-amber-100 text-amber-800',
                ]"
            >
                {{
                    order.payment_method === 'cash'
                        ? 'Comandă înregistrată'
                        : order.payment_status === 'paid'
                          ? 'Plată confirmată'
                          : order.payment_status === 'failed'
                            ? 'Plată eșuată'
                            : 'Așteptare plată'
                }}
            </div>
            <h1 class="mt-3 text-2xl font-black sm:text-3xl">Comanda #{{ order.order_number }}</h1>
            <p class="mt-1 text-sm text-stone-500">
                Mulțumim, <span class="font-semibold text-stone-800">{{ order.customer_name }}</span>!
                Status actual:
                <span class="font-bold uppercase text-orange-600">
                    {{ statusLabels[order.status] ?? order.status }}
                </span>
            </p>

            <div class="mt-6 space-y-3 border-y border-stone-100 py-4">
                <div
                    v-for="item in order.items"
                    :key="item.id"
                    class="flex items-start justify-between gap-3 text-sm"
                >
                    <div>
                        <p class="font-bold text-stone-800">
                            {{ item.quantity }}x {{ item.product_name_snapshot }}
                        </p>
                        <p v-if="item.options_snapshot?.length" class="text-xs text-stone-500">
                            {{ item.options_snapshot.map((o) => o.name).join(', ') }}
                        </p>
                    </div>
                    <span class="font-bold">{{ Number(item.total_price).toFixed(2) }} MDL</span>
                </div>
            </div>

            <div class="mt-4 space-y-1.5 text-sm">
                <div class="flex justify-between text-stone-600">
                    <span>Metodă plată</span>
                    <span class="font-semibold">
                        {{ order.payment_method }} ({{ paymentStatusLabels[order.payment_status] ?? order.payment_status }})
                    </span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Livrare</span>
                    <span class="font-semibold">
                        {{ Number(order.delivery_fee) === 0 ? 'GRATUIT' : `${Number(order.delivery_fee).toFixed(2)} MDL` }}
                    </span>
                </div>
                <div class="flex justify-between pt-2 text-lg font-extrabold">
                    <span>Total</span>
                    <span class="text-orange-600">{{ Number(order.total).toFixed(2) }} MDL</span>
                </div>
            </div>

            <Link
                v-if="canRetryPayment"
                :href="route('orders.pay', order.order_number)"
                class="mt-6 block w-full rounded-xl bg-gradient-to-r from-orange-600 to-red-600 py-3.5 text-center text-sm font-bold text-white shadow-lg shadow-orange-600/20 hover:from-orange-700 hover:to-red-700"
            >
                {{ order.payment_status === 'failed' ? 'Încearcă din nou plata' : 'Plătește acum' }}
            </Link>

            <Link
                :href="route('menu.index')"
                class="mt-4 block w-full rounded-xl bg-stone-900 py-3.5 text-center text-sm font-bold text-white hover:bg-stone-800"
            >
                Înapoi la meniu
            </Link>
        </div>
    </div>
</template>