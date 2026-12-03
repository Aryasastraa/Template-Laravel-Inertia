import { Head, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { AppSidebar } from '@/core/components/sidebar/app-sidebar';
import { Alert } from '@/core/components/ui/alert';
import { Separator } from '@/core/components/ui/separator';
import { SidebarInset, SidebarProvider, SidebarTrigger } from '@/core/components/ui/sidebar';

type Props = {
    title: string;
    children: ReactNode;
};

const FLASH_KEYS = ['success', 'error', 'warning', 'info'] as const;

/** Layout halaman setelah login: sidebar shadcn, header dengan judul, flash message, lalu konten. */
export default function AuthenticatedLayout({ title, children }: Props) {
    const { flash } = usePage().props;

    return (
        <SidebarProvider>
            <Head title={title} />
            <AppSidebar />

            <SidebarInset>
                <header className="sticky top-0 z-10 flex h-14 shrink-0 items-center gap-2 border-b bg-background/80 px-4 backdrop-blur">
                    <SidebarTrigger />
                    <Separator orientation="vertical" className="h-5" />
                    <h1 className="text-base font-semibold">{title}</h1>
                </header>

                <main className="mx-auto w-full min-w-0 max-w-6xl flex-1 space-y-6 p-4 md:p-6">
                    {FLASH_KEYS.map((key) =>
                        flash?.[key] ? (
                            <Alert key={key} variant={key === 'error' ? 'destructive' : 'default'}>
                                {flash[key]}
                            </Alert>
                        ) : null,
                    )}
                    {children}
                </main>
            </SidebarInset>
        </SidebarProvider>
    );
}
