export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type PaginatedData<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    prev_page_url: string | null;
    next_page_url: string | null;
    links: PaginationLink[];
};

export type ProductRecord = {
    id: number;
    name: string;
    price: number;
    created_at?: string | null;
};

export type ProductOption = {
    id: number;
    name: string;
    price?: number;
};

export type PresetRecord = {
    id: number;
    product_id?: number;
    name: string;
    product?: string | null;
    min_temp: number;
    max_temp: number;
    target_temp: number;
    flame_level: string;
    fry_time: number;
};

export type PresetOption = {
    id: number;
    product_id: number;
    name: string;
};

export type FryLogRecord = {
    id: number;
    product_id?: number;
    preset_id?: number;
    fry_date: string;
    product?: string | null;
    preset?: string | null;
    qty: number;
    temperature: number;
    fry_time: number;
    result: string;
    notes?: string | null;
};

export type SaleItemForm = {
    id?: number;
    product_id: number | null;
    qty: number | null;
    price: number | null;
    subtotal?: number;
    product?: string | null;
};

export type SaleRecord = {
    id: number;
    sale_date: string;
    user?: string | null;
    total_qty?: number;
    total_amount: number;
    notes?: string | null;
    sale_items?: SaleItemForm[];
};
