import { usePage } from '@inertiajs/react';
import { useMemo } from 'react';

export type Translate = (key: string, params?: Record<string, string | number>) => string;

/** Teks bawaan komponen core (Bahasa Indonesia). Timpa per project lewat shared prop `i18n`. */
const DEFAULT_TEXT: Record<string, string> = {
    'common.table.show': 'Tampilkan',
    'common.table.search': 'Cari...',
    'common.table.clear_search': 'Hapus pencarian',
    'common.table.empty_title': 'Data tidak ditemukan',
    'common.table.empty_hint': 'Coba ubah kata kunci atau filter Anda.',
    'common.table.showing': 'Menampilkan :from – :to dari :total data',
    'common.table.previous': 'Sebelumnya',
    'common.table.next': 'Berikutnya',
    'common.table.sort_by': 'Urutkan menurut :column',
    'common.dialog.cancel': 'Batal',
    'common.dialog.confirm_delete': 'Konfirmasi Penghapusan',
    'common.dialog.are_you_sure': 'Apakah Anda yakin?',
    'common.dialog.yes_delete': 'Ya, Hapus',
    'common.dialog.yes_continue': 'Ya, Lanjutkan',
    'common.dialog.irreversible': 'Tindakan ini tidak dapat dibatalkan.',
    'common.dialog.check_data': 'Pastikan data sudah benar sebelum melanjutkan.',
    'common.dialog.selected_item': 'Item terpilih:',
    'common.dialog.processing': 'Memproses…',
    'common.dialog.permanent_warning': 'Data yang dihapus akan dihilangkan dari sistem.',
    'common.action.edit': 'Ubah :name',
    'common.action.delete': 'Hapus :name',
    'common.layout.breadcrumb': 'Navigasi',
};

/**
 * Terjemahan teks: shared prop `i18n` (jika ada) menimpa teks bawaan.
 * Penanda `:nama` diisi dari params. Kunci tak dikenal menampilkan segmen terakhirnya agar tetap terbaca.
 */
export function useT(): Translate {
    const { i18n } = usePage<{ i18n?: Record<string, string> }>().props;

    return useMemo<Translate>(
        () => (key, params) => {
            const text = i18n?.[key] ?? DEFAULT_TEXT[key] ?? key.split('.').pop() ?? key;

            return params ? text.replace(/:([A-Za-z_]+)/g, (match, name: string) => (name in params ? String(params[name]) : match)) : text;
        },
        [i18n],
    );
}
