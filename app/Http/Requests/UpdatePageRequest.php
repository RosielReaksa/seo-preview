<?php

namespace App\Http\Requests;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->isMethod('PATCH') && ! $this->has('slug')) {
            return;
        }

        $rawSlug = trim((string) $this->input('slug', ''));
        $fallbackTitle = (string) $this->input('title', $this->route('page')?->title ?? '');

        $this->merge([
            'slug' => $rawSlug !== '' ? $rawSlug : Str::slug($fallbackTitle),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $requiredOrSometimes = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'title' => [$requiredOrSometimes, 'required', 'string', 'max:255'],
            'slug' => [$requiredOrSometimes, 'required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/', Rule::notIn(Page::RESERVED_SLUGS), Rule::unique('pages', 'slug')->ignore($this->route('page'))],
            'content' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.required' => 'Please enter a URL slug using Latin letters or numbers (the title alone could not generate one).',
            'slug.not_in' => 'This URL slug is reserved by the system. Please choose a different slug.',
        ];
    }
}
