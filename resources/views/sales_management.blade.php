@extends('layouts.app')

@section('title', 'إدارة المبيعات')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f8f9fa; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .sales-container { max-width: 900px; margin: 4rem auto; padding: 0 1.5rem; }
    
    .page-header { text-align: center; margin-bottom: 3.5rem; }
    .page-header h1 { color: #1a202c; font-weight: 700; font-size: 2.2rem; }
    .page-header p { color: #6c757d; font-size: 1.1rem; }

    .menu-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
        gap: 2rem; 
    }

    .menu-card {
        background: #ffffff;
        padding: 3rem 2rem;
        border-radius: 25px;
        text-align: center;
        text-decoration: none;
        color: #333;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        border: 1px solid #edf2f7;
    }

    .menu-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(40, 167, 69, 0.15); /* ظل أخضر خفيف */
        border-color: #28a745;
    }

    /* أيقونة عملية بيع جديدة */
    .icon-new-sale { color: #28a745; background: #f0fff4; }
    /* أيقونة إضافة دفع */
    .icon-payment { color: #ffc107; background: #fffdf0; }

    .icon-wrapper {
        width: 110px;
        height: 110px;
        line-height: 110px;
        border-radius: 50%;
        margin: 0 auto 1.5rem;
        font-size: 3.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .menu-card h2 { font-size: 1.6rem; margin-bottom: 0.8rem; color: #1a202c; }
    .menu-card p { color: #718096; line-height: 1.6; }

    .back-nav { text-align: center; margin-top: 4rem; }
    .btn-return { color: #4a5568; text-decoration: none; font-weight: 600; font-size: 1rem; }
    .btn-return:hover { color: #28a745; }
</style>

<div class="sales-container">
    <div class="page-header">
        <h1>إدارة المبيعات</h1>
        <p>قم بإجراء المبيعات ومتابعة التحصيل المالي</p>
    </div>

    <div class="menu-grid">
        <a href="{{ route('sales.create') }}" class="menu-card">
            <div class="icon-wrapper icon-new-sale">
                <i class="fa-solid fa-cart-arrow-down"></i>
            </div>
            <h2>عملية بيع جديدة</h2>
            <p>إضافة فاتورة جديدة، خصم من المخزن، وطباعة التذكرة.</p>
        </a>

        <a href="{{ route('add_payment') }}" class="menu-card">
            <div class="icon-wrapper icon-payment">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <h2>إضافة دفع</h2>
            <p>تسجيل دفعة نقدية لعملية بيع سابقة أو تصفية حساب عميل.</p>
        </a>
    </div>

     <div class="back-nav">
        <a href="{{ url('/') }}" class="btn-return">
            <i class="fa-solid fa-house-chimney" style="margin-left: 8px;"></i> العودة للوحة التحكم الرئيسية
        </a>
    </div>
</div>
@endsection