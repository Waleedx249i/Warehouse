<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Item;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('item')->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $items = Item::all();
        return view('sales.create', compact('items'));
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'item_id' => 'required|exists:items,id',
        'sold_by' => 'required|string|max:255',
        'quantity' => 'required|integer|min:1',
        'sale_date' => 'required|date',
        'total_price' => 'required|numeric|min:0',
        'payed_price' => 'nullable|numeric|min:0',
        'customer_name' => 'nullable|string|max:255',
        'notes' => 'nullable|string',
        // حقول الدفع
        'payment_method' => 'required|in:cash,bank',
        'bank_transaction_id' => 'required_if:payment_method,bank|nullable|digits:5',
    ]);

    return DB::transaction(function () use ($data) {
        $item = Item::findOrFail($data['item_id']);

        if ($item->quantity < $data['quantity']) {
            return back()->withErrors(['quantity' => 'الكمية المتاحة غير كافية'])->withInput();
        }

        // 1. تسجيل عملية البيع
        $sale = Sale::create($data);

        // 2. خصم المخزن
        $item->decrement('quantity', $data['quantity']);

        // 3. إذا وجد مبلغ مدفوع، سجله في جدول المدفوعات كدفعة أولية
        if ($data['payed_price'] > 0) {
            Payment::create([
                'sale_id' => $sale->id,
                'amount' => $data['payed_price'],
                'payment_date' => $data['sale_date'],
                'method' => $data['payment_method'],
                'bank_transaction_id' => $data['bank_transaction_id'],
                'notes' => 'دفعة أولية عند البيع',
            ]);
        }

        return redirect()->route('sales.index')->with('success', 'تم تسجيل البيع والدفعة بنجاح');
    });
}

    public function show(Sale $sale)
    {
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $items = Item::pluck('name','id');
        return view('sales.edit', compact('sale','items'));
    }

    public function update(Request $request, Sale $sale)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'sold_by' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'sale_date' => 'nullable|date',
            'total_price' => 'nullable|numeric',
            'payed_price' => 'nullable|numeric',
            'customer_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // revert old and apply new quantities
        $oldQty = $sale->quantity;
        $sale->update($data);
        $delta = $oldQty - $data['quantity']; // positive means we return stock
        $item = Item::find($data['item_id']);
        if ($item && $delta !== 0) {
            $item->increment('quantity', $delta);
        }

        return redirect()->route('sales.index')->with('success', 'Sale updated');
    }

    public function destroy(Sale $sale)
    {
        // return stock
        $item = $sale->item;
        if ($item) {
            $item->increment('quantity', $sale->quantity);
        }
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Sale deleted');
    }
    public function addPayment()
    {
        $sales = Sale::whereColumn('total_price', '>', 'payed_price')->get();
        return view('sales.add_payment', compact('sales'));
    }
}
