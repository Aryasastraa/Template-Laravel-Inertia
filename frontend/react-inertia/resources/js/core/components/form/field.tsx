import type { ReactNode } from 'react';
import { Label } from '@/core/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/core/components/ui/select';

export interface FieldOption {
    value: string;
    label: string;
}

export function Field({
    label,
    htmlFor,
    error,
    children,
}: {
    label: string;
    htmlFor?: string;
    error?: string;
    children: ReactNode;
}) {
    return (
        <div className="space-y-1.5">
            <Label htmlFor={htmlFor}>{label}</Label>
            {children}
            {error && <p className="text-xs font-medium text-destructive">{error}</p>}
        </div>
    );
}

export function SelectField({
    label,
    value,
    onChange,
    options,
    placeholder,
    error,
}: {
    label: string;
    value: string;
    onChange: (value: string) => void;
    options: FieldOption[];
    placeholder: string;
    error?: string;
}) {
    return (
        <Field label={label} error={error}>
            <Select value={value} onValueChange={(v) => onChange(String(v ?? ''))} items={options}>
                <SelectTrigger className="h-9 w-full" aria-invalid={!!error}>
                    <SelectValue placeholder={placeholder}>
                        {(val: string | null) =>
                            options.find((o) => o.value === val)?.label ?? placeholder
                        }
                    </SelectValue>
                </SelectTrigger>
                <SelectContent className="rounded-lg p-1 shadow-lg">
                    {options.map((o) => (
                        <SelectItem key={o.value} value={o.value} className="rounded-md text-sm">
                            {o.label}
                        </SelectItem>
                    ))}
                </SelectContent>
            </Select>
        </Field>
    );
}
