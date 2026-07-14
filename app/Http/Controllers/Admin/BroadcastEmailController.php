<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendBroadcastEmailRequest;
use App\Jobs\BroadcastPromotionalEmail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BroadcastEmailController extends Controller
{
    public function create(): View
    {
        return view('admin.broadcast-emails.create', [
            'userCount' => User::query()->whereNotNull('email')->whereNull('marketing_unsubscribed_at')->count(),
        ]);
    }

    public function store(SendBroadcastEmailRequest $request): RedirectResponse
    {
        $headerImagePath = $this->storeImage($request->file('header_image'));
        $footerImagePath = $this->storeImage($request->file('footer_image'));

        BroadcastPromotionalEmail::dispatch(
            $request->user()->id,
            [
                'subject' => $request->string('subject')->toString(),
                'headline' => $request->string('headline')->toString(),
                'message' => $request->string('message')->toString(),
                'header_image_path' => $headerImagePath,
                'footer_image_path' => $footerImagePath,
                'button_text' => $request->string('button_text')->toString(),
                'button_url' => $request->string('button_url')->toString(),
            ],
        )->afterCommit();

        return redirect()
            ->route('admin.broadcast-emails.create')
            ->with('success', 'Promotional email queued for all users with an email address.');
    }

    private function storeImage(?UploadedFile $image): ?string
    {
        if (! $image) {
            return null;
        }

        return $image->storeAs(
            'broadcast-emails',
            Str::uuid().'.'.$image->extension(),
            'public',
        );
    }
}
