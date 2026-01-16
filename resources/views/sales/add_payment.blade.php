@extends('layouts.app')

@section('title', 'إضافة دفع')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f4f7f6; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .main-container { max-width: 1000px; margin: 3rem auto; padding: 0 1rem; }
    
    .card { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: none; overflow: hidden; }
    .card-header { background: #fff; padding: 1.5rem; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
    .card-header h2 { margin: 0; color: #2c3e50; font-size: 1.3rem; display: flex; align-items: center; gap: 10px; }

    /* تنسيق الجدول */
    .custom-table { width: 100%; border-collapse: collapse; }
    .custom-table th { background: #f8f9fa; padding: 1.2rem 1rem; text-align: right; color: #718096; font-size: 0.9rem; border-bottom: 2px solid #edf2f7; }
    .custom-table td { padding: 1.2rem 1rem; border-bottom: 1px solid #edf2f7; font-size: 1rem; }
    
    .badge-debt { background: #fff5f5; color: #e53e3e; padding: 5px 12px; border-radius: 8px; font-weight: bold; border: 1px solid #feb2b2; }

    /* منطقة الأزرار السفلية */
    .bottom-navigation { 
        display: flex; 
        justify-content: center; 
        gap: 1.5rem; 
        margin-top: 2.5rem; 
        flex-wrap: wrap;
    }

    .btn-nav {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0.8rem 2rem;
        border-radius: 12px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        min-width: 180px;
        justify-content: center;
    }

    /* زر الرجوع للمبيعات */
    .btn-sales { background: #6c757d; color: white; box-shadow: 0 4px 10px rgba(108, 117, 125, 0.2); }
    .btn-sales:hover { background: #5a6268; color: white; transform: translateY(-3px); }

    /* زر الرجوع للرئيسية */
    .btn-home { background: #0366d6; color: white; box-shadow: 0 4px 10px rgba(3, 102, 214, 0.2); }
    .btn-home:hover { background: #0255b3; color: white; transform: translateY(-3px); }

    .btn-pay-action { 
        background: #28a745; color: white; padding: 7px 18px; border-radius: 8px; 
        text-decoration: none; font-size: 0.9rem; font-weight: bold; transition: 0.2s;
    }
    .btn-pay-action:hover { background: #218838; box-shadow: 0 3px 8px rgba(40, 167, 69, 0.3); }
</style>

<div class="main-container">
    
    <div class="bottom-navigation">
        <a href="{{ route('sales-management') }}" class="btn-nav btn-sales">
            <i class="fa-solid fa-circle-arrow-right"></i>
            <span>الرجوع للمبيعات</span>
        </a>

        <a href="{{ url('/') }}" class="btn-nav btn-home">
            <i class="fa-solid fa-house-user"></i>
            <span>القائمة الرئيسية</span>
        </a>
    </div>
    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-hand-holding-dollar" style="color: #ffc107;"></i> تحصيل المبالغ المتبقية</h2>
            <span style="font-size: 0.85rem; color: #718096; background: #f8f9fa; padding: 5px 12px; border-radius: 20px;">
                عدد الفواتير: {{ $sales->count() }}
            </span>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>العميل</th>
                        <th>التاريخ</th>
                        <th>إجمالي الفاتورة</th>
                        <th>المسدد</th>
                        <th>المتبقي</th>
                        <th style="text-align: center;">الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td><strong>{{ $sale->customer_name ?? 'عميل نقدي' }}</strong></td>
                        <td>{{ $sale->sale_date }}</td>
                        <td>{{ number_format($sale->total_price, 2) }}</td>
                        <td style="color: #28a745; font-weight: bold;">{{ number_format($sale->payed_price, 2) }}</td>
                        <td><span class="badge-debt">{{ number_format($sale->total_price - $sale->payed_price, 2) }}</span></td>
                        <td style="text-align: center;">
                            <a href="{{ route('payments.create_for_sale', $sale->id) }}" class="btn-pay-action">
    <i class="fa-solid fa-plus"></i> إضافة دفعة
</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 4rem; color: #a0aec0;">
                            <i class="fa-solid fa-circle-check" style="font-size: 3rem; display: block; margin-bottom: 1rem; color: #28a745; opacity: 0.5;"></i>
                            ممتاز! لا توجد مبالغ مستحقة حالياً
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


</div>
@endsection