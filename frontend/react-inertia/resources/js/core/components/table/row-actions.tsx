import { router } from '@inertiajs/react';
import { Pencil, Trash2 } from 'lucide-react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import { ConfirmDialog } from '@/core/components/confirm-dialog';
import { useT } from '@/core/hooks/use-t';
import { TableActionButton } from './table-action-button';

type Props = {
    editHref?: string;
    deleteHref?: string;
    /** Label nama entitas, misal "Judul Berita". */
    label: string;
    /** Keterangan konfirmasi penghapusan. */
    deleteDescription?: ReactNode;
    canEdit?: boolean;
    canDelete?: boolean;
};

export const RowActions = ({
    editHref,
    deleteHref,
    label,
    deleteDescription,
    canEdit = true,
    canDelete = true,
}: Props) => {
    const t = useT();
    const [confirming, setConfirming] = useState(false);

    const showEdit = canEdit && editHref;
    const showDelete = canDelete && deleteHref;

    if (!showEdit && !showDelete) {
        return null;
    }

    return (
        <div className="flex items-center justify-end gap-1.5">
            {showEdit && (
                <TableActionButton
                    color="indigo"
                    tooltip={t('common.action.edit', { name: label })}
                    icon={<Pencil className="h-3.5 w-3.5" />}
                    href={editHref}
                />
            )}

            {showDelete && (
                <>
                    <TableActionButton
                        color="red"
                        tooltip={t('common.action.delete', { name: label })}
                        icon={<Trash2 className="h-3.5 w-3.5" />}
                        onClick={() => setConfirming(true)}
                    />

                    <ConfirmDialog
                        open={confirming}
                        onOpenChange={setConfirming}
                        onConfirm={() => {
                            setConfirming(false);
                            if (deleteHref) {
                                router.delete(deleteHref, {
                                    preserveScroll: true,
                                });
                            }
                        }}
                        title={t('common.dialog.confirm_delete')}
                        itemName={label}
                        description={deleteDescription}
                        confirmLabel={t('common.dialog.yes_delete')}
                        destructive
                    />
                </>
            )}
        </div>
    );
};
