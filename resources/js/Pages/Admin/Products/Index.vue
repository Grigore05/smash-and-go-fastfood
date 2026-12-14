<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';

interface Category {
    id: number;
    name: string;
}

interface Product {
    id: number;
    name: string;
    base_price: string;
    image_path: string | null;
    is_available: boolean;
    category: Category;
}

const props = defineProps<{
    categories: Category[];
    products: Product[];
}>();

const form = useForm({
    category_id: props.categories[0]?.id ?? '',
    name: '',
    description: '',
    base_price: '',
    image: null as File | null,
});

function handleFileChange(event: Event) {
    const target = event.target as HTMLInputElement;
    form.image = target.files?.[0] ?? null;
}

function createProduct() {
    form.post(route('admin.products.store'), {
        forceFormData: true,
        onSuccess: () => form.reset('name', 'description', 'base_price', 'image'),
    });
}

function toggleProduct(id: number) {
    router.patch(route('admin.products.toggle', id), {}, { preserveScroll: true });
}
</script>

<template>
    <Head title="Administrare Meniu" />

    <div class="min-h-screen bg-stone-100 text-stone-900">
        <header class="border-b border-stone-200 bg-stone-900 text-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6">
                <div class="flex items-center gap-4">
                    <span class="text-lg font-black text-orange-400">Smash &amp; Go • Admin</span>
                    <nav class="flex items-center gap-2 text-xs font-semibold sm:text-sm">
                        <Link
                            :href="route('admin.orders.index')"
                            class="rounded-lg bg-stone-800 px-3 py-1.5 text-stone-200 hover:bg-stone-700"
                        >
                            Comenzi
                        </Link>
                        <Link
                            :href="route('admin.products.index')"
                            class="rounded-lg bg-orange-600 px-3 py-1.5 text-white"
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

        <main class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-6 sm:px-6 lg:grid-cols-3">
            <form
                @submit.prevent="createProduct"
                class="h-fit rounded-2xl border border-stone-200 bg-white p-5 shadow-sm"
            >
                <h2 class="text-lg font-extrabold">Adaugă produs nou</h2>

                <div class="mt-4 space-y-3.5 text-sm">
                    <div>
                        <label class="block text-xs font-bold uppercase text-stone-600">Categorie</label>
                        <select
                            v-model="form.category_id"
                            class="mt-1 w-full rounded-xl border-stone-300 text-sm"
                        >
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                {{ cat.name }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-stone-600">Nume produs *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="ex: Bacon BBQ Burger"
                            class="mt-1 w-full rounded-xl border-stone-300 text-sm"
                        />
                        <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-stone-600">Preț de bază (MDL) *</label>
                        <input
                            v-model="form.base_price"
                            type="number"
                            step="0.01"
                            placeholder="135"
                            class="mt-1 w-full rounded-xl border-stone-300 text-sm"
                        />
                        <p v-if="form.errors.base_price" class="mt-1 text-xs text-red-600">
                            {{ form.errors.base_price }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-stone-600">Descriere</label>
                        <textarea
                            v-model="form.description"
                            rows="2"
                            class="mt-1 w-full rounded-xl border-stone-300 text-sm"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-stone-600">
                            Imagine produs (JPG, PNG, WebP • max 2MB)
                        </label>
                        <input
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            @change="handleFileChange"
                            class="mt-1 block w-full text-xs text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-3 file:py-2 file:font-bold file:text-orange-700 hover:file:bg-orange-100"
                        />
                        <p v-if="form.errors.image" class="mt-1 text-xs text-red-600">{{ form.errors.image }}</p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full rounded-xl bg-orange-600 py-3 font-extrabold text-white hover:bg-orange-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Se încarcă...' : 'Salvează produsul' }}
                    </button>
                </div>
            </form>

            <div class="space-y-3 lg:col-span-2">
                <div
                    v-for="product in products"
                    :key="product.id"
                    class="flex items-center justify-between gap-4 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm"
                >
                    <div class="flex items-center gap-3.5">
                        <img
                            v-if="product.image_path"
                            :src="product.image_path"
                            :alt="product.name"
                            class="h-14 w-14 rounded-xl object-cover"
                        />
                        <div>
                            <span class="text-xs font-bold uppercase text-orange-600">
                                {{ product.category?.name }}
                            </span>
                            <h3 class="font-bold text-stone-900">{{ product.name }}</h3>
                            <p class="text-sm font-extrabold text-stone-700">
                                {{ Number(product.base_price).toFixed(2) }} MDL
                            </p>
                        </div>
                    </div>

                    <button
                        @click="toggleProduct(product.id)"
                        :class="[
                            'rounded-xl px-4 py-2 text-xs font-extrabold transition',
                            product.is_available
                                ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200'
                                : 'bg-red-100 text-red-700 hover:bg-red-200',
                        ]"
                    >
                        {{ product.is_available ? 'În stoc (Activ)' : 'Indisponibil' }}
                    </button>
                </div>
            </div>
        </main>
    </div>
</template>