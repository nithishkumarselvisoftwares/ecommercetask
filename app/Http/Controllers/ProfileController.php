<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompleteProfileRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function complete(): View
    {
        $user = request()->user();

        return view('profile.complete', [
            'needsName' => ! filled($user->name),
            'needsPhone' => ! filled($user->phone_number),
            'needsAddress' => ! $user->addresses()->exists(),
        ]);
    }

    public function storeCompletion(CompleteProfileRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $user = $request->user();
            $userData = [];
            if (! filled($user->name)) {
                $userData['name'] = $request->string('name')->toString();
            }

            if (! filled($user->phone_number)) {
                $userData['phone_number'] = $request->string('phone_number')->toString();
            }

            if ($userData) {
                $user->update($userData);
            }

            if (! $user->addresses()->exists()) {
                $user->addresses()->create([
                    'name' => $request->string('address_name')->toString(),
                    'phone_number' => $request->string('address_phone_number')->toString(),
                    'secondary_phone_number' => $request->input('secondary_phone_number'),
                    'address_line_1' => $request->string('address_line_1')->toString(),
                    'address_line_2' => $request->input('address_line_2'),
                    'city' => $request->string('city')->toString(),
                    'state' => $request->string('state')->toString(),
                    'pincode' => $request->string('pincode')->toString(),
                ]);
            }
        });

        return redirect()->route('home')->with('success', 'Your profile is complete.');
    }

    public function show(): View
    {
        return view('profile.show');
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('profile_image');
        if ($request->hasFile('profile_image')) {
            if ($request->user()->profile_image) {
                Storage::disk('public')->delete($request->user()->profile_image);
            }

            $file = $request->file('profile_image');
            $data['profile_image'] = $file->storeAs('profiles', Str::uuid().'.'.$file->extension(), 'public');
        }

        $request->user()->update($data);

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update(['password' => $request->string('password')]);

        return redirect()->route('profile.show')->with('success', 'Password updated successfully.');
    }
}
