<?php
namespace App\Http\Controllers;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
class ProfileController extends Controller {
 public function show():View{return view('profile.show');}
 public function update(UpdateProfileRequest $request):RedirectResponse{$data=$request->safe()->except('profile_image');if($request->hasFile('profile_image')){if($request->user()->profile_image)Storage::disk('public')->delete($request->user()->profile_image);$file=$request->file('profile_image');$data['profile_image']=$file->storeAs('profiles',Str::uuid().'.'.$file->extension(),'public');}$request->user()->update($data);return redirect()->route('profile.show')->with('success','Profile updated successfully.');}
 public function updatePassword(UpdatePasswordRequest $request):RedirectResponse{$request->user()->update(['password'=>$request->string('password')]);return redirect()->route('profile.show')->with('success','Password updated successfully.');}
}
