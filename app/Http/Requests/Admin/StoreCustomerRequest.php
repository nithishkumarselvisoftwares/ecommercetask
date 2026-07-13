<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;
class StoreCustomerRequest extends FormRequest { public function authorize():bool{return $this->user()?->isSuperAdmin()===true;} public function rules():array{return ['name'=>['required','string','max:50'],'email'=>['required','email','max:70','unique:users,email'],'phone_number'=>['required','string','max:20','unique:users,phone_number'],'account_status'=>['required','in:active,inactive']];} }
