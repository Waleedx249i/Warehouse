<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::paginate(15);
        return view('payments.index', compact('payments'));
    }

   public function create($sale_id)
{
    // جلب بيانات البيعة للتأكد من وجودها وعرض تفاصيلها في الواجهة
    $sale = \App\Models\Sale::findOrFail($sale_id);
    return view('payments.create', compact('sale'));
}

public function store(Request $request)
{
    $data = $request->validate([
        'sale_id'             => 'required|exists:sales,id',
        'amount'              => 'required|numeric|min:0.01',
        'payment_date'        => 'required|date',
        'method'              => 'required|in:cash,bank',
        'bank_transaction_id' => 'required_if:method,bank|nullable|digits:5',
        'notes'               => 'nullable|string',
    ]);

    \DB::transaction(function() use ($data) {
        // 1. إنشاء الدفعة
        Payment::create($data);

        // 2. تحديث إجمالي المدفوع في جدول المبيعات
        $sale = \App\Models\Sale::findOrFail($data['sale_id']);
        $sale->increment('payed_price', $data['amount']);
    });

    return redirect()->route('add_payment')->with('success', 'تم تسجيل الدفعة وتحديث حساب العميل');
}

    public function show(Payment $payment)
    {
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'nullable|date',
            'method' => 'nullable|string|max:255',
            'bank_transaction_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $payment->update($data);
        return redirect()->route('payments.index')->with('success', 'Payment updated');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted');
    }
}
