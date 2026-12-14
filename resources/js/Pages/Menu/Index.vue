<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import type { CartItem, Category, Product, ProductOption } from '@/types/menu';

const props = defineProps<{
    categories: Category[];
}>();

const selectedCategoryId = ref<number | null>(null);
const searchQuery = ref<string>('');
const activeProduct = ref<Product | null>(null);
const selectedOptionIds = ref<number[]>([]);
const modalQuantity = ref<number>(1);
const cart = ref<CartItem[]>([]);
const mobileCartOpen = ref<boolean>(false);
const checkoutOpen = ref<boolean>(false);

const FREE_DELIVERY_THRESHOLD = 300;
const DELIVERY_FEE = 45;

const fallbackImages: Record<string, string> = {
    'classic-smash-burger':
        'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=80',
    'double-spicy-burger':
        'https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?auto=format&fit=crop&w=800&q=80',
    'pizza-margherita':
        'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=800&q=80',
    'pizza-diavola':
        'https://images.unsplash.com/photo-1628840042765-356cda07504e?auto=format&fit=crop&w=800&q=80',
    'cartofi-parmezan-usturoi':
        'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=800&q=80',
    'coca-cola-05':
        'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=800&q=80',
};

function getProductImage(product: Product): string {
    if (product.image_path) return product.image_path;
    return (
        fallbackImages[product.slug] ??
        'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=800&q=80'
    );
}

onMounted(() => {
    const saved = localStorage.getItem('fastfood_cart');
    if (saved) {
        try {
            cart.value = JSON.parse(saved);
        } catch {
            cart.value = [];
        }
    }
});

watch(
    cart,
    (newCart) => {
        localStorage.setItem('fastfood_cart', JSON.stringify(newCart));
        if (newCart.length === 0) {
            mobileCartOpen.value = false;
            checkoutOpen.value = false;
        }
    },
    { deep: true },
);

const visibleCategories = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();

    return props.categories
        .filter((c) => !selectedCategoryId.value || c.id === selectedCategoryId.value)
        .map((cat) => ({
            ...cat,
            products: q
                ? cat.products.filter(
                      (p) =>
                          p.name.toLowerCase().includes(q) ||
                          (p.description && p.description.toLowerCase().includes(q)),
                  )
                : cat.products,
        }))
        .filter((cat) => cat.products.length > 0);
});

const groupedOptions = computed(() => {
    if (!activeProduct.value) return {};
    return activeProduct.value.options.reduce<Record<string, ProductOption[]>>((acc, opt) => {
        if (!acc[opt.group_name]) acc[opt.group_name] = [];
        acc[opt.group_name].push(opt);
        return acc;
    }, {});
});

const activeUnitPrice = computed(() => {
    if (!activeProduct.value) return 0;
    const base = parseFloat(activeProduct.value.base_price);
    const extras = activeProduct.value.options
        .filter((o) => selectedOptionIds.value.includes(o.id))
        .reduce((sum, o) => sum + parseFloat(o.price_delta), 0);
    return base + extras;
});

function handleProductAction(product: Product) {
    if (!product.options || product.options.length === 0) {
        const key = `${product.id}:`;
        const existing = cart.value.find((item) => item.key === key);
        if (existing) {
            existing.quantity += 1;
        } else {
            cart.value.push({
                key,
                product,
                selectedOptions: [],
                quantity: 1,
                unitPrice: parseFloat(product.base_price),
            });
        }
        return;
    }

    openProductModal(product);
}

function openProductModal(product: Product) {
    activeProduct.value = product;
    modalQuantity.value = 1;
    selectedOptionIds.value = [];

    const groups = new Set(product.options.filter((o) => o.is_required).map((o) => o.group_name));
    groups.forEach((groupName) => {
        const firstRequired = product.options.find(
            (o) => o.group_name === groupName && o.is_required,
        );
        if (firstRequired) {
            selectedOptionIds.value.push(firstRequired.id);
        }
    });
}

