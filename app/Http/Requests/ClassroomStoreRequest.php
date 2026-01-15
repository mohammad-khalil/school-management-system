<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClassroomStoreRequest extends FormRequest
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
            'List_Classes.*.classroom_name_ar' => 'required|unique:classrooms,classroom_name->ar,'.$this->id,
            'List_Classes.*.classroom_name_en' => 'required|unique:classrooms,classroom_name->en,'.$this->id,
           
        ];
    }

    public function messages()
    {
        return [
            'classroom_name_ar.required' => trans('validation.required'),
            'classroom_name_en.required' => trans('validation.required'),
/*             'classroom_name_ar.unique' => trans('validation.unique'),
            'classroom_name_ar.unique' => trans('validation.unique'), */
        ];
    }
}
