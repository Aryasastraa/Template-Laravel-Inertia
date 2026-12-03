import { Link, usePage } from '@inertiajs/react';
import { LayoutDashboard } from 'lucide-react';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarRail,
} from '@/core/components/ui/sidebar';
import { SidebarMain } from './sidebar-main';
import { SidebarUser } from './sidebar-user';

/** Sidebar shadcn (collapsible ke ikon). Menu berasal dari shared prop `navigation` yang diisi ModuleRegistry. */
export function AppSidebar() {
    const { name, auth, navigation } = usePage().props;
    const groups = Object.entries(Object.groupBy(navigation ?? [], (item) => item.group));

    return (
        <Sidebar collapsible="icon">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" render={<Link href="/dashboard" />} tooltip={name}>
                            <div className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                                <LayoutDashboard className="size-4" />
                            </div>
                            <span className="truncate font-semibold">{name}</span>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                {groups.map(([group, items]) => (
                    <SidebarMain key={group} label={group} items={items ?? []} />
                ))}
            </SidebarContent>

            <SidebarFooter>{auth?.user && <SidebarUser user={auth.user} />}</SidebarFooter>
            <SidebarRail />
        </Sidebar>
    );
}
