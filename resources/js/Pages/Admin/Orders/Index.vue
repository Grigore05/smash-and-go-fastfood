<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

interface OrderItem {
    id: number;
    product_name_snapshot: string;
    options_snapshot: { name: string }[] | null;
    quantity: number;
    total_price: string;
}

interface Order {
    id: number;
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
    notes: string | null;
    created_at: string;
    items: OrderItem[];
}

const props = defineProps<{
    orders: Order[];
    currentFilter: string;
    stats: {
        pending: number;
        preparing: number;
        out_for_delivery: number;
        today_revenue: number;
    };
}>();

const filters = [
    { key: 'active', label: 'Active' },
    { key: 'pending', label: 'Noi' },
    { key: 'paid', label: 'Plătite' },
    { key: 'preparing', label: 'În preparare' },
    { key: 'out_for_delivery', label: 'În livrare' },
    { key: 'delivered', label: 'Livrate' },
    { key: 'cancelled', label: 'Anulate' },
    { key: 'all', label: 'Toate' },
];

const statusLabels: Record<string, string> = {
    pending: 'Nouă',
    paid: 'Plătită',
    preparing: 'În preparare',
    out_for_delivery: 'În livrare',
    delivered: 'Livrată',
    cancelled: 'Anulată',
};

const statusColors: Record<string, string> = {
    pending: 'bg-amber-100 text-amber-800',
    paid: 'bg-sky-100 text-sky-800',
    preparing: 'bg-orange-100 text-orange-800',
    out_for_delivery: 'bg-indigo-100 text-indigo-800',
    delivered: 'bg-emerald-100 text-emerald-800',
    cancelled: 'bg-red-100 text-red-800',
};

const nextStatuses: Record<string, string[]> = {
    pending: ['preparing', 'cancelled'],
    paid: ['preparing', 'cancelled'],
    preparing: ['out_for_delivery', 'cancelled'],
    out_for_delivery: ['delivered', 'cancelled'],
    delivered: [],
    cancelled: [],
};

const activeOrders = computed(() =>
    props.orders.filter((order) => nextStatuses[order.status]?.length > 0),
);