function toggleOption(option: ProductOption) {
    if (option.is_required) {
        const sameGroupIds =
            activeProduct.value?.options
                .filter((o) => o.group_name === option.group_name)
                .map((o) => o.id) ?? [];
        selectedOptionIds.value = selectedOptionIds.value.filter(
            (id) => !sameGroupIds.includes(id),
        );
        selectedOptionIds.value.push(option.id);
        return;
    }

    const idx = selectedOptionIds.value.indexOf(option.id);
    if (idx === -1) {
        selectedOptionIds.value.push(option.id);
    } else {
        selectedOptionIds.value.splice(idx, 1);
    }
}

function addToCart() {
    if (!activeProduct.value) return;

    const chosenOptions = activeProduct.value.options
        .filter((o) => selectedOptionIds.value.includes(o.id))
        .sort((a, b) => a.id - b.id);

    const key = `${activeProduct.value.id}:${chosenOptions.map((o) => o.id).join(',')}`;
    const existing = cart.value.find((item) => item.key === key);

    if (existing) {
        existing.quantity += modalQuantity.value;
    } else {
        cart.value.push({
            key,
            product: activeProduct.value,
            selectedOptions: chosenOptions,
            quantity: modalQuantity.value,
            unitPrice: activeUnitPrice.value,
        });
    }

    activeProduct.value = null;
}

function updateCartQuantity(key: string, delta: number) {
    const idx = cart.value.findIndex((item) => item.key === key);
    if (idx === -1) return;

    cart.value[idx].quantity += delta;
    if (cart.value[idx].quantity <= 0) {
        cart.value.splice(idx, 1);
    }
}

const totalItemsCount = computed(() =>
    cart.value.reduce((sum, item) => sum + item.quantity, 0),
);

const cartSubtotal = computed(() =>
    cart.value.reduce((sum, item) => sum + item.unitPrice * item.quantity, 0),
);

const checkoutForm = useForm({
    delivery_type: 'delivery' as 'delivery' | 'pickup',
    customer_name: '',
    customer_phone: '',
    delivery_address: '',
    payment_method: 'card' as 'card' | 'cash',
    notes: '',
    items: [] as { product_id: number; quantity: number; option_ids: number[] }[],
});

const currentDeliveryFee = computed(() => {
    if (cart.value.length === 0 || checkoutForm.delivery_type === 'pickup') return 0;
    return cartSubtotal.value >= FREE_DELIVERY_THRESHOLD ? 0 : DELIVERY_FEE;
});

const cartTotal = computed(() => cartSubtotal.value + currentDeliveryFee.value);

const freeDeliveryProgress = computed(() =>
    Math.min(100, Math.round((cartSubtotal.value / FREE_DELIVERY_THRESHOLD) * 100)),
);

const remainingForFreeDelivery = computed(() =>
    Math.max(0, FREE_DELIVERY_THRESHOLD - cartSubtotal.value),
);

function openCheckout() {
    mobileCartOpen.value = false;
    checkoutOpen.value = true;
}

function submitOrder() {
    checkoutForm.items = cart.value.map((item) => ({
        product_id: item.product.id,
        quantity: item.quantity,
        option_ids: item.selectedOptions.map((o) => o.id),
    }));

    checkoutForm.post(route('orders.store'), {
        onSuccess: () => {
            cart.value = [];
            localStorage.removeItem('fastfood_cart');
            checkoutOpen.value = false;
        },
    });
}
</script>

