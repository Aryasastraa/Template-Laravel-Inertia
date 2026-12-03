import {
    Boxes,
    Briefcase,
    Building2,
    CalendarCheck,
    ClipboardList,
    FileText,
    Home,
    KeyRound,
    LayoutDashboard,
    Package,
    Settings,
    ShieldCheck,
    ShoppingCart,
    User,
    Users,
    Wallet,
} from 'lucide-react';
import type { LucideIcon } from 'lucide-react';

/**
 * Peta nama ikon dari `Module::icon()` ke komponen Lucide.
 * Hanya ikon yang terdaftar di sini yang masuk bundle; tambahkan sesuai kebutuhan, ikon tak dikenal jatuh ke `Boxes`.
 */
export const ICONS: Record<string, LucideIcon> = {
    Boxes,
    Briefcase,
    Building2,
    CalendarCheck,
    ClipboardList,
    FileText,
    Home,
    KeyRound,
    LayoutDashboard,
    Package,
    Settings,
    ShieldCheck,
    ShoppingCart,
    User,
    Users,
    Wallet,
};

export const iconFor = (name: string): LucideIcon => ICONS[name] ?? Boxes;
