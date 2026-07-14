<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderDescription;
use App\Models\Product;
use App\Models\User;
use App\Services\WhatsAppOrderService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppOrderServiceTest extends TestCase
{
    public function test_it_sends_normalized_order_details_with_the_approved_template(): void
    {
        config()->set('services.whatsapp', [
            'enabled' => true,
            'phone_number_id' => '123456789',
            'access_token' => 'test-token',
            'graph_version' => 'v23.0',
            'order_template' => 'order_status_update',
            'template_language' => 'en_US',
            'template_has_image_header' => false,
        ]);
        Http::fake([
            'graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200),
        ]);
        $user = new User(['name' => 'Test Customer', 'phone_number' => '+91 74485 37864']);
        $user->id = 1;
        $product = new Product(['price' => 499]);
        $product->id = 10;
        $product->setRelation('images', new Collection);
        $description = new OrderDescription([
            'product_id' => 10,
            'product_name' => 'Blue Shirt',
            'product_sku' => 'SHIRT-01',
            'unit_price' => 499,
        ]);
        $description->setRelation('product', $product);
        $order = new Order([
            'order_number' => 'ORD-TEST-100',
            'subtotal' => 499,
            'shipping_charges' => 40,
            'tax_amount' => 10,
            'total_amount' => 549,
            'payment_method' => Order::PAYMENT_METHOD_COD,
            'payment_status' => Order::PAYMENT_STATUS_UNPAID,
        ]);
        $order->id = 100;
        $order->setRelation('user', $user);
        $order->setRelation('descriptions', new Collection([$description]));
        $order->setRelation('address', new Address([
            'name' => 'Test Customer',
            'phone_number' => '+917448537864',
            'address_line_1' => '12 Market Road',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'pincode' => '600001',
        ]));

        app(WhatsAppOrderService::class)->sendOrderUpdate($order, 'confirmed');

        Http::assertSent(function ($request): bool {
            $bodyParameters = $request['template']['components'][0]['parameters'] ?? [];

            return $request->url() === 'https://graph.facebook.com/v23.0/123456789/messages'
                && $request['to'] === '917448537864'
                && $request['template']['name'] === 'order_status_update'
                && count($bodyParameters) === 8
                && $bodyParameters[1]['text'] === 'ORD-TEST-100'
                && $bodyParameters[2]['text'] === 'Confirmed'
                && str_contains($bodyParameters[3]['text'], 'Blue Shirt');
        });
    }
}
