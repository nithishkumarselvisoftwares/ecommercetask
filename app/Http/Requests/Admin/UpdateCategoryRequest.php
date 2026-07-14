<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateCategoryRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->isSuperAdmin() === true; }
    public function rules(): array { return ['parent_category_id'=>['nullable','integer','exists:categories,id'],'name'=>['required','string','max:100'],'slug'=>['nullable','string','max:100','regex:/^[A-Za-z0-9 _-]+$/'],'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],'status'=>['required',Rule::in(['active','inactive'])]]; }
}
