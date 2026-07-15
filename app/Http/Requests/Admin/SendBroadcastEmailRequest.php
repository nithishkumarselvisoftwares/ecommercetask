<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SendBroadcastEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'max:120'],
            'headline' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:5000'],
            'header_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=2400,max_height=2400'],
            'footer_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=2400,max_height=2400'],
            'button_text' => ['nullable', 'required_with:button_url', 'string', 'max:40'],
            'button_url' => ['nullable', 'required_with:button_text', 'url', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject.required' => 'Please enter an email subject.',
            'headline.required' => 'Please enter a headline.',
            'message.required' => 'Please enter the email body.',
            'header_image.required' => 'Please upload a header image.',
            'header_image.image' => 'The header must be a valid image file.',
            'header_image.max' => 'The header image cannot exceed 5 MB.',
            'footer_image.required' => 'Please upload a footer image.',
            'footer_image.image' => 'The footer must be a valid image file.',
            'footer_image.max' => 'The footer image cannot exceed 5 MB.',
            'button_text.required_with' => 'Please enter button text when adding a button URL.',
            'button_url.required_with' => 'Please enter a button URL when adding button text.',
            'button_url.url' => 'Please enter a valid website link.',
        ];
    }
}
