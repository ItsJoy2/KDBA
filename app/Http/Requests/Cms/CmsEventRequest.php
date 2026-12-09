<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsEventRequest extends CmsFormRequest
{
    public function rules(): array
    {
        $eventId = $this->routeId('event');

        return [
            'category_id' => [
                'nullable',
                'integer',
                'exists:cms_event_categories,id',
            ],

            'title' => ['required', 'string', 'max:250'],

            'slug' => [
                'required',
                'string',
                'max:280',
                'alpha_dash',
                Rule::unique('cms_events', 'slug')
                    ->ignore($eventId),
            ],

            'description' => [
                'nullable',
                'string',
                'max:100000',
            ],

            'featured_image' => $this->imageRules(),

            'venue' => ['nullable', 'string', 'max:250'],

            'starts_at' => ['required', 'date'],

            'ends_at' => [
                'nullable',
                'date',
                'after:starts_at',
            ],

            'registration_enabled' => ['sometimes', 'boolean'],
            'registration_fee' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'registration_limit' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'registration_deadline' => [
                'nullable',
                'date',
                'before_or_equal:starts_at',
            ],

            'is_featured' => ['sometimes', 'boolean'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (
                $this->boolean('registration_enabled')
                && $this->filled('registration_deadline')
                && $this->filled('starts_at')
                && $this->input('registration_deadline')
                    > $this->input('starts_at')
            ) {
                $validator->errors()->add(
                    'registration_deadline',
                    'Registration must close before the event starts.'
                );
            }
        });
    }
}
