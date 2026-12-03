import { router } from '@inertiajs/react';
import { LogOut } from 'lucide-react';
import { SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/core/components/ui/sidebar';
import type { User } from '@/types';

/** Profil singkat di dasar sidebar + tombol keluar (POST /logout). */
export const SidebarUser = ({ user }: { user: User }) => (
    <SidebarMenu>
        <SidebarMenuItem>
            <div className="flex items-center gap-2 px-2 py-1.5 group-data-[collapsible=icon]:hidden">
                <div className="flex size-8 shrink-0 items-center justify-center rounded-full bg-muted text-sm font-medium">
                    {user.name.charAt(0).toUpperCase()}
                </div>
                <div className="grid min-w-0 flex-1 leading-tight">
                    <span className="truncate text-sm font-medium">{user.name}</span>
                    <span className="truncate text-xs text-muted-foreground">{user.email}</span>
                </div>
            </div>
        </SidebarMenuItem>
        <SidebarMenuItem>
            <SidebarMenuButton tooltip="Keluar" onClick={() => router.post('/logout')}>
                <LogOut />
                <span>Keluar</span>
            </SidebarMenuButton>
        </SidebarMenuItem>
    </SidebarMenu>
);
