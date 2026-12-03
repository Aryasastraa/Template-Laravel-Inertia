import { useCallback, useEffect, useState } from 'react';

export type ColorTheme = 'default' | 'blue' | 'green' | 'violet' | 'rose' | 'orange';
export type Mode = 'light' | 'dark' | 'system';
export type Radius = 'sharp' | 'default' | 'round';
export type TextSize = 'small' | 'default' | 'large';

export type SidebarStart = 'open' | 'closed' | 'remember';

export type Appearance = { color: ColorTheme; mode: Mode; radius: Radius; textSize: TextSize; sidebar: SidebarStart };

export const DEFAULT_APPEARANCE: Appearance = { color: 'default', mode: 'light', radius: 'default', textSize: 'default', sidebar: 'remember' };

const STORAGE_KEY = 'appearance';
// Kunci yang sama dengan SidebarProvider (components/ui/sidebar.tsx), yang menyimpan status buka/tutup sidebar.
const SIDEBAR_KEY = 'sidebar_state';

/** Pilihan warna: `swatch` hanya untuk pratinjau bulatan di halaman setting. Nilai aslinya ada di resources/css/app.css. */
export const COLOR_OPTIONS: { value: ColorTheme; label: string; swatch: string }[] = [
    { value: 'default', label: 'Hitam', swatch: '#171717' },
    { value: 'blue', label: 'Biru', swatch: '#2563eb' },
    { value: 'green', label: 'Hijau', swatch: '#16a34a' },
    { value: 'violet', label: 'Ungu', swatch: '#7c3aed' },
    { value: 'rose', label: 'Merah muda', swatch: '#e11d48' },
    { value: 'orange', label: 'Oranye', swatch: '#ea580c' },
];

const read = (): Appearance => {
    try {
        return { ...DEFAULT_APPEARANCE, ...JSON.parse(localStorage.getItem(STORAGE_KEY) ?? '{}') };
    } catch {
        return DEFAULT_APPEARANCE;
    }
};

/** Menulis atribut di <html>; CSS di resources/css/app.css yang mengubah tampilannya. */
export function applyAppearance(value: Appearance): void {
    const root = document.documentElement;
    const set = (name: 'theme' | 'radius' | 'textSize', val: string) =>
        val === 'default' ? delete root.dataset[name] : (root.dataset[name] = val);

    set('theme', value.color);
    set('radius', value.radius);
    set('textSize', value.textSize);
    root.classList.toggle('dark', value.mode === 'dark' || (value.mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches));
}

/** Setting tampilan per browser (localStorage); perubahan langsung diterapkan. */
export function useAppearance() {
    const [appearance, setAppearance] = useState<Appearance>(read);

    const update = useCallback((patch: Partial<Appearance>) => {
        setAppearance((current) => {
            const next = { ...current, ...patch };
            localStorage.setItem(STORAGE_KEY, JSON.stringify(next));
            applyAppearance(next);
            // Pilihan "terbuka"/"tertutup" langsung berlaku (sidebar memuat status ini saat pindah halaman).
            if (patch.sidebar && patch.sidebar !== 'remember') {
                localStorage.setItem(SIDEBAR_KEY, String(patch.sidebar === 'open'));
            }

            return next;
        });
    }, []);

    const reset = useCallback(() => update(DEFAULT_APPEARANCE), [update]);

    // Mode "sistem" mengikuti perubahan tema OS selama halaman terbuka.
    useEffect(() => {
        if (appearance.mode !== 'system') {
            return;
        }

        const query = window.matchMedia('(prefers-color-scheme: dark)');
        const onChange = () => applyAppearance(appearance);
        query.addEventListener('change', onChange);

        return () => query.removeEventListener('change', onChange);
    }, [appearance]);

    return { appearance, update, reset };
}
