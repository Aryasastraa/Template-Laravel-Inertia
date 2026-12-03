import { Link, usePage } from '@inertiajs/react';
import {
    SidebarGroup,
    SidebarGroupContent,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/core/components/ui/sidebar';
import { iconFor } from '@/lib/icons';
import type { NavigationItem } from '@/types/global';

type Props = {
    label: string;
    items: NavigationItem[];
};

/** Menu aktif jika URL sekarang sama dengan, atau berada di bawah, URL menu. */
const isActive = (url: string, current: string): boolean => {
    const strip = (value: string) => value.split('?')[0].replace(/^\/|\/$/g, '');
    const item = strip(url);
    const here = strip(current);

    return here === item || (item !== '' && here.startsWith(`${item}/`));
};

export const SidebarMain = ({ label, items }: Props) => {
    const { url } = usePage();

    return (
        <SidebarGroup>
            <SidebarGroupLabel>{label}</SidebarGroupLabel>
            <SidebarGroupContent>
                <SidebarMenu>
                    {items.map((item) => {
                        const Icon = iconFor(item.icon);

                        return (
                            <SidebarMenuItem key={item.key}>
                                <SidebarMenuButton render={<Link href={item.url} />} isActive={isActive(item.url, url)} tooltip={item.title}>
                                    <Icon />
                                    <span>{item.title}</span>
                                </SidebarMenuButton>
                            </SidebarMenuItem>
                        );
                    })}
                </SidebarMenu>
            </SidebarGroupContent>
        </SidebarGroup>
    );
};
