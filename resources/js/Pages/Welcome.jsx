import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Welcome({ auth, laravelVersion, phpVersion }) {
    const handleImageError = () => {
        document
            .getElementById('screenshot-container')
            ?.classList.add('!hidden');
        document.getElementById('docs-card')?.classList.add('!row-span-1');
        document
            .getElementById('docs-card-content')
            ?.classList.add('!flex-row');
        document.getElementById('background')?.classList.add('!hidden');
    };

    return (
       <AuthenticatedLayout
            header={
                <h2 className="text-5xl font-bold text-center leading-tight text-gray-800">
                Home
            </h2>
            }
        >
            <Head title="Home" />


        </AuthenticatedLayout>
    );
}
