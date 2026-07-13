<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class OtpServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_otp_is_valid_once_and_resend_is_cooled_down(): void
    {
        $user = new User();
        $user->id = 99;
        $service = app(OtpService::class);

        $otp = $service->issue($user);

        $this->assertMatchesRegularExpression('/^\d{6}$/', $otp);
        $this->assertFalse($service->canResend($user));
        $this->assertTrue($service->verify($user, $otp));
        $this->assertFalse($service->verify($user, $otp));
    }

    public function test_invalid_otp_is_rejected(): void
    {
        $user = new User();
        $user->id = 100;
        $service = app(OtpService::class);

        $service->issue($user);

        $this->assertFalse($service->verify($user, '000000'));
    }
}
