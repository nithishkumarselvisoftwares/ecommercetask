<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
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
        $category = new Category(['name' => 'Electronics', 'slug' => 'electronics', 'status' => Category::STATUS_ACTIVE]);
        $category->id = 10;

        $this->actingAs($user);

        $this->view('home', [
            'products' => collect(),
            'categories' => collect([$category]),
            'carouselImages' => collect([
                ['type' => 'video', 'url' => asset('caressol_images/intro.mp4'), 'alt' => 'Introduction'],
                ['type' => 'image', 'url' => asset('caressol_images/toys.png'), 'alt' => 'Toys'],
                ['type' => 'video', 'url' => asset('caressol_images/orderstatus.mp4'), 'alt' => 'Order status'],
            ]),
            'stats' => ['orders' => 0, 'cart_items' => 0, 'products' => 0],
        ])
            ->assertSee($user->name)
            ->assertSee('Featured collections')
            ->assertSee(asset('caressol_images/toys.png'), false)
            ->assertSee(asset('caressol_images/intro.mp4'), false)
            ->assertSee(asset('caressol_images/orderstatus.mp4'), false)
            ->assertSee('muted autoplay playsinline', false)
            ->assertSee('Next banner')
            ->assertSee('Electronics')
            ->assertSee(route('categories.show', $category), false)
            ->assertSee('Latest products')
            ->assertSee('Products are coming soon')
            ->assertSee(route('logout'), false);
    }

    public function test_category_page_displays_direct_subcategories(): void
    {
        $user = $this->makeUser();
        $category = new Category(['name' => 'Electronics', 'slug' => 'electronics', 'status' => Category::STATUS_ACTIVE]);
        $category->id = 10;
        $subcategory = new Category(['name' => 'Mobiles', 'slug' => 'electronics/mobiles', 'status' => Category::STATUS_ACTIVE]);
        $subcategory->id = 11;

        $this->actingAs($user)
            ->view('categories.show', [
                'category' => $category,
                'subcategories' => collect([$subcategory]),
                'products' => new LengthAwarePaginator([], 0, 12),
            ])
            ->assertSee('Products in Electronics')
            ->assertSee('Mobiles')
            ->assertSee(route('categories.show', $subcategory), false);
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
