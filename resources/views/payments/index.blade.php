@extends('layouts.app')

@section('title', 'سجل المدفوعات')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f8fafc; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .main-container { max-width: 1300px; margin: 1.5rem auto; padding: 0 1rem; }
    
    /* رأس الصفحة */
    .header-section { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 1.5rem; 
        background: white; 
        padding: 1.2rem 2rem; 
        border-radius: 15px; 
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        border-right: 6px solid #10b981; /* لون مالي أخضر */
    }
    .header-section h1 { font-size: 1.6rem; color: #1e293b; font-weight: 800; margin: 0; }

    /* الأزرار */
    .btn-add-payment { background: #10b981; color: white; padding: 0.7rem 1.5rem; border-radius: 10px; text-decoration: none; font-weight: bold; transition: 0.3s; display: flex; align-items: center; gap: 8px; }
    .btn-add-payment:hover { background: #059669; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2); }

    /* تنسيق الجدول */
    .table-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
    .modern-table { width: 100%; border-collapse: collapse; text-align: right; }
    .modern-table th { background: #f1f5f9; padding: 1.2rem 1rem; color: #475569; font-weight: 700; font-size: 0.95rem; border-bottom: 2px solid #e2e8f0; }
    .modern-table td { padding: 1.2rem 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #334155; }
    .modern-table tr:hover { background-color: #f0fdf4; transition: 0.2s; }

    /* شارات المبالغ والطرق */
    .amount-badge { font-weight: 800; color: #065f46; background: #d1fae5; padding: 6px 12px; border-radius: 8px; font-size: 1rem; }
    .method-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 700; display: inline-flex; align-items: center; gap: 5px; }
    .cash-style { background: #fff7ed; color: #9a3412; border: 1px solid #ffedd5; }
    .bank-style { background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe; }

    /* الأكشن */
    .action-btns { display: flex; gap: 10px; }
    .btn-edit { color: #64748b; background: #f1f5f9; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 8px; transition: 0.2s; text-decoration: none; }
    .btn-edit:hover { background: #1e293b; color: white; }
    .btn-del { color: #ef4444; background: #fee2e2; width: 38px; height: 38px; border: none; border-radius: 8px; cursor: pointer; transition: 0.2s; }
    .btn-del:hover { background: #ef4444; color: white; }

    .client-info { display: flex; flex-direction: column; }
    .client-name { font-weight: 700; color: #1e293b; }
    .sale-ref { font-size: 0.75rem; color: #94a3b8; }
</style>

<div class="main-container">
    
    <div class="header-section">
        <h1><i class="fa-solid fa-receipt"></i> سجل المقبوضات المالية</h1>
        <a href="{{ route('add_payment') }}" class="btn-add-payment">
            <i class="fa-solid fa-circle-plus"></i> تسجيل دفعة جديدة
        </a>
    </div>

    <div class="table-card">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width: 80px;">رقم السند</th>
                    <th>العميل / التفاصيل</th>
                    <th>المبلغ المحصل</th>
                    <th>تاريخ الدفع</th>
                    <th>طريقة التحصيل</th>
                    <th style="text-align: center;">التحكم</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td><span style="font-weight: bold; color: #94a3b8;">#{{ $p->id }}</span></td>
                    <td>
                        <div class="client-info">
                            <span class="client-name">{{ $p->sale->customer_name ?? 'عميل عام' }}</span>
                            <span class="sale-ref">رقم الفاتورة: #{{ $p->sale_id ?? '---' }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="amount-badge">{{ number_format($p->amount, 2) }} <small>ج.س</small></span>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: #475569;">
                            <i class="fa-regular fa-calendar-days" style="margin-left: 5px; color: #94a3b8;"></i>
                            {{ $p->payment_date }}
                        </div>
                    </td>
                    <td>
                        @if($p->method == 'cash')
                            <span class="method-badge cash-style">
                                <i class="fa-solid fa-money-bill-1-wave"></i> نقدي (كاش)
                            </span>
                        @else
                            <span class="method-badge bank-style">
                                <i class="fa-solid fa-mobile-screen-button"></i> تحويل بنكي (بنكك)
                            </span>
                            @if($p->bank_transaction_id)
                                <div style="font-size: 0.7rem; color: #3b82f6; margin-top: 4px; font-weight: bold;">
                                    مرجع: {{ $p->bank_transaction_id }}
                                </div>
                            @endif
                        @endif
                    </td>
                    <td>
                        <div class="action-btns" style="justify-content: center;">
                            <a href="{{ route('payments.edit', $p) }}" class="btn-edit" title="تعديل الدفعة">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            
                            <form method="POST" action="{{ route('payments.destroy', $p) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-del" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذا السند المالي؟ سيؤثر هذا على رصيد العميل.')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 4rem; color: #94a3b8;">
                        <i class="fa-solid fa-file-invoice-dollar" style="font-size: 3.5rem; display: block; margin-bottom: 1rem; opacity: 0.3;"></i>
                        لم يتم تسجيل أي عمليات دفع حتى الآن
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $payments->links() }}
    </div>

</div>

@endsection