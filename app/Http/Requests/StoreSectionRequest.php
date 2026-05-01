<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSectionRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            "section_name"=>"required|max:150|unique:sections",
        ];
    }

    public function messages()
{
    return [
        'section_name.required' => 'يرجي ادخال اسم القسم',
        'section_name.unique' => 'هذا القسم مسجل من قبل',
        'section_name.max' => 'الاسم يجب ان يكون اقل من 150 حرف',
    ];
}
}
