<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PostStoreRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            
            'tytul' => ['required', 'max:200','min:3'],
            //'autor' => 'required|max:100|min:2',
            //'email' => 'required|email:rfc,dns|min:5|max:200',
            'tresc' => 'required|min:5'
            
        ];
    }
    public function messages(): array
    {
        return [
            'required' => 'Pole :attribute jest wymagane',
            'min' => 'Pole :attribute wymaga minimum :min znaków',
            'max' => 'Pole :attribute wymaga maksimum :max znaków',
            'email' => 'Niepoprawny email'
        ];
    }
}
