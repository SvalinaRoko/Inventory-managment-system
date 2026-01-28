<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
          'name' => 'required|min:3|max:50|unique:products,name',
          'description' => [
          'required',
          'min:10',
          'max:10000',
          'regex:/^[a-zA-Z0-9\s\.\,\!\?\'\"\-\(\)]+$/'
        ],
          'quantity'=>'required|numeric|min:1|max:1000',
          'price'=>'required|numeric|min:1|max:1000',
          'code'=>'required|numeric|digits:4',
          'size_id'=>'required',
          'category_id' => 'required|exists:categories,id',
          'supplier_id' => 'required|exists:suppliers,id'
        ];
    }

    public function messages(): array
    {
      return [
        'name.required' => 'Please add a name.',
        'name.min' => 'Name has to have at least 3 caracters.',
        'name.max' => 'Name cannot exceed 50 characters.',

        'description.required'=>'Please add a description',
        'description.man'=>'Description cannot exceed 10000 characters.',
        'description.min'=>'Description has to have at least 10 caracters.',
        'description.regex' => 'Description contains invalid characters. Only letters, numbers, and basic punctuation are allowed.',

        'quantity.required'=>'Please add a quantity',
        'quantity.min:1'=>'Quantity has to have a number',
        'quantity.max'=>'Quantity too large',
        'quantity.numeric'=>'Quantity has to be number value',

        'price.required'=>'Please add a price',
        'price.min'=>'Price has to have a number.',
        'price.max'=>'price too large',
        'price.numeric'=>'Price has to be number value',

        'code.required'=>'Please add a code',
        'code.digits' => 'Code must contain exactly 4 numbers',
        'code.numeric'=>'Code has to be number value',

        'size_id.required'=>'Please select no size or a appropriate size',
        
        'category_id.required'=>'Please add a category',
        'supplier_id.required'=>'Please add a supplier',
        
      ];
    }
}
