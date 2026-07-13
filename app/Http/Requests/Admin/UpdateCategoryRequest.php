<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateCategoryRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->isSuperAdmin() === true; }
    public function rules(): array { return ['name'=>['required','string','max:100'],'slug'=>['nullable','string','max:255',Rule::unique('categories','slug')->ignore($this->route('category'))],'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],'status'=>['required',Rule::in(['active','inactive'])]]; }
}
