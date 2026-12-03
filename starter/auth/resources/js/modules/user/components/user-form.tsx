import { Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { Field } from '@/core/components/form/field';
import { Button } from '@/core/components/ui/button';
import { Checkbox } from '@/core/components/ui/checkbox';
import { Input } from '@/core/components/ui/input';
import { Label } from '@/core/components/ui/label';

type Props = {
    user?: { id: number; name: string; email: string; roles: string[] };
    roles: string[];
};

/** Form bersama untuk Create dan Edit pengguna. Kata sandi kosong saat edit = tidak diubah. */
export function UserForm({ user, roles }: Props) {
    const form = useForm({ name: user?.name ?? '', email: user?.email ?? '', password: '', roles: user?.roles ?? [] });

    const toggle = (role: string, checked: boolean) =>
        form.setData('roles', checked ? [...form.data.roles, role] : form.data.roles.filter((r) => r !== role));

    const submit = (event: FormEvent) => {
        event.preventDefault();
        user ? form.put(`/user/${user.id}`) : form.post('/user');
    };

    return (
        <form onSubmit={submit} className="max-w-xl space-y-4">
            <Field label="Nama" htmlFor="name" error={form.errors.name}>
                <Input id="name" value={form.data.name} onChange={(e) => form.setData('name', e.target.value)} />
            </Field>
            <Field label="Email" htmlFor="email" error={form.errors.email}>
                <Input id="email" type="email" value={form.data.email} onChange={(e) => form.setData('email', e.target.value)} />
            </Field>
            <Field label={user ? 'Kata sandi baru (opsional)' : 'Kata sandi'} htmlFor="password" error={form.errors.password}>
                <Input id="password" type="password" autoComplete="new-password" value={form.data.password} onChange={(e) => form.setData('password', e.target.value)} />
            </Field>

            <fieldset className="space-y-2 rounded-lg border p-4">
                <legend className="px-1 text-sm font-semibold">Role</legend>
                {roles.map((role) => (
                    <div key={role} className="flex items-center gap-2">
                        <Checkbox id={`role-${role}`} checked={form.data.roles.includes(role)} onCheckedChange={(checked) => toggle(role, checked === true)} />
                        <Label htmlFor={`role-${role}`}>{role}</Label>
                    </div>
                ))}
            </fieldset>

            <div className="flex gap-2">
                <Button type="submit" disabled={form.processing}>
                    Simpan
                </Button>
                <Button variant="outline" render={<Link href="/user" />}>
                    Batal
                </Button>
            </div>
        </form>
    );
}
