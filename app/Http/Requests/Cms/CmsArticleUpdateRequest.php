<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsArticleUpdateRequest extends CmsFormRequest
{
    public function rules(): array
    {
        $articleId = $this->routeId('article');

        return [
            'title' => [
                'required',
                'string',
                'max:250',
            ],

            'slug' => [
                'required',
                'string',
                'max:280',
                'alpha_dash',
                Rule::unique('cms_articles', 'slug')
                    ->ignore($articleId),
            ],

            'excerpt' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'content' => [
                'required',
                'string',
                'max:1000000',
            ],

            'featured_image' => $this->imageRules(),

            'submit_for_review' => [
                'sometimes',
                'boolean',
            ],

            'allow_comments' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
