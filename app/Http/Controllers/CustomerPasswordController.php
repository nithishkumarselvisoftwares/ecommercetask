<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Services\CustomerInvitationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
class CustomerPasswordController extends Controller {
 public function create(Request $request,User $user):View{return view('auth.set-password',['user'=>$user,'token'=>$request->string('token')]);}
 public function store(Request $request,User $user,CustomerInvitationService $service):RedirectResponse{$request->validate(['token'=>['required','string'],'password'=>['required','confirmed',Password::min(8)->mixedCase()->numbers()]]);if(!$service->consume($user,$request->string('token')))abort(403,'This invitation is invalid or expired.');$user->update(['password'=>$request->string('password'),'email_verified_at'=>now()]);Auth::login($user);$request->session()->regenerate();return redirect()->route('profile.complete')->with('success','Password created successfully.');}
}
