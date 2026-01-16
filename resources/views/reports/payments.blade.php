@extends('layouts.app')

@section('title', 'كشف حساب: ' . $sale->customer_name)

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --primary: #4f46e5;
        --success: #059669;
        --danger: #dc2626;
    }
    body { background-color: #f1f5f9; font-family: 'Tajawal', sans-serif; }
    
    /* تنسيقات خاصة بالطباعة فقط */
    @media print {
        /* إخفاء الأزرار، التولبار، وأي عنصر يحمل كلاس no-print */
        .no-print, .btn, button, .back-link, .print-btn { 
            display: none !important; 
        }
        
        /* ضبط الصفحة لتملأ الورقة */
        body { background-color: white !important; padding: 0 !important; margin: 0 !important; }
        .container { max-width: 100% !important; width: 100% !important; padding: 0 !important; }
        .stat-card, .table-container { 
            border: 1px solid #ddd !important; 
            box-shadow: none !important; 
            border-radius: 0 !important; 
        }
        
        /* إظهار الألوان في الطباعة (للمتصفحات المتوافقة) */
        .stat-card { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }

    .method-badge { padding: 5px 12px; border-radius: 50px; font-weight: 900; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 5px; }
    .cash-bg { background-color: #fef3c7; color: #92400e; border: 1px solid #f59e0b; }
    .bank-bg { background-color: #e0e7ff; color: #3730a3; border: 1px solid #6366f1; }
    
    @media (min-width: 1024px) {
        .main-grid { display: grid; grid-template-columns: 1fr 350px; gap: 1.5rem; align-items: start; }
    }
</style>

<div class="container mx-auto px-4 py-4">
    <div class="flex justify-between items-center mb-6 no-print">
        <div class="flex items-center gap-4">
            <a href="{{ route('reports.customers') }}" class="bg-white hover:bg-gray-50 text-gray-900 w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm border border-gray-200 transition">
                <i class="fa fa-arrow-right text-xl"></i>
            </a>
            <div>
                <h1 class="text-3xl font-black text-gray-900">كشف عمليات العميل</h1>
                <p class="text-sm text-gray-500 font-bold italic">الموظف: {{ $sale->sold_by }}</p>
            </div>
        </div>
        <button onclick="window.print()" class="bg-gray-900 text-white px-8 py-3 rounded-2xl font-black shadow-lg hover:bg-black transition flex items-center gap-3">
            <i class="fa fa-print text-lg"></i> طباعة الكشف
        </button>
    </div>

    <div class="hidden print:block text-center mb-8 border-b-2 pb-4">
        <h1 class="text-2xl font-black">إيصال مبيعات ودفعات</h1>
        <p class="text-sm">تاريخ التقرير: {{ date('Y-m-d H:i') }}</p>
    </div>

    <div class="main-grid">
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-3xl border-2 border-indigo-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-2 h-full bg-indigo-600 no-print"></div>
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-indigo-600 font-black text-xs uppercase mb-1">المنتج / الصنف</p>
                        <h2 class="text-4xl font-black text-gray-900">{{ $sale->item->name ?? 'صنف غير محدد' }}</h2>
                    </div>
                    <div class="text-left">
                        <p class="text-gray-400 text-xs font-bold uppercase">الكمية</p>
                        <p class="text-3xl font-black text-indigo-600">{{ $sale->quantity }} | {{ $sale->item->type ?? 'قطعة' }} | {{ $sale->item->size ?? 'N/A' }} </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden border-2 border-gray-100 shadow-sm">
                <table class="w-full text-right">
                    <thead>
                        <tr class="bg-gray-100 text-gray-500 font-black text-xs uppercase">
                            <th class="px-6 py-4">رقم الحركة</th>
                            <th class="px-6 py-4">المبلغ</th>
                            <th class="px-6 py-4">الطريقة</th>
                            <th class="px-6 py-4">رقم العملية</th>
                            <th class="px-6 py-4">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($sale->payments as $payment)
                        <tr>
                            <td class="px-6 py-4 font-mono text-xs text-gray-400">#{{ $payment->id }}</td>
                            <td class="px-6 py-4 font-black text-emerald-600 text-xl">{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-6 py-4">
                                @if($payment->method == 'bank')
                                    <span class="method-badge bank-bg">بنكك</span>
                                @else
                                    <span class="method-badge cash-bg">كاش</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-black text-indigo-700">{{ $payment->bank_transaction_id ?? '---' }}</td>
                            <td class="px-6 py-4 text-gray-500 text-sm font-bold">{{ $payment->payment_date }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white p-6 rounded-3xl border-2 border-indigo-500">
                <p class="text-[10px] font-black text-gray-400 uppercase">اسم العميل</p>
                <h3 class="text-xl font-black text-indigo-900">{{ $sale->customer_name }}</h3>
            </div>

            <div class="bg-emerald-600 p-6 rounded-3xl text-white shadow-lg shadow-emerald-100">
                <p class="text-xs font-bold opacity-80 uppercase">إجمالي المحصل</p>
                <h3 class="text-3xl font-black">{{ number_format($sale->payed_price, 2) }}</h3>
            </div>

            <div class="bg-white p-6 rounded-3xl border-4 {{ ($sale->total_price - $sale->payed_price) > 0 ? 'border-red-500' : 'border-emerald-500' }}">
                <p class="text-xs font-black text-gray-400 uppercase">المبلغ المتبقي</p>
                <h3 class="text-4xl font-black {{ ($sale->total_price - $sale->payed_price) > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                    {{ number_format($sale->total_price - $sale->payed_price, 2) }}
                </h3>
            </div>

            <div class="no-print p-4 bg-amber-50 border-2 border-amber-200 rounded-3xl text-center">
                <button onclick="window.print()" class="w-full bg-amber-500 text-white font-black py-3 rounded-xl shadow-md">
                    <i class="fa fa-download ml-2"></i> حفظ كـ PDF
                </button>
            </div>
        </div>
    </div>
</div>
@endsection