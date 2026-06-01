<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserPermission;
use Illuminate\Foundation\Http\FormRequest;

class ImportUsersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(UserPermission::ManageUsers->value) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'csv_file' => ['required', 'file', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'csv_file.required' => 'File CSV wajib diunggah.',
            'csv_file.file' => 'Upload harus berupa file yang valid.',
            'csv_file.max' => 'Ukuran file CSV maksimal 2MB.',
        ];
    }
}
