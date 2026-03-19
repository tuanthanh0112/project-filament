import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

export default function StockIn() {
    return (
        <AuthenticatedLayout>
            <Head title="Stock In" />
            <div>
                <h1>Stock In</h1>
            </div>
        </AuthenticatedLayout>
    )
}