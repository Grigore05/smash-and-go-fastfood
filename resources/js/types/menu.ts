export interface ProductOption {
    id: number;
    product_id: number;
    group_name: string;
    name: string;
    price_delta: string;
    is_required: boolean;
}

export interface Product {
    id: number;
    category_id: number;
    name: string;
    slug: string;
    description: string | null;
    base_price: string;
    image_path: string | null;
    is_available: boolean;
    options: ProductOption[];
}

export interface Category {
    id: number;
    name: string;
    slug: string;
    sort_order: number;
    is_active: boolean;
    products: Product[];
}

export interface CartItem {
    key: string;
    product: Product;
    selectedOptions: ProductOption[];
    quantity: number;
    unitPrice: number;
}