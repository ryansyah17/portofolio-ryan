<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CVRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'personal_info.name' => 'required|string|max:255',
            'personal_info.title' => 'nullable|string|max:255',
            'personal_info.email' => 'required|email',
            'personal_info.phone' => 'nullable|string|max:20',
            'personal_info.address' => 'nullable|string|max:500',
            'personal_info.linkedin' => 'nullable|url',
            'personal_info.github' => 'nullable|url',
            'personal_info.website' => 'nullable|url',
            
            'about_me' => 'required|string|max:2000',
            
            'work_experiences' => 'nullable|array',
            'work_experiences.*.position' => 'required_with:work_experiences|string|max:255',
            'work_experiences.*.company' => 'required_with:work_experiences|string|max:255',
            'work_experiences.*.start_date' => 'required_with:work_experiences|string',
            'work_experiences.*.end_date' => 'nullable|string',
            'work_experiences.*.current' => 'boolean',
            'work_experiences.*.description' => 'nullable|string|max:1000',
            
            'educations' => 'nullable|array',
            'educations.*.institution' => 'required_with:educations|string|max:255',
            'educations.*.location' => 'nullable|string|max:255',
            'educations.*.degree' => 'required_with:educations|string|max:100',
            'educations.*.major' => 'required_with:educations|string|max:255',
            'educations.*.gpa' => 'nullable|string|max:10',
            'educations.*.start_date' => 'required_with:educations|string',
            'educations.*.end_date' => 'required_with:educations|string',
            
            'organizations' => 'nullable|array',
            'organizations.*.name' => 'required_with:organizations|string|max:255',
            'organizations.*.position' => 'required_with:organizations|string|max:255',
            'organizations.*.start_date' => 'required_with:organizations|string',
            'organizations.*.end_date' => 'nullable|string',
            'organizations.*.description' => 'nullable|string|max:500',
            
            'skills' => 'required|string',
            
            'achievements' => 'nullable|array',
            'achievements.*.title' => 'required_with:achievements|string|max:255',
            'achievements.*.year' => 'nullable|string',
            'achievements.*.description' => 'nullable|string|max:500',
            
            'file' => 'nullable|file|mimes:pdf|max:5120'
        ];
    }

    public function messages(): array
    {
        return [
            'personal_info.name.required' => 'Nama lengkap harus diisi',
            'personal_info.email.required' => 'Email harus diisi',
            'personal_info.email.email' => 'Format email tidak valid',
            'about_me.required' => 'Deskripsi tentang saya harus diisi',
            'skills.required' => 'Skills harus diisi',
            'file.mimes' => 'File harus berupa PDF',
            'file.max' => 'Ukuran file maksimal 5MB',
        ];
    }
}