<?php

use App\Models\Item;
use App\Models\ItemBatch;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('adds a batch and increments item quantity', function () {
    $item = Item::create(['name' => 'Batch Item', 'type' => 'manga', 'quantity' => 0]);

    $response = $this->post(route('item-batches.store'), [
        'item_id' => $item->id,
        'intered_by' => 'Admin',
        'quantity' => 10,
        'price' => 100,
    ]);

    $response->assertRedirect(route('item-batches.index'));
    $this->assertDatabaseHas('item_batches', ['item_id' => $item->id, 'quantity' => 10]);
    $this->assertDatabaseHas('items', ['id' => $item->id, 'quantity' => 10]);
});
