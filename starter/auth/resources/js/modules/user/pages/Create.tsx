import AuthenticatedLayout from '@/core/layouts/authenticated-layout';
import { UserForm } from '../components/user-form';

export default function Create({ roles }: { roles: string[] }) {
    return (
        <AuthenticatedLayout title="Tambah Pengguna">
            <UserForm roles={roles} />
        </AuthenticatedLayout>
    );
}
