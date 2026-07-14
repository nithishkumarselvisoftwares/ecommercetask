<?php

namespace Tests\Feature;

use App\Jobs\BroadcastPromotionalEmail;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBroadcastEmailTest extends TestCase
{
    protected function setUp(): void
    {
        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('pdo_sqlite is not available in this PHP runtime.');
        }

        parent::setUp();
    }

    public function test_super_admin_can_open_broadcast_email_form(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'account_status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.broadcast-emails.create'))
            ->assertOk()
            ->assertSee('Send a promotional email to all users');
    }

    public function test_super_admin_can_upload_broadcast_header_and_footer_images(): void
    {
        Storage::fake('public');
        Queue::fake();
        $admin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'account_status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)->post(route('admin.broadcast-emails.store'), [
            'subject' => 'Summer offers',
            'headline' => 'Save on your favourites',
            'message' => 'Our latest offers are available now.',
            'header_image' => UploadedFile::fake()->image('header.jpg', 1200, 600),
            'footer_image' => UploadedFile::fake()->image('footer.png', 1200, 300),
        ])->assertRedirect(route('admin.broadcast-emails.create'));

        $this->assertCount(2, Storage::disk('public')->allFiles('broadcast-emails'));
        Queue::assertPushed(BroadcastPromotionalEmail::class, function (BroadcastPromotionalEmail $job): bool {
            return str_starts_with($job->payload['header_image_path'], 'broadcast-emails/')
                && str_starts_with($job->payload['footer_image_path'], 'broadcast-emails/');
        });
    }
}
