import { usePage } from '@inertiajs/react';
import AuthenticatedLayout from '@/core/layouts/authenticated-layout';

export default function Index() {
    const { auth } = usePage().props;

    return (
        <AuthenticatedLayout title="Dashboard">
            <div className="rounded-xl border bg-card p-6">
                <h2 className="text-lg font-semibold">Selamat datang, {auth.user.name}</h2>
                <p className="mt-1 text-sm text-muted-foreground">
                    Menu di sebelah kiri dibuat otomatis dari modul di <code>app/Modules</code> sesuai hak akses Anda.
                </p>
            </div>
        </AuthenticatedLayout>
    );
}
