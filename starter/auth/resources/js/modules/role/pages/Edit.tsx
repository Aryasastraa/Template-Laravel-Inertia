import AuthenticatedLayout from '@/core/layouts/authenticated-layout';
import { RoleForm } from '../components/role-form';
import type { PermissionGroup } from '../components/role-form';

type Props = {
    role: { id: number; name: string; permissions: string[] };
    groups: PermissionGroup[];
};

export default function Edit({ role, groups }: Props) {
    return (
        <AuthenticatedLayout title={`Ubah Role: ${role.name}`}>
            <RoleForm role={role} groups={groups} />
        </AuthenticatedLayout>
    );
}
