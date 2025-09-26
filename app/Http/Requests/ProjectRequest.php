<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'playstore_link' => 'nullable|url',
            'appstore_link' => 'nullable|url',
            'web_link' => 'nullable|url',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul project harus diisi',
            'title.max' => 'Judul project maksimal 255 karakter',
            'description.required' => 'Deskripsi project harus diisi',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp',
            'image.max' => 'Ukuran gambar maksimal 2MB',
            'playstore_link.url' => 'Link Play Store harus berupa URL yang valid',
            'appstore_link.url' => 'Link App Store harus berupa URL yang valid',
            'web_link.url' => 'Link Website harus berupa URL yang valid',
            'order.integer' => 'Order harus berupa angka',
        ];
    }
}