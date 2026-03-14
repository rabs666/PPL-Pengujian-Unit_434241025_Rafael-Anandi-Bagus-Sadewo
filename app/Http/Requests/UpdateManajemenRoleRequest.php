<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateManajemenRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'roles'       => ['nullable', 'array'],
            'roles.*'     => [
                'integer',
                Rule::exists('role', 'idrole')->whereNull('deleted_at'),
            ],
            'active_role' => [
                'nullable',
                'integer',
                Rule::exists('role', 'idrole')->whereNull('deleted_at'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'roles.*.exists'     => 'Salah satu role yang dipilih tidak valid atau sudah dihapus.',
            'active_role.exists' => 'Role aktif yang dipilih tidak valid atau sudah dihapus.',
        ];
    }
}
