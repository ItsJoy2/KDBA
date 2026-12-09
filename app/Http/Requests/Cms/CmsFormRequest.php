<?php

namespace App\Http\Requests\Cms;

use Illuminate\Foundation\Http\FormRequest;

abstract class CmsFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function routeId(string $parameter): mixed
    {
        $value = $this->route($parameter);

        if (is_object($value) && isset($value->id)) {
            return $value->id;
        }

        return $value;
    }

    protected function safeUrlRules(): array
    {
        return [
            'nullable',
            'url:http,https',
            'max:500',
        ];
    }

    protected function imageRules(): array
    {
        return [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ];
    }

    protected function pdfRules(): array
    {
        return [
            'nullable',
            'file',
            'mimes:pdf',
            'max:10240',
        ];
    }
}
