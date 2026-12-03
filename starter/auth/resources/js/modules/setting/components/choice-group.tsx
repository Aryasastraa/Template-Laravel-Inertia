import { Button } from '@/core/components/ui/button';

type Option<T extends string> = { value: T; label: string };

type Props<T extends string> = {
    title: string;
    description?: string;
    options: Option<T>[];
    value: T;
    onChange: (value: T) => void;
};

/** Satu bagian setting: judul + deretan pilihan (tombol bergaya segmen). */
export function ChoiceGroup<T extends string>({ title, description, options, value, onChange }: Props<T>) {
    return (
        <section className="space-y-2">
            <div>
                <h2 className="text-sm font-semibold">{title}</h2>
                {description && <p className="text-sm text-muted-foreground">{description}</p>}
            </div>
            <div className="flex flex-wrap gap-2">
                {options.map((option) => (
                    <Button
                        key={option.value}
                        type="button"
                        size="sm"
                        variant={option.value === value ? 'default' : 'outline'}
                        aria-pressed={option.value === value}
                        onClick={() => onChange(option.value)}
                    >
                        {option.label}
                    </Button>
                ))}
            </div>
        </section>
    );
}
