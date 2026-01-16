@extends('layouts.app')

@section('title', 'سجل المبيعات')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f4f7f6; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .main-container { max-width: 1400px; margin: 1.5rem auto; padding: 0 1rem; }
    
    /* الهيدر */
    .page-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 1.5rem; 
        background: white; 
        padding: 1rem 1.5rem; 
        border-radius: 12px; 
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        border-right: 5px solid #28a745;
    }
    .page-header h1 { font-size: 1.5rem; color: #2d3748; margin: 0; display: flex; align-items: center; gap: 10px; }

    /* الأزرار */
    .btn-create-sale { background: #28a745; color: white; padding: 0.6rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: bold; transition: 0.3s; display: flex; align-items: center; gap: 8px; }
    .btn-create-sale:hover { background: #218838; box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2); }

    /* الجدول الاستعراضي */
    .table-card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e2e8f0; }
    .sales-table { width: 100%; border-collapse: collapse; text-align: right; }
    .sales-table th { background: #f8f9fa; padding: 1rem; color: #4a5568; font-weight: 700; border-bottom: 2px solid #edf2f7; font-size: 0.9rem; }
    .sales-table td { padding: 1rem; border-bottom: 1px solid #edf2f7; vertical-align: middle; }
    .sales-table tr:hover { background-color: #f9fff9; transition: 0.2s; }

    /* شارات الحالة المالية */
    .badge { padding: 4px 10px; border-radius: 6px; font-weight: bold; font-size: 0.8rem; display: inline-block; }
    .status-paid { background: #d1fae5; color: #065f46; } /* مسدد بالكامل */
    .status-partial { background: #fef3c7; color: #92400e; } /* مسدد جزئياً */
    .status-unpaid { background: #fee2e2; color: #b91c1c; } /* لم يسدد */

    /* أزرار التحكم */
    .action-icons { display: flex; gap: 8px; justify-content: flex-end; }
    .btn-action { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 6px; transition: 0.2s; text-decoration: none; font-size: 0.85rem; }
    .btn-edit { color: #0366d6; background: #eef6ff; }
    .btn-edit:hover { background: #0366d6; color: white; }
    .btn-delete { color: #e53e3e; background: #fff5f5; border: none; cursor: pointer; }
    .btn-delete:hover { background: #e53e3e; color: white; }
    
    .price-text { font-family: 'monospace'; font-weight: bold; }
</style>

<div class="main-container">
    
    <div class="page-header">
        <h1><i class="fa-solid fa-cart-shopping"></i> إدارة عمليات البيع</h1>
        <a href="{{ route('sales.create') }}" class="btn-create-sale">
            <i class="fa-solid fa-plus-circle"></i> تسجيل فاتورة بيع
        </a>
    </div>

    <div class="table-card">
        <table class="sales-table">
            <thead>
                <tr>
                    <th style="width: 60px;">#</th>
                    <th>العميل / الصنف</th>
                    <th>الكمية</th>
                    <th>إجمالي الفاتورة</th>
                    <th>المدفوع</th>
                    <th>المتبقي</th>
                    <th>حالة السداد</th>
                    <th>البائع</th>
                    <th>التاريخ</th>
                    <th style="text-align: center;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
         @foreach($sales as $sale)
    @php
        $remaining = $sale->total_price - $sale->payed_price;
    @endphp
    <tr>
        <td><span style="color: #94a3b8;">{{ $sale->id }}</span></td>
        
        <td>
            <div style="font-weight: 700; color: #1e293b; font-size: 1rem;">
                <i class="fa-solid fa-user-tie" style="margin-left: 5px; color: #64748b;"></i>
                {{ $sale->customer_name }} </div>
            <div style="font-size: 0.85rem; color: #4b5563; margin-top: 3px;">
                <i class="fa-solid fa-tag" style="margin-left: 5px; color: #9ca3af;"></i>
                {{ $sale->item->name ?? '—' }} 
            </div>
        </td>

        <td>
            <div style="background: #f0fdf4; padding: 6px 12px; border-radius: 8px; border: 1px solid #dcfce7;">
                <span style="font-weight: 800; color: #166534; font-size: 1rem;">
                    {{ $sale->quantity }} {{ $sale->item->type ?? '' }} {{ $sale->item->name ?? '' }} {{ $sale->item->size ?? '' }} </span>
            </div>
        </td>

        <td><span class="price-text">{{ number_format($sale->total_price, 2) }}</span></td>
        
        <td><span class="price-text text-green-600">{{ number_format($sale->payed_price, 2) }}</span></td>
        <td><span class="price-text {{ $remaining > 0 ? 'text-red-600' : '' }}">{{ number_format($remaining, 2) }}</span></td>
        
        <td>
            @if($remaining <= 0)
                <span class="badge status-paid">خالص</span>
            @elseif($sale->payed_price > 0)
                <span class="badge status-partial">جزئي</span>
            @else
                <span class="badge status-unpaid">دين</span>
            @endif
        </td>
        <td>{{ $sale->sold_by }}</td>
        <td><span style="font-size: 0.85rem;">{{ $sale->sale_date }}</span></td>
        <td>
            <div class="action-icons">
                <a href="{{ route('sales.edit', $sale) }}" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i></a>
                <form method="POST" action="{{ route('sales.destroy', $sale) }}" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-action btn-delete" onclick="return confirm('حذف الفاتورة؟')"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </td>
    </tr>
@endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $sales->links() }}
    </div>

</div>
@endsection