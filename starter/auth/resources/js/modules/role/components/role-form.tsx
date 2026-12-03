import { Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { Field } from '@/core/components/form/field';
import { Button } from '@/core/components/ui/button';
import { Checkbox } from '@/core/components/ui/checkbox';
import { Input } from '@/core/components/ui/input';
import { Label } from '@/core/components/ui/label';

export type PermissionGroup = {
    module: string;
    permissions: { name: string; label: string }[];
};

type Props = {
    role?: { id: number; name: string; permissions: string[] };
    groups: PermissionGroup[];
};

/** Form bersama untuk Create dan Edit role. */
export function RoleForm({ role, groups }: Props) {
    const form = useForm({ name: role?.name ?? '', permissions: role?.permissions ?? [] });

    const toggle = (permission: string, checked: boolean) =>
        form.setData('permissions', checked ? [...form.data.permissions, permission] : form.data.permissions.filter((p) => p !== permission));

    const submit = (event: FormEvent) => {
        event.preventDefault();
        role ? form.put(`/role/${role.id}`) : form.post('/role');
    };

    return (
        <form onSubmit={submit} className="max-w-3xl space-y-6">
            <Field label="Nama role" htmlFor="name" error={form.errors.name}>
                <Input id="name" value={form.data.name} onChange={(e) => form.setData('name', e.target.value)} />
            </Field>

            <div className="space-y-4">
                <h2 className="text-sm font-medium">Hak akses</h2>
                {groups.map((group) => (
                    <fieldset key={group.module} className="rounded-lg border p-4">
                        <legend className="px-1 text-sm font-semibold">{group.module}</legend>
                        <div className="grid gap-3 sm:grid-cols-2">
                            {group.permissions.map((permission) => (
                                <div key={permission.name} className="flex items-center gap-2">
                                    <Checkbox
                                        id={permission.name}
                                        checked={form.data.permissions.includes(permission.name)}
                                        onCheckedChange={(checked) => toggle(permission.name, checked === true)}
                                    />
                                    <Label htmlFor={permission.name}>{permission.label}</Label>
                                </div>
                            ))}
                        </div>
                    </fieldset>
                ))}
                {form.errors.permissions && <p className="text-sm text-destructive">{form.errors.permissions}</p>}
            </div>

            <div className="flex gap-2">
                <Button type="submit" disabled={form.processing}>
                    Simpan
                </Button>
                <Button variant="outline" render={<Link href="/role" />}>
                    Batal
                </Button>
            </div>
        </form>
    );
}
