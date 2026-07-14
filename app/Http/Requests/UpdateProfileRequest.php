<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateProfileRequest extends FormRequest {
    protected function prepareForValidation(): void
    {
        $countryCode = (string) $this->input('country_code', '+91');
        $phoneNumber = preg_replace('/\D+/', '', (string) $this->input('phone_number'));

        $this->merge([
            'country_code' => $countryCode,
            'phone_number' => $countryCode.$phoneNumber,
        ]);
    }

    public function authorize():bool{return true;}
    public function rules():array{return ['name'=>['required','string','max:50'],'country_code'=>['required','string','in:+1,+44,+91,+971,+234'],'phone_number'=>['required','string','max:20',Rule::unique('users','phone_number')->ignore($this->user())],'profile_image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048']];}
}
