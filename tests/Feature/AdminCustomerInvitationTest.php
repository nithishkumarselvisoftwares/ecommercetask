<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\CustomerInvitationNotification;
use App\Services\CustomerInvitationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminCustomerInvitationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('pdo_sqlite is not available in this PHP runtime.');
        }

        parent::setUp();
    }

    public function test_admin_can_invite_customer_with_only_an_email(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

        $response = $this->actingAs($admin)->post(route('admin.customers.store'), [
            'email' => 'invited@example.com',
        ]);

        $response->assertRedirect(route('admin.customers.index'));
        $customer = User::query()->where('email', 'invited@example.com')->firstOrFail();

        $this->assertNull($customer->name);
        $this->assertNull($customer->phone_number);
        $this->assertSame(User::STATUS_INACTIVE, $customer->account_status);
        $this->assertNull($customer->email_verified_at);
        $this->assertNotNull($customer->invitation_token);
        Notification::assertSentTo($customer, CustomerInvitationNotification::class);
    }

    public function test_admin_reinviting_a_deleted_customer_restores_the_existing_account(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $customer = User::factory()->create([
            'email' => 'deleted@example.com',
            'account_status' => User::STATUS_ACTIVE,
        ]);
        $customer->delete();

        $this->actingAs($admin)->post(route('admin.customers.store'), [
            'email' => 'deleted@example.com',
        ])->assertRedirect(route('admin.customers.index'));

        $customer->refresh();
        $this->assertNull($customer->deleted_at);
        $this->assertSame(User::STATUS_INACTIVE, $customer->account_status);
        $this->assertNull($customer->email_verified_at);
        $this->assertSame(1, User::withTrashed()->where('email', 'deleted@example.com')->count());
        Notification::assertSentTo($customer, CustomerInvitationNotification::class);
    }

    public function test_customer_activates_account_and_completes_only_missing_profile_data(): void
    {
        $customer = User::factory()->create([
            'name' => null,
            'email' => 'invited@example.com',
            'phone_number' => null,
            'account_status' => User::STATUS_INACTIVE,
            'email_verified_at' => null,
        ]);
        $url = app(CustomerInvitationService::class)->issue($customer);
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        $response = $this->post($url, [
            'token' => $query['token'],
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
        ]);

        $response->assertRedirect(route('profile.complete'));
        $customer->refresh();
        $this->assertAuthenticatedAs($customer);
        $this->assertTrue($customer->isActive());
        $this->assertTrue($customer->hasVerifiedEmail());
        $this->assertTrue(Hash::check('SecurePass123', $customer->password));
        $this->assertNull($customer->invitation_token);

        $this->get(route('profile.complete'))
            ->assertOk()
            ->assertSee('Full name')
            ->assertSee('Delivery address');

        $this->post(route('profile.complete.store'), [
            'name' => 'Invited Customer',
            'country_code' => '+91',
            'phone_number' => '9876543210',
            'address_name' => 'Invited Customer',
            'address_country_code' => '+91',
            'address_phone_number' => '9876543210',
            'address_line_1' => '12 Market Road',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'pincode' => '600001',
        ])->assertRedirect(route('home'));

        $customer->refresh();
        $this->assertSame('Invited Customer', $customer->name);
        $this->assertSame('+919876543210', $customer->phone_number);
        $this->assertTrue($customer->hasCompleteProfile());
        $this->assertDatabaseHas('addresses', [
            'user_id' => $customer->getKey(),
            'address_line_1' => '12 Market Road',
            'pincode' => '600001',
        ]);
    }

    public function test_incomplete_customer_is_redirected_from_home(): void
    {
        $customer = User::factory()->create(['phone_number' => null]);

        $this->actingAs($customer)
            ->get(route('home'))
            ->assertRedirect(route('profile.complete'));
    }
}
