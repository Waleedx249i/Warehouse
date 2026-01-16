<?php

use App\Models\Item;
use App\Models\Sale;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('records a payment and updates sale payed_price', function () {
    $item = Item::create(["name" => "X", "type" => "manga", "quantity" => 10]);

    $sale = Sale::create([
        'item_id' => $item->id,
        'quantity' => 1,
        'sold_by' => 'Tester',
        'sale_date' => now(),
        'total_price' => 100,
        'payed_price' => 0,
    ]);

    $response = $this->post(route('payments.store'), [
        'sale_id' => $sale->id,
        'amount' => 25,
        'payment_date' => now()->toDateString(),
        'method' => 'cash',
    ]);

    $response->assertRedirect(route('payments.index'));
    $this->assertDatabaseHas('payments', ['sale_id' => $sale->id, 'amount' => 25]);

    $this->assertDatabaseHas('sales', ['id' => $sale->id, 'payed_price' => 25]);
});