<?php

namespace App\Http\Requests\About;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Contracts\Validation\Validator;

class CreateAboutRequest extends BaseRequest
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
            'main_image'      => ['nullable','image',],
            'side_image_1'    => ['nullable','image',],
            'side_image_2'    => ['nullable','image',],
            'title'           => ['required','string','max:255'],
            'button_text'     => ['nullable','string','max:100'],
            'button_link'     => ['nullable'],
            'tabs'            => ['required','array','min:1'],
            'tabs.*.tab_title'   => ['required','string','max:100'],
            'tabs.*.tab_content' => ['required','string'],
            'tabs.*.is_active'   => ['nullable','boolean'],
        ];
    }
}