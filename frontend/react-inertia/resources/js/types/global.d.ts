import type { Auth } from '@/types/auth';

export type NavigationItem = {
    key: string;
    title: string;
    url: string;
    icon: string;
    group: string;
};

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            navigation: NavigationItem[];
            flash?: {
                success?: string | null;
                error?: string | null;
                warning?: string | null;
                info?: string | null;
            };
            [key: string]: unknown;
        };
    }
}
