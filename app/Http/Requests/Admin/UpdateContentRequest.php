<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('content')) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $content = $this->route('content');

        $this->merge([
            'slug' => Str::slug($this->string('slug')->toString()) ?: $content->slug,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $content = $this->route('content');

        return [
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('contents', 'slug')->ignore($content->id)],
        ];
    }
}
