import { Check } from 'lucide-react';
import { Button } from '@/core/components/ui/button';
import { COLOR_OPTIONS, useAppearance } from '@/core/hooks/use-appearance';
import AuthenticatedLayout from '@/core/layouts/authenticated-layout';
import { cn } from '@/lib/utils';
import { ChoiceGroup } from '../components/choice-group';

export default function Index() {
    const { appearance, update, reset } = useAppearance();

    return (
        <AuthenticatedLayout title="Pengaturan Tampilan">
            <div className="max-w-2xl divide-y rounded-xl border bg-card text-card-foreground [&>section]:p-5">
                <section className="space-y-2">
                    <div>
                        <h2 className="text-sm font-semibold">Warna utama</h2>
                        <p className="text-sm text-muted-foreground">Mengubah warna tombol, menu aktif, dan elemen terpilih.</p>
                    </div>
                    <div className="flex flex-wrap gap-3">
                        {COLOR_OPTIONS.map((option) => (
                            <button
                                key={option.value}
                                type="button"
                                title={option.label}
                                aria-label={option.label}
                                aria-pressed={appearance.color === option.value}
                                onClick={() => update({ color: option.value })}
                                className={cn(
                                    'flex size-9 items-center justify-center rounded-full border-2 border-transparent text-white outline-none focus-visible:ring-3 focus-visible:ring-ring/50',
                                    appearance.color === option.value && 'border-foreground/60 ring-2 ring-background ring-inset',
                                )}
                                style={{ backgroundColor: option.swatch }}
                            >
                                {appearance.color === option.value && <Check className="size-4" />}
                            </button>
                        ))}
                    </div>
                </section>

                <ChoiceGroup
                    title="Mode"
                    description="Terang, gelap, atau mengikuti pengaturan perangkat."
                    value={appearance.mode}
                    onChange={(mode) => update({ mode })}
                    options={[
                        { value: 'light', label: 'Terang' },
                        { value: 'dark', label: 'Gelap' },
                        { value: 'system', label: 'Ikuti perangkat' },
                    ]}
                />

                <ChoiceGroup
                    title="Sudut"
                    description="Kebulatan sudut tombol, kartu, dan kolom isian."
                    value={appearance.radius}
                    onChange={(radius) => update({ radius })}
                    options={[
                        { value: 'sharp', label: 'Tajam' },
                        { value: 'default', label: 'Sedang' },
                        { value: 'round', label: 'Bulat' },
                    ]}
                />

                <ChoiceGroup
                    title="Ukuran teks"
                    description="Memperbesar atau memperkecil seluruh tampilan."
                    value={appearance.textSize}
                    onChange={(textSize) => update({ textSize })}
                    options={[
                        { value: 'small', label: 'Kecil' },
                        { value: 'default', label: 'Normal' },
                        { value: 'large', label: 'Besar' },
                    ]}
                />

                <ChoiceGroup
                    title="Sidebar saat dibuka"
                    description="Keadaan awal sidebar setiap kali Anda membuka aplikasi. Anda tetap bisa membuka/menutupnya kapan saja."
                    value={appearance.sidebar}
                    onChange={(sidebar) => update({ sidebar })}
                    options={[
                        { value: 'open', label: 'Terbuka' },
                        { value: 'closed', label: 'Tertutup' },
                        { value: 'remember', label: 'Ingat terakhir' },
                    ]}
                />

                <div className="space-y-2 p-5">
                    <Button type="button" variant="outline" onClick={reset}>
                        Kembalikan ke bawaan
                    </Button>
                    <p className="text-xs text-muted-foreground">Pengaturan disimpan di browser ini dan berlaku untuk semua halaman.</p>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
