import { Link } from '@inertiajs/react';
import type { ColumnDef } from '@tanstack/react-table';
import { DataTable } from '@/core/components/table/data-table';
import type { Paginated } from '@/core/components/table/data-table-pagination';
import { RowActions } from '@/core/components/table/row-actions';
import { Button } from '@/core/components/ui/button';
import AuthenticatedLayout from '@/core/layouts/authenticated-layout';

type Item = { id: number; name: string; users_count: number; permissions_count: number };

type Props = {
    items: Paginated<Item>;
    filters: Record<string, string>;
    can: { create: boolean };
};

// Role bawaan sistem tidak boleh diubah/dihapus dari UI (diperkuat juga oleh RolePolicy di backend).
const BUILT_IN = ['super-admin'];

const columns: ColumnDef<Item, unknown>[] = [
    { accessorKey: 'name', header: 'Nama' },
    { accessorKey: 'users_count', header: 'Pengguna' },
    { accessorKey: 'permissions_count', header: 'Hak akses' },
    {
        id: 'actions',
        header: '',
        enableSorting: false,
        cell: ({ row }) => (
            <RowActions
                label={row.original.name}
                editHref={`/role/${row.original.id}/edit`}
                deleteHref={`/role/${row.original.id}`}
                canEdit={!BUILT_IN.includes(row.original.name)}
                canDelete={!BUILT_IN.includes(row.original.name)}
            />
        ),
    },
];

export default function Index({ items, filters, can }: Props) {
    return (
        <AuthenticatedLayout title="Role">
            <div className="space-y-4">
                {can.create && (
                    <Button render={<Link href="/role/create" />}>Tambah Role</Button>
                )}
                <DataTable columns={columns} data={items} filters={filters} />
            </div>
        </AuthenticatedLayout>
    );
}
