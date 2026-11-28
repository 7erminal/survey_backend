<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Story;
use Illuminate\Foundation\Http\FormRequest;

class SyncStoryGraphRequest extends FormRequest
{
    public function authorize(): bool
    {
        $story = $this->route('story');

        return $story instanceof Story && ($this->user()?->can('update', $story) ?? false);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'pages' => ['required', 'array', 'min:1'],
            'pages.*.key' => ['required', 'string', 'max:64'],
            'pages.*.id' => ['nullable', 'integer'],
            'pages.*.page_number' => ['required', 'integer', 'min:1', 'max:9999'],
            'pages.*.body' => ['required', 'string', 'max:20000'],
            'pages.*.is_start' => ['boolean'],
            'pages.*.choices' => ['present', 'array', 'max:50'],
            'pages.*.choices.*.key' => ['required', 'string', 'max:64'],
            'pages.*.choices.*.id' => ['nullable', 'integer'],
            'pages.*.choices.*.label' => ['required', 'string', 'max:255'],
            'pages.*.choices.*.position' => ['required', 'integer', 'min:1', 'max:50'],
            'pages.*.choices.*.target_key' => ['nullable', 'string', 'max:64'],
        ];
    }
}
