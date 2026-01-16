@extends('layouts.app')

@section('title', 'إدارة المخزن')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f8f9fa; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .inventory-container { max-width: 900px; margin: 4rem auto; padding: 0 1.5rem; }
    
    .page-header { text-align: center; margin-bottom: 3.5rem; }
    .page-header h1 { color: #2c3e50; font-weight: 700; font-size: 2.2rem; }
    .page-header p { color: #6c757d; font-size: 1.1rem; }

    .menu-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
        gap: 2rem; 
    }

    .menu-card {
        background: #ffffff;
        padding: 3rem 2rem;
        border-radius: 20px;
        text-align: center;
        text-decoration: none;
        color: #333;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        border: 1px solid #edf2f7;
    }

    .menu-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }

    /* أيقونة إدارة الأصناف */
    .icon-manage { color: #0366d6; background: #eef6ff; }
    /* أيقونة إضافة صنف */
    .icon-add { color: #28a745; background: #f0fff4; }

    .icon-wrapper {
        width: 100px;
        height: 100px;
        line-height: 100px;
        border-radius: 50%;
        margin: 0 auto 1.5rem;
        font-size: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .menu-card h2 { font-size: 1.6rem; margin-bottom: 0.8rem; color: #1a202c; }
    .menu-card p { color: #718096; line-height: 1.6; }

    .back-nav { text-align: center; margin-top: 4rem; }
    .btn-return { color: #4a5568; text-decoration: none; font-weight: 600; font-size: 1rem; transition: 0.2s; }
    .btn-return:hover { color: #0366d6; }
</style>

<div class="inventory-container">
    <div class="page-header">
        <h1>إدارة المخزن</h1>
        <p>تحكم في منتجاتك وحدث الكميات بكل سهولة</p>
    </div>

    <div class="menu-grid">
        <a href="{{ route('items.index') }}" class="menu-card">
            <div class="icon-wrapper icon-manage">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <h2>إدارة الأصناف</h2>
            <p>اضافة اصناف جديدة او تعديل او حذف اصناف موجودة.</p>
        </a>

        <a href="{{ route('item-batches.create') }}" class="menu-card">
            <div class="icon-wrapper icon-add">
                <i class="fa-solid fa-cart-plus"></i>
            </div>
            <h2>إضافة للمخزن</h2>
            <p>زيادة كمية صنف موجود حاليا </p>
        </a>
    </div>

    <div class="back-nav">
        <a href="{{ url('/') }}" class="btn-return">
            <i class="fa-solid fa-house-chimney" style="margin-left: 8px;"></i> العودة للوحة التحكم الرئيسية
        </a>
    </div>
</div>
@endsection