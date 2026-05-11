<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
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
       $imageRule = $this->isMethod('post')
            ? 'required|image|mimes:jpg,jpeg,png|max:2048'
            : 'nullable|image|mimes:jpg,jpeg,png|max:2048';

        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => $imageRule,
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'Title is required.',
            'description.required' => 'Description is required.',
            'image.required' => 'Image is required.',
            'image.image' => 'Please upload a valid image.',
            'image.mimes' => 'Image must be jpg, jpeg, or png.',
            'image.max' => 'Image size must not exceed 2MB.',
        ];
    }
}
