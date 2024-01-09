<?php

namespace Tests\Feature;

use Tests\TestCase;

class KofiLogTest extends TestCase {
    /**
     * Tests the Kofi webhook for Donation logging.
     */
    public function testDonation(): void {
        $data = '{"verification_token":"'. config('lorekeeper.supporters.kofi.verification_token')
            .'","message_id":"3329a6e4-321f-4366-bc8b-f3424319a68a","timestamp":"2024-01-07T14:01:45Z","type":"Donation","is_public":true,"from_name":"Jo Example","message":"Good luck with the integration!","amount":"3.00","url":"https://ko-fi.com/Home/CoffeeShop?txid=00000000-1111-2222-3333-444444444444","email":"jo.example@example.com","currency":"USD","is_subscription_payment":false,"is_first_subscription_payment":false,"kofi_transaction_id":"00000000-1111-2222-3333-444444444444","shop_items":null,"tier_name":null,"shipping":null}';

        $response = $this->post('/ko-fi/webhook', [
            'data' => $data,
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('kofi_logs', [
            'type' => 'Donation',
        ]);
    }

    /**
     * Tests the Kofi webhook for Subscription logging.
     */
    public function testSubscription(): void {
        $data = '{"verification_token":"'. config('lorekeeper.supporters.kofi.verification_token')
            .'","message_id":"8d2aabc4-381f-453f-87c1-a2366a630d7a","timestamp":"2024-01-07T12:03:32Z","type":"Subscription","is_public":true,"from_name":"Jo Example","message":"Good luck with the integration!","amount":"3.00","url":"https://ko-fi.com/Home/CoffeeShop?txid=00000000-1111-2222-3333-444444444444","email":"jo.example@example.com","currency":"USD","is_subscription_payment":true,"is_first_subscription_payment":true,"kofi_transaction_id":"00000000-1111-2222-3333-444444444444","shop_items":null,"tier_name":null,"shipping":null}';

        $response = $this->post('/ko-fi/webhook', [
            'data' => $data,
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('kofi_logs', [
            'type' => 'Subscription',
        ]);
    }

    /**
     * Tests the Kofi webhook for Shop Order logging.
     */
    public function testShopOrder(): void {
        $data = '{"verification_token":"'. config('lorekeeper.supporters.kofi.verification_token')
        .'","message_id":"06753168-14e6-4bdb-9c16-4a0a081eef19","timestamp":"2024-01-07T14:00:51Z","type":"Shop Order","is_public":true,"from_name":"Jo Example","message":null,"amount":"27.95","url":"https://ko-fi.com/Home/CoffeeShop?txid=00000000-1111-2222-3333-444444444444","email":"jo.example@example.com","currency":"USD","is_subscription_payment":false,"is_first_subscription_payment":false,"kofi_transaction_id":"00000000-1111-2222-3333-444444444444","shop_items":[{"direct_link_code":"1a2b3c4d5e","variation_name":"Blue","quantity":1},{"direct_link_code":"a1b2c3d4e5","variation_name":"Large","quantity":5}],"tier_name":null,"shipping":{"full_name":"Ko-fi Mail Room","street_address":"123 The Old Exchange, High Street","city":"Bigville","state_or_province":"Kansas","postal_code":"12345","country":"United States","country_code":"US","telephone":"+1-212-456-7890"}}';

        $response = $this->post('/ko-fi/webhook', [
            'data' => $data,
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('kofi_logs', [
            'type' => 'Shop Order',
        ]);
    }
}
