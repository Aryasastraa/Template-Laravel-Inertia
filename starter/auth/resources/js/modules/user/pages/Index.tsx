import { Link } from '@inertiajs/react';
import type { ColumnDef } from '@tanstack/react-table';
import { DataTable } from '@/core/components/table/data-table';
import type { Paginated } from '@/core/components/table/data-table-pagination';
import { RowActions } from '@/core/components/table/row-actions';
import { Button } from '@/core/components/ui/button';
import AuthenticatedLayout from '@/core/layouts/authenticated-layout';

type Item = { id: number; name: string; email: string; roles: string[] };

type Props = {
    items: Paginated<Item>;
    filters: Record<string, string>;
    can: { create: boolean; update: boolean };
};

export default function Index({ items, filters, can }: Props) {
    const columns: ColumnDef<Item, unknown>[] = [
        { accessorKey: 'name', header: 'Nama' },
        { accessorKey: 'email', header: 'Email' },
        { id: 'roles', header: 'Role', enableSorting: false, cell: ({ row }) => row.original.roles.join(', ') || '-' },
        {
            id: 'actions',
            header: '',
            enableSorting: false,
            cell: ({ row }) => <RowActions label={row.original.name} editHref={`/user/${row.original.id}/edit`} canEdit={can.update} canDelete={false} />,
        },
    ];

    return (
        <AuthenticatedLayout title="Pengguna">
            <div className="space-y-4">
                {can.create && <Button render={<Link href="/user/create" />}>Tambah Pengguna</Button>}
                <DataTable columns={columns} data={items} filters={filters} />
            </div>
        </AuthenticatedLayout>
    );
}
