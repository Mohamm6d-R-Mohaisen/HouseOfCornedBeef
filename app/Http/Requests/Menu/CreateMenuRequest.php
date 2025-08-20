<?php

namespace App\Http\Requests\Menu;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Contracts\Validation\Validator;

class CreateMenuRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'        => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'icon'        => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_featured' => 'boolean',
            'image'       => 'nullable|image|max:2048',
            'items'       => 'array',
            'items.*.title'       => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.price'       => 'required|numeric|min:0',
            'items.*.order'       => 'nullable|integer|min:0',
            'items.*.image'       => 'nullable|image',
            'items.*.is_home'     => 'boolean',
        ];
    }
}