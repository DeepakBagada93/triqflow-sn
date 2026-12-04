<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $guestRules = $this->user() ? [] : [
            'submitter_name' => ['required', 'string', 'max:120'],
            'submitter_email' => ['required', 'email', 'max:255'],
        ];

        return array_merge($guestRules, [
            'title' => ['required', 'string', 'min:4', 'max:140'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'listing_type' => ['required', Rule::in(['free_directory', 'freemium', 'paid_product'])],
            'price' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'currency' => ['required', Rule::in(['INR', 'USD'])],
            'tagline' => ['required', 'string', 'min:10', 'max:200'],
            'description' => ['required', 'string', 'min:40', 'max:8000'],
            'setup_guide' => ['required', 'string', 'min:20', 'max:8000'],
            'tech_stack' => ['nullable', 'string', 'max:255'],
            'compatibility_version' => ['nullable', 'string', 'max:120'],
            'cost_per_run' => ['nullable', 'string', 'max:120'],
            'external_url' => ['nullable', 'url', 'max:500'],
            'demo_video_url' => ['nullable', 'url', 'max:500'],
        ]);
    }
}
