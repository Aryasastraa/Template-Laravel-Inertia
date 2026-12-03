import AuthenticatedLayout from '@/core/layouts/authenticated-layout';
import { UserForm } from '../components/user-form';

type Props = {
    user: { id: number; name: string; email: string; roles: string[] };
    roles: string[];
};

export default function Edit({ user, roles }: Props) {
    return (
        <AuthenticatedLayout title={`Ubah Pengguna: ${user.name}`}>
            <UserForm user={user} roles={roles} />
        </AuthenticatedLayout>
    );
}
