<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\RegistrationOtpNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthOtpFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();

        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('pdo_sqlite is not available in this PHP runtime.');
        }
    }

    public function test_login_creates_pending_otp_and_keeps_user_guest_until_verified(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('verification.otp.show'));

        $this->assertGuest();
        $this->assertDatabaseHas(config('auth.passwords.users.table'), [
            'email' => $user->email,
        ]);
        Notification::assertSentTo($user, RegistrationOtpNotification::class);
    }

    public function test_forgot_password_page_is_available(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Request a reset code');
    }
}
