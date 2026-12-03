<?php

declare(strict_types=1);

namespace App\Modules\Role\Enums;

/** Role bawaan sistem: tidak boleh dihapus/diubah dari UI. */
enum BuiltInRole: string
{
    case SuperAdmin = 'super-admin';
}
