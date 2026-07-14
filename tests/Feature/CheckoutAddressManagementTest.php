<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutAddressManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('pdo_sqlite is not available in this PHP runtime.');
        }

        parent::setUp();
    }

    public function test_customer_can_create_multiple_addresses_and_return_to_checkout(): void
    {
        $user = User::factory()->create();

        foreach (['Home', 'Office'] as $index => $name) {
            $this->actingAs($user)->post(route('profile.addresses.store'), [
                'return_to' => 'checkout',
                'name' => $name,
                'country_code' => '+91',
                'phone_number' => '98765432'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'address_line_1' => ($index + 1).' Market Road',
                'city' => 'Chennai',
                'state' => 'Tamil Nadu',
                'pincode' => '600001',
            ])->assertRedirect(route('checkout.index'));
        }

        $this->assertSame(2, $user->addresses()->count());
    }

    public function test_customer_can_edit_an_address_and_return_to_checkout(): void
    {
        $user = User::factory()->create();
        $address = $user->addresses()->create([
            'name' => 'Home',
            'phone_number' => '+919876543210',
            'address_line_1' => '1 Old Road',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'pincode' => '600001',
        ]);

        $this->actingAs($user)->put(route('profile.addresses.update', $address), [
            'return_to' => 'checkout',
            'name' => 'Home',
            'country_code' => '+91',
            'phone_number' => '9876543210',
            'address_line_1' => '22 New Road',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'pincode' => '600002',
        ])->assertRedirect(route('checkout.index'));

        $this->assertDatabaseHas('addresses', [
            'id' => $address->getKey(),
            'address_line_1' => '22 New Road',
        ]);
    }
}
