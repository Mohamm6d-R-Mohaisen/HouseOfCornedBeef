<?php

namespace App\Http\Requests\TextSlider;

use App\Http\Requests\BaseRequest;

class CreateTextSliderRequest extends BaseRequest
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
            'title' => 'nullable',
            'subtitle' => 'nullable',
        ];
    }
}