@extends('layouts.app')

@section('title', 'تفاصيل الصنف: ' . $item->name)

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f4f7f6; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .show-container { max-width: 900px; margin: 3rem auto; padding: 0 1rem; }
    
    /* بطاقة التفاصيل الرئيسية */
    .detail-card { 
        background: white; 
        border-radius: 15px; 
        box-shadow: 0 8px 30px rgba(0,0,0,0.08); 
        border: none; 
        overflow: hidden;
    }
    
    .card-accent { height: 6px; background: linear-gradient(90deg, #0366d6, #28a745); }

    .card-header-custom { padding: 1.5rem; background: #fff; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
    .card-header-custom h1 { margin: 0; color: #1a202c; font-size: 1.6rem; font-weight: 700; }

    /* شبكة عرض البيانات */
    .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; padding: 2rem; }
    
    .info-box { 
        background: #f8fafc; 
        padding: 1.2rem; 
        border-radius: 12px; 
        border: 1px solid #edf2f7;
        transition: 0.3s;
    }
    .info-box:hover { border-color: #cbd5e0; transform: translateY(-2px); }
    
    .info-box i { font-size: 1.2rem; color: #4a5568; margin-left: 10px; }
    .label-text { display: block; font-size: 0.85rem; color: #718096; margin-bottom: 5px; font-weight: 600; }
    .value-text { font-size: 1.1rem; color: #2d3748; font-weight: 700; }

    /* صندوق الوصف (عرض كامل) */
    .description-box { grid-column: span 2; background: #fffaf0; border: 1px dashed #f6ad55; padding: 1.5rem; border-radius: 12px; }

    /* منطقة الأزرار */
    .footer-actions { 
        padding: 1.5rem; 
        background: #f8fafc; 
        border-top: 1px solid #eee; 
        display: flex; 
        justify-content: center; 
        gap: 1rem; 
    }

    .btn-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0.7rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        transition: 0.3s;
    }
    .btn-back { background: #e2e8f0; color: #4a5568; }
    .btn-back:hover { background: #cbd5e0; }
    
    .btn-edit { background: #0366d6; color: white; }
    .btn-edit:hover { background: #0255b3; box-shadow: 0 4px 12px rgba(3, 102, 214, 0.2); }

    /* شارة الكمية */
    .qty-badge {
        font-size: 1.3rem;
        color: #28a745;
        background: #f0fff4;
        padding: 5px 15px;
        border-radius: 10px;
        border: 1px solid #c6f6d5;
    }
</style>

<div class="show-container">
    <div class="detail-card">
        <div class="card-accent"></div>
        
        <div class="card-header-custom">
            <h1><i class="fa-solid fa-tag"></i> {{ $item->name }}</h1>
            <div class="qty-badge" title="الكمية المتوفرة">
                <small style="font-size: 0.7rem; color: #718096; display: block; line-height: 1;">الكمية</small>
                {{ $item->quantity }}
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <span class="label-text">نوع الصنف</span>
                <div class="value-text">
                    <i class="fa-solid fa-layer-group"></i> {{ $item->type ?? 'غير محدد' }}
                </div>
            </div>

            <div class="info-box">
                <span class="label-text">المقاس / الحجم</span>
                <div class="value-text">
                    <i class="fa-solid fa-ruler-combined"></i> {{ $item->size ?? 'N/A' }}
                </div>
            </div>

            <div class="info-box">
                <span class="label-text">رقم الصنف (ID)</span>
                <div class="value-text">
                    <i class="fa-solid fa-barcode"></i> #{{ $item->id }}
                </div>
            </div>

            <div class="info-box">
                <span class="label-text">تاريخ الإضافة</span>
                <div class="value-text">
                    <i class="fa-solid fa-calendar-check"></i> {{ $item->created_at->format('Y-m-d') }}
                </div>
            </div>

            <div class="description-box">
                <span class="label-text" style="color: #b7791f;"><i class="fa-solid fa-align-right"></i> وصف الصنف</span>
                <p class="value-text" style="margin: 0.5rem 0 0 0; font-weight: 500; line-height: 1.6; color: #744210;">
                    {{ $item->description ?: 'لا يوجد وصف مضاف لهذا الصنف حالياً.' }}
                </p>
            </div>
        </div>

        <div class="footer-actions">
            <a href="{{ route('items.index') }}" class="btn-nav btn-back">
                <i class="fa-solid fa-arrow-right"></i> العودة للقائمة
            </a>
            
            <a href="{{ route('items.edit', $item) }}" class="btn-nav btn-edit">
                <i class="fa-solid fa-pen"></i> تعديل البيانات
            </a>
        </div>
    </div>
</div>
@endsection