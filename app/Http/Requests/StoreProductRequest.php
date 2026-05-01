<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'product_name' => 'required|unique:products|max:255',
            'section_id'=>'required',
        ];
    }

    public function messages(){
        return [
          'product_name.required'=>'يرجي ادخال اسم النتيج',
            'product_name.unique' => 'اسم المنتج موجود من قبل',
            'product_name.max' => 'اسم المنتج طويل جدا',
            'section_id.required' => 'يرجي اختيار القسم'
        ];
    }
}
