<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsMenuRequest extends CmsFormRequest
{
    public function rules(): array
    {
        $menuId = $this->routeId('menu');

        return [
            'label' => [
                'required',
                'string',
                'max:100',
            ],

            'route_name' => [
                'nullable',
                'string',
                'max:150',
                Rule::unique('cms_menus', 'route_name')->ignore($menuId),
            ],

            'url' => [
                'nullable',
                'string',
                'max:500',
                'required_without:route_name',
            ],

            'parent_menu_id' => [
                'nullable',
                'integer',
                Rule::exists('cms_menus', 'id')
                    ->whereNull('parent_menu_id'),
                Rule::notIn($menuId ? [$menuId] : []),
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'is_visible' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'open_in_new_tab' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'label' => 'menu label',
            'route_name' => 'route name',
            'parent_menu_id' => 'parent menu',
            'sort_order' => 'sort order',
        ];
    }
}
