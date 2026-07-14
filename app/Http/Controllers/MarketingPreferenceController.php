<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class MarketingPreferenceController extends Controller
{
    public function __invoke(Request $request, User $user): View|Response
    {
        $user->forceFill(['marketing_unsubscribed_at' => now()])->save();

        if ($request->isMethod('post')) {
            return response()->noContent();
        }

        return view('marketing.unsubscribed');
    }
}
