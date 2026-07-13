<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateProfileRequest extends FormRequest { public function authorize():bool{return true;} public function rules():array{return ['name'=>['required','string','max:50'],'phone_number'=>['required','string','max:20',Rule::unique('users','phone_number')->ignore($this->user())],'profile_image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048']];} }
