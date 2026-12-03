import { Head, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';

type Props = {
    title: string;
    children: ReactNode;
};

/** Layout halaman tamu (login, reset password, dsb.). */
export default function AuthLayout({ title, children }: Props) {
    const { name } = usePage().props;

    return (
        <div className="flex min-h-screen items-center justify-center bg-muted/30 p-4">
            <Head title={title} />
            <div className="w-full max-w-sm space-y-6 rounded-xl border bg-card p-6 shadow-sm">
                <div className="text-center">
                    <p className="text-sm text-muted-foreground">{name}</p>
                    <h1 className="text-xl font-semibold">{title}</h1>
                </div>
                {children}
            </div>
        </div>
    );
}
