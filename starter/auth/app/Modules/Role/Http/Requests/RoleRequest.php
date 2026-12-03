<?php

declare(strict_types=1);

namespace App\Modules\Role\Http\Requests;

use App\Core\Module\ModuleRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

final class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi di Controller via Policy
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $role = $this->route('role');

        return [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique(Role::class, 'name')->ignore($role instanceof Role ? $role->id : null),
            ],
            'permissions' => ['array'],
            'permissions.*' => ['string', Rule::in(app(ModuleRegistry::class)->permissions())],
        ];
    }
}
