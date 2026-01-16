<?php

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can create an item', function () {
    $response = $this->post(route('items.store'), [
        'name' => 'Test Item',
        'type' => 'manga',
        'quantity' => 5,
    ]);

    $response->assertRedirect(route('items.index'));
    $this->assertDatabaseHas('items', ['name' => 'Test Item']);
});
