<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StageStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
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
            'stage_name_ar' => 'required|unique:stages,stage_name->ar,'.$this->id,
            'stage_name_en' => 'required|unique:stages,stage_name->en,'.$this->id,
        ];
    }

    public function messages()
{
    return [
        'stage_name_ar.required' => trans('validation.required'),
        'stage_name_en.required' => trans('validation.required'),
        'stage_name_ar.unique' => trans('validation.unique'),
        'stage_name_en.unique' => trans('validation.unique'),
    ];
}
}