function applyFilter(key: string) {
    router.get(
        route('admin.orders.index'),
        key === 'active' ? {} : { status: key },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function updateStatus(order: Order, status: string) {
    router.patch(
        route('admin.orders.status', order.id),
        { status },
        { preserveScroll: true },
    );
}

function formatDate(value: string) {
    return new Date(value).toLocaleString('ro-RO', {
        day: '2-digit',
        month: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
    });
}
</script>

<template>
    <Head title="Comenzi — Admin" />

    <div class="min-h-screen bg-stone-100 text-stone-900">
        <header class="border-b border-stone-200 bg-stone-900 text-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6">
                <div class="flex items-center gap-4">
                    <span class="text-lg font-black text-orange-400">Smash &amp; Go • Admin</span>
                    <nav class="flex items-center gap-2 text-xs font-semibold sm:text-sm">
                        <Link
                            :href="route('admin.orders.index')"
                            class="rounded-lg bg-orange-600 px-3 py-1.5 text-white"
                        >
                            Comenzi
                        </Link>
                        <Link
                            v-if="$page.props.auth.user?.role === 'admin'"
                            :href="route('admin.products.index')"
                            class="rounded-lg bg-stone-800 px-3 py-1.5 text-stone-200 hover:bg-stone-700"
                        >
                            Meniu &amp; Stoc
                        </Link>
                    </nav>
                </div>
                <Link :href="route('menu.index')" class="text-xs text-stone-300 hover:text-white sm:text-sm">
                    Vezi site-ul →
                </Link>
            </div>
        </header>

        <main class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-bold uppercase text-stone-500">Comenzi noi</p>
                    <p class="mt-1 text-2xl font-black text-amber-600">{{ props.stats.pending }}</p>
                </div>
                <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-bold uppercase text-stone-500">În preparare</p>
                    <p class="mt-1 text-2xl font-black text-orange-600">{{ props.stats.preparing }}</p>
                </div>
                <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-bold uppercase text-stone-500">În livrare</p>
                    <p class="mt-1 text-2xl font-black text-indigo-600">{{ props.stats.out_for_delivery }}</p>
                </div>
                <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-bold uppercase text-stone-500">Încasări azi</p>
                    <p class="mt-1 text-2xl font-black text-emerald-600">
                        {{ props.stats.today_revenue.toFixed(0) }} <span class="text-sm">MDL</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    v-for="filter in filters"
                    :key="filter.key"
                    type="button"
                    @click="applyFilter(filter.key)"
                    :class="[
                        'rounded-full px-4 py-1.5 text-xs font-semibold transition sm:text-sm',
                        props.currentFilter === filter.key
                            ? 'bg-orange-600 text-white shadow-sm'
                            : 'bg-white text-stone-700 hover:bg-stone-200',
                    ]"
                >
                    {{ filter.label }}
                </button>
            </div>

            <div v-if="props.orders.length === 0" class="rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center">
                <p class="font-semibold text-stone-700">Nu există comenzi pentru acest filtru.</p>
            </div>

            <div v-else class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <article
                    v-for="order in props.orders"
                    :key="order.id"
                    class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-lg font-extrabold">#{{ order.order_number }}</h2>
                                <span
                                    :class="[
                                        'rounded-full px-2.5 py-0.5 text-[11px] font-bold',
                                        statusColors[order.status] ?? 'bg-stone-100 text-stone-700',
                                    ]"
                                >
                                    {{ statusLabels[order.status] ?? order.status }}
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-stone-500">{{ formatDate(order.created_at) }}</p>
                        </div>
                        <p class="text-lg font-black text-orange-600">{{ Number(order.total).toFixed(2) }} MDL</p>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-2 text-sm sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-bold uppercase text-stone-400">Client</p>
                            <p class="font-semibold text-stone-800">{{ order.customer_name }}</p>
                            <p class="text-stone-600">{{ order.customer_phone }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase text-stone-400">Livrare</p>
                            <p class="font-semibold text-stone-800">
                                {{ order.delivery_type === 'delivery' ? 'La adresă' : 'Ridicare din local' }}
                            </p>
                            <p v-if="order.delivery_address" class="text-stone-600">
                                {{ order.delivery_address }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-stone-100 pt-3">
                        <p class="text-xs font-bold uppercase text-stone-400">Produse</p>
                        <ul class="mt-1.5 space-y-1.5 text-sm">
                            <li
                                v-for="item in order.items"
                                :key="item.id"
                                class="flex items-start justify-between gap-3"
                            >
                                <div>
                                    <span class="font-bold text-stone-800">
                                        {{ item.quantity }}x {{ item.product_name_snapshot }}
                                    </span>
                                    <p v-if="item.options_snapshot?.length" class="text-xs text-stone-500">
                                        {{ item.options_snapshot.map((o) => o.name).join(', ') }}
                                    </p>
                                </div>
                                <span class="font-semibold text-stone-700">
                                    {{ Number(item.total_price).toFixed(2) }}
                                </span>
                            </li>
                        </ul>
                        <p v-if="order.notes" class="mt-2 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">
                            <span class="font-bold">Mențiuni:</span> {{ order.notes }}
                        </p>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-stone-100 pt-3">
                        <span class="text-xs font-semibold uppercase text-stone-500">
                            Plată: {{ order.payment_method }} ({{ order.payment_status }})
                        </span>

                        <div v-if="activeOrders.length && nextStatuses[order.status]?.length" class="flex flex-wrap gap-2">
                            <button
                                v-for="status in nextStatuses[order.status]"
                                :key="status"
                                type="button"
                                @click="updateStatus(order, status)"
                                :class="[
                                    'rounded-xl px-3.5 py-2 text-xs font-extrabold transition',
                                    status === 'cancelled'
                                        ? 'bg-red-100 text-red-700 hover:bg-red-200'
                                        : 'bg-orange-600 text-white hover:bg-orange-700',
                                ]"
                            >
                                {{ statusLabels[status] ?? status }}
                            </button>
                        </div>
                    </div>
                </article>
            </div>
        </main>
    </div>
</template>
