<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
class CustomerInvitationService {
 public function issue(User $user):string{$token=bin2hex(random_bytes(32));$expires=now()->addMinutes(60);Cache::put($this->key($user),Hash::make($token),$expires);return URL::temporarySignedRoute('customer.password.create',$expires,['user'=>$user->id,'token'=>$token]);}
 public function consume(User $user,string $token):bool{$hash=Cache::get($this->key($user));if(!$hash||!Hash::check($token,$hash))return false;Cache::forget($this->key($user));return true;}
 private function key(User $user):string{return 'customer-invitation:'.$user->id;}
}
