<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_customer_and_admin_dashboard_urls_are_separate(): void
    {
        $this->assertSame(url('/'), route('home'));
        $this->assertSame(url('/admin'), route('admin.dashboard'));
    }

    public function test_guest_is_redirected_from_home_to_login(): void
    {
        $this->get(route('home'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_home_page_and_navbar(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user);

        $this->view('home', [
            'products' => collect(),
            'stats' => ['orders' => 0, 'cart_items' => 0, 'products' => 0],
        ])
            ->assertSee($user->name)
            ->assertSee('Latest products')
            ->assertSee('Products are coming soon')
            ->assertSee(route('logout'), false);
    }

    public function test_dashboard_redirects_authenticated_user_to_home(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('home'));
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_unverified_customer_is_redirected_to_otp_notice(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->get(route('orders.index'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_customer_is_redirected_away_from_admin_dashboard(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('authorization');
    }

    public function test_guest_is_sent_to_dedicated_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Super Admin login');
    }

    private function makeUser(): User
    {
        $user = new User([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone_number' => '9876543210',
            'role' => 'customer',
            'account_status' => 'active',
        ]);

        $user->id = 1;
        $user->created_at = now();

        return $user;
    }
}
