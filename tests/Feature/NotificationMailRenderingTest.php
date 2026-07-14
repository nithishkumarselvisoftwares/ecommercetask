<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderDescription;
use App\Models\OrderStatus;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Notifications\CustomerInvitationNotification;
use App\Notifications\LoginDetectedNotification;
use App\Notifications\OrderPlacedNotification;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Notifications\PromotionalBroadcastNotification;
use App\Notifications\RegistrationOtpNotification;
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
            new CustomerInvitationNotification('https://example.com/customer-password/1?token=test'),
            new LoginDetectedNotification([
                'time' => now()->toDayDateTimeString(),
                'device' => 'Chrome on Linux',
                'location' => 'Chennai, Tamil Nadu',
                'maps_url' => 'https://maps.google.com/?q=13.0827,80.2707',
            ]),
            new RegistrationOtpNotification('123456'),
        ];

        foreach ($notifications as $notification) {
            $message = $notification->toMail($user);
            $html = app(Markdown::class)->render($message->markdown, $message->data())->toHtml();

            $this->assertStringContainsString('Bluriz Commerce', $html);
            $this->assertStringContainsString('aria-label="Verified"', $html);
            $this->assertStringNotContainsString('Undefined variable', $html);
            $this->assertStringNotContainsString('&lt;div', $html);
            $this->assertStringNotContainsString('&lt;p', $html);
        }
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
        $html = app(Markdown::class)->render($message->markdown, $message->viewData)->toHtml();

        $this->assertArrayNotHasKey('message', $message->viewData);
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
        ))->toMail($customer);
        $html = app(Markdown::class)->render($message->markdown, $message->viewData)->toHtml();

        $this->assertStringContainsString('cid:broadcast-header@bluriz.local', $html);
        $this->assertStringContainsString('cid:broadcast-footer@bluriz.local', $html);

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
