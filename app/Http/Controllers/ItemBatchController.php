<?php

namespace App\Http\Controllers;

use App\Models\ItemBatch;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemBatchController extends Controller
{
    public function index()
    {
        $batches = ItemBatch::with('item')->paginate(15);
        return view('item_batches.index', compact('batches'));
    }

    public function create()
    {
        $items = Item::all();
        return view('item_batches.create', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'intered_by' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'date' => 'nullable|date',
            'notes' => 'nullable|string',
            'price' => 'nullable|numeric',
        ]);

        $batch = ItemBatch::create($data);

        // Update item quantity
        $item = Item::find($data['item_id']);
        if ($item) {
            $item->increment('quantity', $data['quantity']);
        }

        return redirect()->route('item-batches.index')->with('success', 'Batch added');
    }

    public function show(ItemBatch $item_batch)
    {
        return view('item_batches.show', ['batch' => $item_batch->load('item')]);
    }

    public function edit(ItemBatch $item_batch)
    {
        $items = Item::pluck('name','id');
        return view('item_batches.edit', compact('item_batch','items'));
    }

    public function update(Request $request, ItemBatch $item_batch)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'intered_by' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'date' => 'nullable|date',
            'notes' => 'nullable|string',
            'price' => 'nullable|numeric',
        ]);

        // adjust item quantity delta
        $oldQty = $item_batch->quantity;
        $item_batch->update($data);
        $delta = $data['quantity'] - $oldQty;
        $item = Item::find($data['item_id']);
        if ($item && $delta !== 0) {
            $item->increment('quantity', $delta);
        }

        return redirect()->route('item-batches.index')->with('success', 'Batch updated');
    }

    public function destroy(ItemBatch $item_batch)
    {
        // reduce item quantity
        $item = $item_batch->item;
        if ($item) {
            $item->decrement('quantity', $item_batch->quantity);
        }
        $item_batch->delete();
        return redirect()->route('item-batches.index')->with('success', 'Batch deleted');
    }
}
