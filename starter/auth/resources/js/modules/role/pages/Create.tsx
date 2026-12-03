import AuthenticatedLayout from '@/core/layouts/authenticated-layout';
import { RoleForm } from '../components/role-form';
import type { PermissionGroup } from '../components/role-form';

export default function Create({ groups }: { groups: PermissionGroup[] }) {
    return (
        <AuthenticatedLayout title="Tambah Role">
            <RoleForm groups={groups} />
        </AuthenticatedLayout>
    );
}
