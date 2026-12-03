import { useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { Field } from '@/core/components/form/field';
import { Button } from '@/core/components/ui/button';
import { Checkbox } from '@/core/components/ui/checkbox';
import { Input } from '@/core/components/ui/input';
import { Label } from '@/core/components/ui/label';
import AuthLayout from '@/core/layouts/auth-layout';

export default function Login() {
    const form = useForm({ email: '', password: '', remember: false });

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.post('/login', { onFinish: () => form.reset('password') });
    };

    return (
        <AuthLayout title="Masuk">
            <form onSubmit={submit} className="space-y-4">
                <Field label="Email" htmlFor="email" error={form.errors.email}>
                    <Input id="email" type="email" autoComplete="username" autoFocus value={form.data.email} onChange={(e) => form.setData('email', e.target.value)} />
                </Field>

                <Field label="Kata sandi" htmlFor="password" error={form.errors.password}>
                    <Input id="password" type="password" autoComplete="current-password" value={form.data.password} onChange={(e) => form.setData('password', e.target.value)} />
                </Field>

                <div className="flex items-center gap-2">
                    <Checkbox id="remember" checked={form.data.remember} onCheckedChange={(checked) => form.setData('remember', checked === true)} />
                    <Label htmlFor="remember">Ingat saya</Label>
                </div>

                <Button type="submit" className="w-full" disabled={form.processing}>
                    Masuk
                </Button>
            </form>
        </AuthLayout>
    );
}
