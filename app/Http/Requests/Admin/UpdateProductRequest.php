<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateProductRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->isSuperAdmin() === true; }
    public function rules(): array { $product=$this->route('product'); return ['category_id'=>['required','exists:categories,id'],'product_name'=>['required','string','max:100'],'slug'=>['nullable','string','max:100',Rule::unique('products','slug')->ignore($product)],'sku'=>['required','string','max:100',Rule::unique('products','sku')->ignore($product)],'description'=>['required','string','max:5000'],'price'=>['required','numeric','gt:0'],'quantity'=>['required','integer','min:0'],'status'=>['required',Rule::in(['active','inactive'])],'images'=>['nullable','array','max:8'],'images.*'=>['image','mimes:jpg,jpeg,png,webp','max:4096'],'remove_images'=>['nullable','array'],'remove_images.*'=>['integer']]; }
}
