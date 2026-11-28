<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Story;
use Illuminate\Foundation\Http\FormRequest;

class AdvanceStoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $story = $this->route('story');

        return $story instanceof Story && ($this->user()?->can('view', $story) ?? false);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'choice_id' => ['required', 'integer', 'exists:story_choices,id'],
        ];
    }
}