<template>
    <Head title="Smash & Go — Burgeri & Pizza" />

    <div class="min-h-screen bg-stone-50 pb-24 text-stone-900 antialiased lg:pb-0">
        <!-- Navbar -->
        <header class="sticky top-0 z-30 border-b border-stone-200/80 bg-white/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
                <Link :href="route('menu.index')" class="flex items-center gap-2.5">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-orange-500 to-red-600 text-base font-black text-white shadow-md shadow-orange-500/20"
                    >
                        S&amp;G
                    </div>
                    <div>
                        <span class="block text-base font-extrabold leading-none tracking-tight text-stone-900 sm:text-lg">
                            Smash &amp; Go
                        </span>
                        <span class="text-[11px] font-medium text-stone-500 sm:text-xs">
                            30–45 min • Livrare
                        </span>
                    </div>
                </Link>

                <!-- Search bar desktop -->
                <div class="hidden max-w-md flex-1 md:block">
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Caută burger, pizza, sos..."
                        class="w-full rounded-full border-stone-200 bg-stone-100 px-4 py-2 text-sm text-stone-800 placeholder-stone-400 transition focus:border-orange-500 focus:bg-white focus:ring-orange-500"
                    />
                </div>

                <!-- Auth links -->
                <div class="flex items-center gap-2 text-xs font-semibold sm:text-sm">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="rounded-full border border-stone-200 bg-white px-3.5 py-2 text-stone-800 shadow-sm transition hover:bg-stone-50"
                    >
                        {{ $page.props.auth.user.name }}
                    </Link>
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="rounded-full px-3 py-2 text-stone-600 transition hover:bg-stone-100"
                        >
                            Intră în cont
                        </Link>
                        <Link
                            :href="route('register')"
                            class="rounded-full bg-stone-900 px-3.5 py-2 text-white shadow-sm transition hover:bg-stone-800"
                        >
                            Cont nou
                        </Link>
                    </template>
                </div>
            </div>

            <!-- Search bar mobil -->
            <div class="border-t border-stone-100 px-4 py-2 md:hidden">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Caută în meniu..."
                    class="w-full rounded-full border-stone-200 bg-stone-100 px-4 py-2 text-sm text-stone-800 placeholder-stone-400 focus:border-orange-500 focus:bg-white focus:ring-orange-500"
                />
            </div>
        </header>

        <!-- Hero Banner -->
        <section class="relative overflow-hidden bg-stone-900 text-white">
            <img
                src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1600&q=80"
                alt="Smash Burger Hero"
                class="absolute inset-0 h-full w-full object-cover opacity-35"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-stone-950 via-stone-950/85 to-transparent" />

            <div class="relative mx-auto max-w-7xl px-4 py-9 sm:px-6 sm:py-14">
                <div class="max-w-xl">
                    <div class="mb-2.5 inline-flex items-center gap-2 rounded-full bg-orange-500/20 px-3 py-1 text-xs font-semibold text-orange-300 ring-1 ring-inset ring-orange-400/30">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Deschis acum • Până la 23:00
                    </div>
                    <h1 class="text-2xl font-black tracking-tight sm:text-5xl">
                        Burgeri fierbinți și pizza pe vatră, direct la ușa ta.
                    </h1>
                    <p class="mt-2.5 text-xs text-stone-300 sm:text-base">
                        Preparate proaspăt la comandă. Livrare gratuită peste
                        <span class="font-bold text-white">300 MDL</span>.
                    </p>
                </div>
            </div>
        </section>

        <!-- Bară Categorii Sticky -->
        <div class="sticky top-[105px] z-20 border-b border-stone-200 bg-white/95 shadow-sm backdrop-blur md:top-[65px]">
            <div class="mx-auto flex max-w-7xl items-center gap-2 overflow-x-auto px-4 py-2.5 sm:px-6">
                <button
                    @click="selectedCategoryId = null"
                    :class="[
                        'whitespace-nowrap rounded-full px-4 py-1.5 text-xs font-semibold transition sm:text-sm',
                        selectedCategoryId === null
                            ? 'bg-orange-600 text-white shadow-sm shadow-orange-600/30'
                            : 'bg-stone-100 text-stone-700 hover:bg-stone-200',
                    ]"
                >
                    Toate
                </button>
                <button
                    v-for="cat in categories"
                    :key="cat.id"
                    @click="selectedCategoryId = cat.id"
                    :class="[
                        'whitespace-nowrap rounded-full px-4 py-1.5 text-xs font-semibold transition sm:text-sm',
                        selectedCategoryId === cat.id
                            ? 'bg-orange-600 text-white shadow-sm shadow-orange-600/30'
                            : 'bg-stone-100 text-stone-700 hover:bg-stone-200',
                    ]"
                >
                    {{ cat.name }}
                </button>
            </div>
        </div>

        <!-- Conținut principal -->
        <main class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-6 sm:px-6 sm:py-8 lg:grid-cols-12">
            <!-- Coloana Stânga: Produse -->
            <div class="space-y-10 lg:col-span-8">
                <div
                    v-if="visibleCategories.length === 0"
                    class="rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center"
                >
                    <p class="text-base font-semibold text-stone-700">
                        Nu am găsit niciun produs pentru "{{ searchQuery }}".
                    </p>
                    <button
                        @click="
                            searchQuery = '';
                            selectedCategoryId = null;
                        "
                        class="mt-3 text-sm font-semibold text-orange-600 hover:underline"
                    >
                        Resetează filtrele
                    </button>
                </div>

                <section v-for="category in visibleCategories" :key="category.id">
                    <div class="mb-4 flex items-baseline justify-between">
                        <h2 class="text-xl font-extrabold tracking-tight text-stone-900 sm:text-2xl">
                            {{ category.name }}
                        </h2>
                        <span class="text-xs font-medium text-stone-400">
                            {{ category.products.length }} produse
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
                        <article
                            v-for="product in category.products"
                            :key="product.id"
                            @click="openProductModal(product)"
                            class="group flex cursor-pointer flex-col overflow-hidden rounded-2xl border border-stone-200/90 bg-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-orange-300 hover:shadow-md"
                        >
                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-stone-100">
                                <img
                                    :src="getProductImage(product)"
                                    :alt="product.name"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                />
                                <span
                                    v-if="product.options.length > 0"
                                    class="absolute left-3 top-3 rounded-full bg-stone-900/75 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur-sm"
                                >
                                    Personalizabil
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col justify-between p-4">
                                <div>
                                    <h3 class="text-base font-bold text-stone-900 transition group-hover:text-orange-600">
                                        {{ product.name }}
                                    </h3>
                                    <p
                                        v-if="product.description"
                                        class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-stone-500"
                                    >
                                        {{ product.description }}
                                    </p>
                                </div>

                                <div class="mt-4 flex items-center justify-between border-t border-stone-100 pt-3">
                                    <div>
                                        <span class="text-xs text-stone-400">de la</span>
                                        <p class="text-lg font-extrabold text-stone-900">
                                            {{ Number(product.base_price).toFixed(0) }}
                                            <span class="text-xs font-bold text-stone-500">MDL</span>
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        @click.stop="handleProductAction(product)"
                                        class="inline-flex items-center gap-1.5 rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm shadow-orange-600/20 transition hover:bg-orange-700 active:scale-95"
                                    >
                                        <span>+ Adaugă</span>
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                </section>
            </div>

            <!-- Coloana Dreapta: Coș Desktop -->
            <aside class="hidden lg:col-span-4 lg:block">
                <div class="sticky top-[132px] overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                    <div class="border-b border-stone-100 bg-stone-50/70 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-extrabold text-stone-900">Comanda ta</h2>
                            <span
                                v-if="totalItemsCount > 0"
                                class="rounded-full bg-orange-100 px-2.5 py-0.5 text-xs font-bold text-orange-700"
                            >
                                {{ totalItemsCount }} {{ totalItemsCount === 1 ? 'produs' : 'produse' }}
                            </span>
                        </div>

                        <div v-if="cart.length > 0" class="mt-3">
                            <p v-if="remainingForFreeDelivery > 0" class="text-xs text-stone-600">
                                Mai adaugă
                                <span class="font-bold text-orange-600">
                                    {{ remainingForFreeDelivery.toFixed(0) }} MDL
                                </span>
                                pentru <span class="font-bold text-emerald-600">livrare GRATUITĂ</span>!
                            </p>
                            <p v-else class="text-xs font-semibold text-emerald-600">
                                Ai deblocat livrarea GRATUITĂ!
                            </p>
                            <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-stone-200">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-orange-500 to-emerald-500 transition-all duration-300"
                                    :style="{ width: `${freeDeliveryProgress}%` }"
                                />
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div v-if="cart.length === 0" class="py-10 text-center">
                            <p class="font-semibold text-stone-800">Coșul tău este gol</p>
                            <p class="mt-1 text-xs text-stone-500">
                                Selectează produse din meniu pentru a începe comanda.
                            </p>
                        </div>

                        <div v-else>
                            <div class="max-h-80 space-y-4 overflow-y-auto pr-1">
                                <div
                                    v-for="item in cart"
                                    :key="item.key"
                                    class="flex items-start justify-between gap-3 border-b border-stone-100 pb-3.5"
                                >
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-stone-900">
                                            {{ item.product.name }}
                                        </p>
                                        <p
                                            v-if="item.selectedOptions.length"
                                            class="mt-0.5 text-xs text-stone-500"
                                        >
                                            {{ item.selectedOptions.map((o) => o.name).join(' • ') }}
                                        </p>
                                        <p class="mt-1 text-sm font-extrabold text-orange-600">
                                            {{ (item.unitPrice * item.quantity).toFixed(2) }} MDL
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-1.5 rounded-lg border border-stone-200 bg-stone-50 p-1">
                                        <button
                                            @click="updateCartQuantity(item.key, -1)"
                                            class="flex h-7 w-7 items-center justify-center rounded text-sm font-bold text-stone-700 hover:bg-white"
                                        >
                                            −
                                        </button>
                                        <span class="w-5 text-center text-xs font-bold">
                                            {{ item.quantity }}
                                        </span>
                                        <button
                                            @click="updateCartQuantity(item.key, 1)"
                                            class="flex h-7 w-7 items-center justify-center rounded text-sm font-bold text-stone-700 hover:bg-white"
                                        >
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 space-y-2 border-t border-stone-100 pt-4 text-sm">
                                <div class="flex justify-between text-stone-600">
                                    <span>Subtotal</span>
                                    <span class="font-semibold">{{ cartSubtotal.toFixed(2) }} MDL</span>
                                </div>
                                <div class="flex justify-between text-stone-600">
                                    <span>Livrare</span>
                                    <span
                                        :class="
                                            currentDeliveryFee === 0
                                                ? 'font-bold text-emerald-600'
                                                : 'font-semibold'
                                        "
                                    >
                                        {{
                                            currentDeliveryFee === 0
                                                ? 'GRATUIT'
                                                : `${currentDeliveryFee.toFixed(2)} MDL`
                                        }}
                                    </span>
                                </div>
                                <div class="flex justify-between border-t border-stone-100 pt-2 text-base font-extrabold text-stone-900">
                                    <span>Total de plată</span>
                                    <span>{{ cartTotal.toFixed(2) }} MDL</span>
                                </div>
                            </div>

                            <button
                                type="button"
                                @click="openCheckout"
                                class="mt-5 w-full rounded-xl bg-gradient-to-r from-orange-600 to-red-600 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-orange-600/25 transition hover:from-orange-700 hover:to-red-700 active:scale-[0.99]"
                            >
                                Mergi la Checkout ({{ cartTotal.toFixed(0) }} MDL)
                            </button>
                        </div>
                    </div>
                </div>
            </aside>
        </main>

        <!-- Buton fix Coș pe Mobil -->
        <div v-if="totalItemsCount > 0" class="fixed bottom-4 left-4 right-4 z-30 lg:hidden">
            <button
                @click="mobileCartOpen = true"
                class="flex w-full items-center justify-between rounded-2xl bg-stone-900 px-5 py-4 text-white shadow-2xl active:scale-[0.99]"
            >
                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-orange-600 text-xs font-extrabold">
                    {{ totalItemsCount }}
                </span>
                <span class="text-sm font-bold">Vezi comanda</span>
                <span class="text-sm font-extrabold">{{ cartTotal.toFixed(0) }} MDL</span>
            </button>
        </div>

        <!-- Sertar Coș pe Mobil (Bottom Sheet) -->
        <div
            v-if="mobileCartOpen"
            class="fixed inset-0 z-50 flex flex-col justify-end bg-stone-950/60 backdrop-blur-sm lg:hidden"
            @click.self="mobileCartOpen = false"
        >
            <div class="max-h-[85vh] overflow-y-auto rounded-t-3xl bg-white p-5 shadow-2xl">
                <div class="mb-4 flex items-center justify-between border-b border-stone-100 pb-3">
                    <h2 class="text-lg font-extrabold text-stone-900">Comanda ta ({{ totalItemsCount }})</h2>
                    <button
                        @click="mobileCartOpen = false"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-stone-100 text-stone-700"
                    >
                        ✕
                    </button>
                </div>

                <div class="space-y-3.5">
                    <div
                        v-for="item in cart"
                        :key="item.key"
                        class="flex items-center justify-between gap-3 border-b border-stone-100 pb-3"
                    >
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold text-stone-900">{{ item.product.name }}</p>
                            <p v-if="item.selectedOptions.length" class="text-xs text-stone-500">
                                {{ item.selectedOptions.map((o) => o.name).join(' • ') }}
                            </p>
                            <p class="mt-0.5 text-sm font-extrabold text-orange-600">
                                {{ (item.unitPrice * item.quantity).toFixed(2) }} MDL
                            </p>
                        </div>

                        <div class="flex items-center gap-2 rounded-xl border border-stone-200 bg-stone-50 p-1">
                            <button
                                @click="updateCartQuantity(item.key, -1)"
                                class="flex h-8 w-8 items-center justify-center rounded-lg font-bold text-stone-700"
                            >
                                −
                            </button>
                            <span class="w-5 text-center text-sm font-bold">{{ item.quantity }}</span>
                            <button
                                @click="updateCartQuantity(item.key, 1)"
                                class="flex h-8 w-8 items-center justify-center rounded-lg font-bold text-stone-700"
                            >
                                +
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-4 space-y-1.5 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>Subtotal</span>
                        <span class="font-semibold">{{ cartSubtotal.toFixed(2) }} MDL</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Livrare</span>
                        <span class="font-semibold">
                            {{ currentDeliveryFee === 0 ? 'GRATUIT' : `${currentDeliveryFee.toFixed(2)} MDL` }}
                        </span>
                    </div>
                    <div class="flex justify-between border-t pt-2 text-base font-extrabold">
                        <span>Total</span>
                        <span>{{ cartTotal.toFixed(2) }} MDL</span>
                    </div>
                </div>

                <button
                    type="button"
                    @click="openCheckout"
                    class="mt-5 w-full rounded-xl bg-orange-600 py-3.5 text-sm font-extrabold text-white shadow-lg"
                >
                    Continuă spre Checkout ({{ cartTotal.toFixed(0) }} MDL)
                </button>
            </div>
        </div>

        <!-- Modal Personalizare Produs -->
        <div
            v-if="activeProduct"
            class="fixed inset-0 z-50 flex items-end justify-center bg-stone-950/60 backdrop-blur-sm sm:items-center sm:p-4"
            @click.self="activeProduct = null"
        >
            <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl">
                <div class="relative h-44 w-full bg-stone-100 sm:h-48">
                    <img
                        :src="getProductImage(activeProduct)"
                        :alt="activeProduct.name"
                        class="h-full w-full object-cover"
                    />
                    <button
                        @click="activeProduct = null"
                        class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-stone-800 shadow backdrop-blur hover:bg-white"
                    >
                        ✕
                    </button>
                </div>

                <div class="p-5 sm:p-6">
                    <h3 class="text-xl font-extrabold text-stone-900 sm:text-2xl">{{ activeProduct.name }}</h3>
                    <p v-if="activeProduct.description" class="mt-1.5 text-sm text-stone-600">
                        {{ activeProduct.description }}
                    </p>

                    <div
                        v-if="Object.keys(groupedOptions).length"
                        class="mt-5 space-y-5"
                    >
                        <div v-for="(opts, groupName) in groupedOptions" :key="groupName">
                            <div class="mb-2 flex items-center justify-between">
                                <p class="text-xs font-extrabold uppercase tracking-wider text-stone-500">
                                    {{ groupName }}
                                </p>
                                <span
                                    v-if="opts[0]?.is_required"
                                    class="rounded-full bg-orange-100 px-2 py-0.5 text-[11px] font-bold text-orange-700"
                                >
                                    Obligatoriu
                                </span>
                            </div>

                            <div class="space-y-2">
                                <label
                                    v-for="opt in opts"
                                    :key="opt.id"
                                    :class="[
                                        'flex cursor-pointer items-center justify-between rounded-xl border p-3.5 transition',
                                        selectedOptionIds.includes(opt.id)
                                            ? 'border-orange-500 bg-orange-50/60'
                                            : 'border-stone-200 hover:bg-stone-50',
                                    ]"
                                >
                                    <div class="flex items-center gap-3">
                                        <input
                                            :type="opt.is_required ? 'radio' : 'checkbox'"
                                            :checked="selectedOptionIds.includes(opt.id)"
                                            @change="toggleOption(opt)"
                                            class="h-4 w-4 text-orange-600 focus:ring-orange-500"
                                        />
                                        <span class="text-sm font-semibold text-stone-800">
                                            {{ opt.name }}
                                        </span>
                                    </div>
                                    <span class="text-sm font-bold text-stone-600">
                                        {{
                                            Number(opt.price_delta) > 0
                                                ? `+${Number(opt.price_delta).toFixed(0)} MDL`
                                                : 'Inclus'
                                        }}
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between gap-3 border-t border-stone-100 pt-4">
                        <div class="flex items-center gap-2 rounded-xl border border-stone-200 bg-stone-50 px-2 py-1.5">
                            <button
                                @click="modalQuantity = Math.max(1, modalQuantity - 1)"
                                class="flex h-9 w-9 items-center justify-center rounded-lg font-bold text-stone-700 hover:bg-white"
                            >
                                −
                            </button>
                            <span class="w-6 text-center font-extrabold">{{ modalQuantity }}</span>
                            <button
                                @click="modalQuantity++"
                                class="flex h-9 w-9 items-center justify-center rounded-lg font-bold text-stone-700 hover:bg-white"
                            >
                                +
                            </button>
                        </div>

                        <button
                            @click="addToCart"
                            class="flex-1 rounded-xl bg-orange-600 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-orange-600/25 transition hover:bg-orange-700"
                        >
                            Adaugă • {{ (activeUnitPrice * modalQuantity).toFixed(0) }} MDL
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Checkout (Desktop + Mobil) -->
        <div
            v-if="checkoutOpen"
            class="fixed inset-0 z-50 flex items-end justify-center bg-stone-950/60 backdrop-blur-sm sm:items-center sm:p-4"
            @click.self="checkoutOpen = false"
        >
            <form
                @submit.prevent="submitOrder"
                class="max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-t-3xl bg-white p-5 shadow-2xl sm:rounded-3xl sm:p-6"
            >
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <h3 class="text-xl font-extrabold text-stone-900">Finalizare comandă</h3>
                    <button
                        type="button"
                        @click="checkoutOpen = false"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-stone-100 text-stone-700"
                    >
                        ✕
                    </button>
                </div>

                <div class="mt-4 space-y-4">
                    <!-- Tip livrare -->
                    <div class="grid grid-cols-2 gap-2 rounded-xl bg-stone-100 p-1">
                        <button
                            type="button"
                            @click="checkoutForm.delivery_type = 'delivery'"
                            :class="[
                                'rounded-lg py-2.5 text-sm font-bold transition',
                                checkoutForm.delivery_type === 'delivery'
                                    ? 'bg-white text-stone-900 shadow-sm'
                                    : 'text-stone-600',
                            ]"
                        >
                            Livrare la adresă
                        </button>
                        <button
                            type="button"
                            @click="checkoutForm.delivery_type = 'pickup'"
                            :class="[
                                'rounded-lg py-2.5 text-sm font-bold transition',
                                checkoutForm.delivery_type === 'pickup'
                                    ? 'bg-white text-stone-900 shadow-sm'
                                    : 'text-stone-600',
                            ]"
                        >
                            Ridicare din local
                        </button>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-stone-600">Numele tău *</label>
                        <input
                            v-model="checkoutForm.customer_name"
                            type="text"
                            placeholder="ex: Grigore"
                            class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                        />
                        <p v-if="checkoutForm.errors.customer_name" class="mt-1 text-xs text-red-600">
                            {{ checkoutForm.errors.customer_name }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-stone-600">Telefon *</label>
                        <input
                            v-model="checkoutForm.customer_phone"
                            type="tel"
                            placeholder="+373 60 000 000"
                            class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                        />
                        <p v-if="checkoutForm.errors.customer_phone" class="mt-1 text-xs text-red-600">
                            {{ checkoutForm.errors.customer_phone }}
                        </p>
                    </div>

                    <div v-if="checkoutForm.delivery_type === 'delivery'">
                        <label class="block text-xs font-bold uppercase text-stone-600">Adresa de livrare *</label>
                        <input
                            v-model="checkoutForm.delivery_address"
                            type="text"
                            placeholder="Strada, bloc, scară, apartament"
                            class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                        />
                        <p v-if="checkoutForm.errors.delivery_address" class="mt-1 text-xs text-red-600">
                            {{ checkoutForm.errors.delivery_address }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-stone-600">Metodă de plată</label>
                        <div class="mt-1.5 grid grid-cols-2 gap-2.5">
                            <button
                                type="button"
                                @click="checkoutForm.payment_method = 'card'"
                                :class="[
                                    'rounded-xl border p-3 text-left text-sm font-bold transition',
                                    checkoutForm.payment_method === 'card'
                                        ? 'border-orange-500 bg-orange-50 text-orange-800'
                                        : 'border-stone-200 text-stone-700',
                                ]"
                            >
                                Card online
                            </button>
                            <button
                                type="button"
                                @click="checkoutForm.payment_method = 'cash'"
                                :class="[
                                    'rounded-xl border p-3 text-left text-sm font-bold transition',
                                    checkoutForm.payment_method === 'cash'
                                        ? 'border-orange-500 bg-orange-50 text-orange-800'
                                        : 'border-stone-200 text-stone-700',
                                ]"
                            >
                                Numerar la livrare
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-stone-600">Mențiuni (opțional)</label>
                        <textarea
                            v-model="checkoutForm.notes"
                            rows="2"
                            placeholder="Interfon, fără ceapă, etc."
                            class="mt-1 w-full rounded-xl border-stone-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                        />
                    </div>
                </div>

                <div class="mt-5 border-t border-stone-100 pt-4">
                    <div class="mb-3 flex items-center justify-between text-base font-extrabold">
                        <span>Total de plată:</span>
                        <span class="text-orange-600">{{ cartTotal.toFixed(2) }} MDL</span>
                    </div>

                    <button
                        type="submit"
                        :disabled="checkoutForm.processing"
                        class="w-full rounded-xl bg-gradient-to-r from-orange-600 to-red-600 py-3.5 text-sm font-extrabold text-white shadow-lg transition hover:from-orange-700 hover:to-red-700 disabled:opacity-50"
                    >
                        {{ checkoutForm.processing ? 'Se trimite comanda...' : 'Plasează comanda' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>