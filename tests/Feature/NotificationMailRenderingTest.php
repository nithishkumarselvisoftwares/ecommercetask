<?php

namespace Tests\Feature;

use App\Mail\welcomemail;
use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDescription;
use App\Models\OrderStatus;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Notifications\AdminPasswordResetNotification;
use App\Notifications\CustomerInvitationNotification;
use App\Notifications\LoginDetectedNotification;
use App\Notifications\OrderPlacedNotification;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Notifications\ProductPriceDroppedNotification;
use App\Notifications\ProductPublishedNotification;
use App\Notifications\ProductStockUpdatedNotification;
use App\Notifications\PromotionalBroadcastNotification;
use App\Notifications\RegistrationOtpNotification;
use App\Notifications\RegistrationSuccessfulNotification;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Markdown;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class NotificationMailRenderingTest extends TestCase
{
    public function test_login_and_otp_notifications_render_with_branded_template(): void
    {
        $user = new User(['name' => 'Test Customer', 'email' => 'customer@example.com']);
        $notifications = [
            [new CustomerInvitationNotification('https://example.com/customer-password/1?token=test'), 'accounts'],
            [new LoginDetectedNotification([
                'time' => now()->toDayDateTimeString(),
                'device' => 'Chrome on Linux',
                'location' => 'Chennai, Tamil Nadu',
                'maps_url' => 'https://maps.google.com/?q=13.0827,80.2707',
            ]), 'security'],
            [new RegistrationOtpNotification('123456'), 'verification'],
            [new AdminPasswordResetNotification('123456'), 'admin_security'],
            [new RegistrationSuccessfulNotification, 'accounts'],
        ];

        foreach ($notifications as [$notification, $senderType]) {
            $message = $notification->toMail($user);
            $html = app(Markdown::class)->render($message->markdown, $message->data())->toHtml();

            $this->assertSame([config('mail.from.address'), config('mail.sender_names.'.$senderType)], $message->from);
            $this->assertStringContainsString('Bluriz Commerce', $html);
            $this->assertStringContainsString('aria-label="Verified"', $html);
            $this->assertStringNotContainsString('Undefined variable', $html);
            $this->assertStringNotContainsString('&lt;div', $html);
            $this->assertStringNotContainsString('&lt;p', $html);
        }
    }

    public function test_otp_email_sender_and_subject_match_the_otp_context(): void
    {
        $user = new User(['name' => 'Test Customer', 'email' => 'customer@example.com']);
        $contexts = [
            RegistrationOtpNotification::CONTEXT_REGISTRATION => ['verification', 'Verify your registration'],
            RegistrationOtpNotification::CONTEXT_SIGN_IN => ['sign_in', 'Verify your sign in'],
            RegistrationOtpNotification::CONTEXT_PASSWORD_RESET => ['password_reset', 'Password reset code'],
        ];

        foreach ($contexts as $context => [$senderType, $subject]) {
            $message = (new RegistrationOtpNotification('123456', $context))->toMail($user);

            $this->assertSame(config('mail.sender_names.'.$senderType), $message->from[1]);
            $this->assertStringStartsWith($subject, $message->subject);
        }
    }

    public function test_product_email_embeds_image_and_renders_all_product_details(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/white-shirt.png', file_get_contents(public_path('brand/bluriz-logo-email.png')));
        Storage::disk('public')->put('products/white-shirt-back.png', file_get_contents(public_path('brand/bluriz-logo-email.png')));
        $user = new User(['name' => 'Test Customer', 'email' => 'customer@example.com']);
        $user->id = 1;
        $category = new Category(['name' => 'Shirts']);
        $product = new Product([
            'product_name' => 'White Shirt',
            'slug' => 'white-shirt',
            'sku' => 'SHIRT-WHITE',
            'description' => "A premium white shirt.\nComfortable for all-day wear.",
            'price' => 599,
            'quantity' => 25,
            'status' => Product::STATUS_ACTIVE,
        ]);
        $product->id = 10;
        $product->setRelation('category', $category);
        $product->setRelation('images', new Collection([
            new ProductImage(['image' => 'products/white-shirt.png']),
            new ProductImage(['image' => 'products/white-shirt-back.png']),
        ]));

        $message = (new ProductPublishedNotification($product))->toMail($user);
        $html = view($message->view, $message->viewData)->render();

        $this->assertSame(config('mail.sender_names.product_updates'), $message->from[1]);
        $this->assertStringContainsString('cid:product-10-primary@bluriz.local', $html);
        $this->assertStringContainsString('cid:product-10-gallery-2@bluriz.local', $html);
        $this->assertStringContainsString('More product views', $html);
        $this->assertStringContainsString('White Shirt', $html);
        $this->assertStringContainsString('SHIRT-WHITE', $html);
        $this->assertStringContainsString('Shirts', $html);
        $this->assertStringContainsString('599.00', $html);
        $this->assertStringContainsString('25', $html);
        $this->assertStringContainsString('In stock', $html);
        $this->assertStringContainsString('Comfortable for all-day wear.', $html);
        $this->assertStringContainsString(route('products.show', $product), $html);
        $this->assertStringContainsString('Unsubscribe from product updates', $html);

        $email = new Email;
        foreach ($message->callbacks as $callback) {
            $callback($email);
        }

        $contentIds = collect($email->getAttachments())->map->getContentId();
        $this->assertTrue($contentIds->contains('product-10-primary@bluriz.local'));
        $this->assertTrue($contentIds->contains('product-10-gallery-2@bluriz.local'));
        $this->assertTrue($email->getHeaders()->has('List-Unsubscribe'));
    }

    public function test_welcome_email_uses_welcome_sender(): void
    {
        $from = (new welcomemail)->envelope()->from;

        $this->assertSame(config('mail.from.address'), $from->address);
        $this->assertSame(config('mail.sender_names.welcome'), $from->name);
    }

    public function test_stock_update_email_matches_increase_decrease_and_sold_out_changes(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/stock-shirt.png', file_get_contents(public_path('brand/bluriz-logo-email.png')));
        $user = new User(['name' => 'Test Customer', 'email' => 'customer@example.com']);
        $user->id = 1;
        $product = new Product([
            'product_name' => 'Stock Shirt',
            'slug' => 'stock-shirt',
            'sku' => 'STOCK-SHIRT',
            'description' => 'Complete stock shirt details.',
            'price' => 799,
            'quantity' => 25,
            'status' => Product::STATUS_ACTIVE,
        ]);
        $product->id = 20;
        $product->setRelation('category', new Category(['name' => 'Shirts']));
        $product->setRelation('images', new Collection([
            new ProductImage(['image' => 'products/stock-shirt.png']),
        ]));

        $changes = [
            [10, 25, 'Stock replenished', '15 new units just arrived', 'Shop now', '+15'],
            [25, 8, 'Selling fast', 'Only 8 units remain', 'Purchase before it sells out', '-17'],
            [8, 0, 'Sold out', 'sold out faster than expected', 'View product', '-8'],
        ];

        foreach ($changes as [$previous, $current, $label, $detail, $button, $difference]) {
            $message = (new ProductStockUpdatedNotification($product, $previous, $current))->toMail($user);
            $html = view($message->view, $message->viewData)->render();

            $this->assertSame(config('mail.sender_names.stock_updates'), $message->from[1]);
            $this->assertStringContainsString('cid:stock-product-20@bluriz.local', $html);
            $this->assertStringContainsString($label, $html);
            $this->assertStringContainsString($detail, $html);
            $this->assertStringContainsString($button, $html);
            $this->assertStringContainsString($difference, $html);
            $this->assertStringContainsString('Complete stock shirt details.', $html);

            $email = new Email;
            foreach ($message->callbacks as $callback) {
                $callback($email);
            }

            $contentIds = collect($email->getAttachments())->map->getContentId();
            $this->assertTrue($contentIds->contains('stock-product-20@bluriz.local'));
            $this->assertTrue($email->getHeaders()->has('List-Unsubscribe'));
        }
    }

    public function test_price_drop_email_embeds_image_and_renders_savings(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/price-shirt.png', file_get_contents(public_path('brand/bluriz-logo-email.png')));
        $user = new User(['name' => 'Test Customer', 'email' => 'customer@example.com']);
        $user->id = 1;
        $product = new Product([
            'product_name' => 'Price Shirt',
            'slug' => 'price-shirt',
            'sku' => 'PRICE-SHIRT',
            'description' => 'Complete price-drop product details.',
            'price' => 699,
            'quantity' => 20,
            'status' => Product::STATUS_ACTIVE,
        ]);
        $product->id = 30;
        $product->setRelation('category', new Category(['name' => 'Shirts']));
        $product->setRelation('images', new Collection([
            new ProductImage(['image' => 'products/price-shirt.png']),
        ]));

        $message = (new ProductPriceDroppedNotification($product, 99900, 69900))->toMail($user);
        $html = view($message->view, $message->viewData)->render();

        $this->assertSame(config('mail.sender_names.price_drops'), $message->from[1]);
        $this->assertStringContainsString('Price drop: Save 30%', $message->subject);
        $this->assertStringContainsString('cid:price-drop-product-30@bluriz.local', $html);
        $this->assertStringContainsString('Price drop', $html);
        $this->assertStringContainsString('₹999.00', $html);
        $this->assertStringContainsString('₹699.00', $html);
        $this->assertStringContainsString('₹300.00 (30%)', $html);
        $this->assertStringContainsString('Shop at the new price', $html);
        $this->assertStringContainsString('Complete price-drop product details.', $html);

        $email = new Email;
        foreach ($message->callbacks as $callback) {
            $callback($email);
        }

        $contentIds = collect($email->getAttachments())->map->getContentId();
        $this->assertTrue($contentIds->contains('price-drop-product-30@bluriz.local'));
        $this->assertTrue($email->getHeaders()->has('List-Unsubscribe'));
    }

    public function test_detailed_order_emails_render_product_and_delivery_information(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/shirt.png', file_get_contents(public_path('brand/bluriz-logo-email.png')));
        $customer = new User(['name' => 'Test Customer', 'email' => 'customer@example.com']);
        $customer->id = 1;
        $product = new Product(['product_name' => 'Blue Shirt', 'sku' => 'SHIRT-01', 'price' => 499]);
        $product->id = 10;
        $product->setRelation('images', new Collection([
            new ProductImage(['image' => 'products/shirt.png']),
        ]));
        $descriptions = collect(range(1, 2))->map(function () use ($product): OrderDescription {
            $row = new OrderDescription([
                'product_id' => $product->getKey(),
                'product_name' => 'Blue Shirt',
                'product_sku' => 'SHIRT-01',
                'unit_price' => 499,
            ]);
            $row->setRelation('product', $product);

            return $row;
        });
        $order = new Order([
            'order_number' => 'ORD-TEST-100',
            'user_id' => $customer->getKey(),
            'subtotal' => 998,
            'shipping_charges' => 40,
            'tax_amount' => 10,
            'total_amount' => 1048,
            'payment_method' => Order::PAYMENT_METHOD_COD,
            'payment_status' => Order::PAYMENT_STATUS_UNPAID,
            'order_status_id' => OrderStatus::CONFIRMED,
        ]);
        $order->id = 100;
        $order->created_at = now();
        $order->setRelation('descriptions', $descriptions);
        $order->setRelation('address', new Address([
            'name' => 'Test Customer',
            'phone_number' => '+919876543210',
            'address_line_1' => '12 Market Road',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'pincode' => '600001',
        ]));
        $order->setRelation('orderStatus', new OrderStatus(['status' => 'confirmed']));

        foreach ([
            new OrderPlacedNotification($order),
            new OrderStatusUpdatedNotification($order, 'pending', 'confirmed'),
        ] as $notification) {
            $message = $notification->toMail($customer);
            $html = view($message->view, $message->viewData)->render();

            $this->assertSame(config('mail.sender_names.orders'), $message->from[1]);
            $this->assertStringContainsString('Blue Shirt', $html);
            $this->assertStringContainsString('SHIRT-01', $html);
            $this->assertStringContainsString('Quantity:', $html);
            $this->assertStringContainsString('+919876543210', $html);
            $this->assertStringContainsString('ORD-TEST-100', $html);
            $this->assertStringContainsString('aria-label="Verified"', $html);
            $this->assertStringContainsString('cid:order-100-product-10@bluriz.local', $html);

            $symfonyMessage = new Email;
            foreach ($message->callbacks as $callback) {
                $callback($symfonyMessage);
            }
            $contentIds = collect($symfonyMessage->getAttachments())->map->getContentId();
            $this->assertTrue($contentIds->contains('order-100-product-10@bluriz.local'));
        }
    }

    public function test_promotional_email_has_verified_brand_and_unsubscribe_link(): void
    {
        $customer = new User(['name' => 'Test Customer', 'email' => 'customer@example.com']);
        $customer->id = 1;
        $message = (new PromotionalBroadcastNotification(
            'Summer offers',
            'New offers available',
            'View our latest promotion.',
        ))->toMail($customer);
        $html = view($message->view, $message->viewData)->render();

        $this->assertArrayNotHasKey('message', $message->viewData);
        $this->assertSame(config('mail.sender_names.promotions'), $message->from[1]);
        $this->assertSame('View our latest promotion.', $message->viewData['content']);
        $this->assertStringContainsString('View our latest promotion.', $html);
        $this->assertStringContainsString('aria-label="Verified"', $html);
        $this->assertStringContainsString('Unsubscribe', $html);
        $this->assertStringNotContainsString('&lt;div', $html);
    }

    public function test_promotional_email_embeds_uploaded_header_and_footer_images(): void
    {
        Storage::fake('public');
        $image = file_get_contents(public_path('brand/bluriz-logo-email.png'));
        Storage::disk('public')->put('broadcast-emails/header.png', $image);
        Storage::disk('public')->put('broadcast-emails/footer.png', $image);

        $customer = new User(['name' => 'Test Customer', 'email' => 'customer@example.com']);
        $customer->id = 1;
        $message = (new PromotionalBroadcastNotification(
            'Summer offers',
            'New offers available',
            'View our latest promotion.',
            'broadcast-emails/header.png',
            'broadcast-emails/footer.png',
            'Shop now',
            'https://example.com/sale',
        ))->toMail($customer);
        $html = view($message->view, $message->viewData)->render();

        $this->assertStringContainsString('cid:broadcast-header@bluriz.local', $html);
        $this->assertStringContainsString('cid:broadcast-footer@bluriz.local', $html);
        $this->assertStringContainsString('Shop now', $html);

        $headerPosition = strpos($html, 'data-broadcast-section="header-image"');
        $logoPosition = strpos($html, 'data-broadcast-section="brand-logo"');
        $contentPosition = strpos($html, 'data-broadcast-section="content"');
        $buttonPosition = strpos($html, 'data-broadcast-section="button"');
        $footerPosition = strpos($html, 'data-broadcast-section="footer-image"');

        $this->assertTrue($headerPosition < $logoPosition);
        $this->assertTrue($logoPosition < $contentPosition);
        $this->assertTrue($contentPosition < $buttonPosition);
        $this->assertTrue($buttonPosition < $footerPosition);

        $email = new Email;
        foreach ($message->callbacks as $callback) {
            $callback($email);
        }

        $contentIds = collect($email->getAttachments())->map->getContentId();
        $this->assertTrue($contentIds->contains('broadcast-header@bluriz.local'));
        $this->assertTrue($contentIds->contains('broadcast-footer@bluriz.local'));
    }

    public function test_global_mail_event_embeds_the_png_brand_logo(): void
    {
        $email = new Email;
        event(new MessageSending($email));

        $contentIds = collect($email->getAttachments())->map->getContentId();
        $this->assertTrue($contentIds->contains('bluriz-commerce-logo@bluriz.local'));
    }
}
