<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SaveResumeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'resume' => ['required', 'array:profile,experiences,education,organizations,skills,additional'],
            'resume.profile' => ['required', 'array:name,headline,phone,email,linkedin,website,address,summary'],
            'resume.profile.name' => ['nullable', 'string', 'max:160'],
            'resume.profile.headline' => ['nullable', 'string', 'max:200'],
            'resume.profile.phone' => ['nullable', 'string', 'max:80'],
            'resume.profile.email' => ['nullable', 'email', 'max:255'],
            'resume.profile.linkedin' => ['nullable', 'url:http,https', 'max:500'],
            'resume.profile.website' => ['nullable', 'url:http,https', 'max:500'],
            'resume.profile.address' => ['nullable', 'string', 'max:500'],
            'resume.profile.summary' => ['nullable', 'string', 'max:5000'],
            'resume.experiences' => ['present', 'array', 'max:30'],
            'resume.experiences.*' => ['array:company,location,start,end,position,description,bullets'],
            'resume.experiences.*.company' => ['nullable', 'string', 'max:255'],
            'resume.experiences.*.location' => ['nullable', 'string', 'max:255'],
            'resume.experiences.*.start' => ['nullable', 'string', 'max:80'],
            'resume.experiences.*.end' => ['nullable', 'string', 'max:80'],
            'resume.experiences.*.position' => ['nullable', 'string', 'max:255'],
            'resume.experiences.*.description' => ['nullable', 'string', 'max:2000'],
            'resume.experiences.*.bullets' => ['nullable', 'string', 'max:5000'],
            'resume.education' => ['present', 'array', 'max:30'],
            'resume.education.*' => ['array:institution,location,start,end,degree,score,activities'],
            'resume.education.*.institution' => ['nullable', 'string', 'max:255'],
            'resume.education.*.location' => ['nullable', 'string', 'max:255'],
            'resume.education.*.start' => ['nullable', 'string', 'max:80'],
            'resume.education.*.end' => ['nullable', 'string', 'max:80'],
            'resume.education.*.degree' => ['nullable', 'string', 'max:255'],
            'resume.education.*.score' => ['nullable', 'string', 'max:80'],
            'resume.education.*.activities' => ['nullable', 'string', 'max:5000'],
            'resume.organizations' => ['present', 'array', 'max:30'],
            'resume.organizations.*' => ['array:name,location,start,end,position,description,bullets'],
            'resume.organizations.*.name' => ['nullable', 'string', 'max:255'],
            'resume.organizations.*.location' => ['nullable', 'string', 'max:255'],
            'resume.organizations.*.start' => ['nullable', 'string', 'max:80'],
            'resume.organizations.*.end' => ['nullable', 'string', 'max:80'],
            'resume.organizations.*.position' => ['nullable', 'string', 'max:255'],
            'resume.organizations.*.description' => ['nullable', 'string', 'max:2000'],
            'resume.organizations.*.bullets' => ['nullable', 'string', 'max:5000'],
            'resume.skills' => ['present', 'array', 'max:30'],
            'resume.skills.*' => ['array:category,year,details'],
            'resume.skills.*.category' => ['nullable', 'string', 'max:100'],
            'resume.skills.*.year' => ['nullable', 'string', 'max:20'],
            'resume.skills.*.details' => ['nullable', 'string', 'max:3000'],
            'resume.additional' => ['present', 'array', 'max:30'],
            'resume.additional.*' => ['array:category,year,details'],
            'resume.additional.*.category' => ['nullable', 'string', 'max:100'],
            'resume.additional.*.year' => ['nullable', 'string', 'max:20'],
            'resume.additional.*.details' => ['nullable', 'string', 'max:3000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }
}
