@extends('layouts.app')

@section('title', 'مركز التقارير')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f0f2f5; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .reports-container { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
    
    .page-title { text-align: center; margin-bottom: 3rem; }
    .page-title h1 { color: #1e293b; font-size: 2rem; font-weight: 800; }
    .page-title p { color: #64748b; font-size: 1.1rem; margin-top: 10px; }

    /* تعديل الشبكة لعرض 3 كروت في الصف */
    .reports-grid { 
        display: grid; 
        grid-template-columns: repeat(3, 1fr); 
        gap: 1.5rem; 
    }

    /* استجابة الشاشات الصغيرة */
    @media (max-width: 1024px) {
        .reports-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .reports-grid { grid-template-columns: 1fr; }
    }

    .report-card {
        background: white;
        border-radius: 24px;
        padding: 2rem 1.5rem;
        text-align: center;
        transition: all 0.4s ease;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 10px 20px rgba(0,0,0,0.03);
    }

    .report-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }

    .icon-box {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        margin-bottom: 1.2rem;
        transition: 0.3s;
    }

    .inventory-card .icon-box { background: #eff6ff; color: #3b82f6; }
    .inventory-card:hover { border-bottom: 6px solid #3b82f6; }
    .inventory-card:hover .icon-box { background: #3b82f6; color: white; }

    .customers-card .icon-box { background: #ecfdf5; color: #10b981; }
    .customers-card:hover { border-bottom: 6px solid #10b981; }
    .customers-card:hover .icon-box { background: #10b981; color: white; }

    /* كرت التذاكر بلون مختلف للتمييز */
    .vouchers-card .icon-box { background: #fff7ed; color: #f59e0b; }
    .vouchers-card:hover { border-bottom: 6px solid #f59e0b; }
    .vouchers-card:hover .icon-box { background: #f59e0b; color: white; }

    .report-card h2 { color: #1e293b; font-size: 1.3rem; margin-bottom: 0.8rem; font-weight: 700; }
    .report-card p { color: #64748b; font-size: 0.9rem; line-height: 1.5; flex-grow: 1; }

    .btn-view {
        margin-top: 1.2rem;
        padding: 6px 18px;
        border-radius: 50px;
        background: #f1f5f9;
        color: #475569;
        font-weight: 700;
        font-size: 0.8rem;
        transition: 0.3s;
    }
    .report-card:hover .btn-view { background: #1e293b; color: white; }

    .back-nav { text-align: center; margin-top: 3rem; }
    .btn-return { color: #4a5568; text-decoration: none; font-weight: 600; font-size: 1rem; }
    .btn-return:hover { color: #2563eb; }
</style>

<div class="reports-container">
    <div class="page-title">
        <h1><i class="fa-solid fa-chart-pie ml-3 text-indigo-600"></i>مركز التقارير والتحليلات</h1>
        <p>اختر نوع التقرير الذي ترغب في استخراجه أو معاينته</p>
    </div>

    <div class="reports-grid">
        <a href="{{ route('reports.inventory') }}" class="report-card inventory-card">
            <div class="icon-box">
                <i class="fa-solid fa-warehouse"></i>
            </div>
            <h2>تقرير المخزن</h2>
            <p>عرض جرد الأصناف، الكميات المتوفرة، قيمة المخزون الحالية، وتنبيهات النواقص.</p>
            <div class="btn-view">فتح التقرير <i class="fa-solid fa-chevron-left mr-2"></i></div>
        </a>

        <a href="{{ route('reports.customers') }}" class="report-card customers-card">
            <div class="icon-box">
                <i class="fa-solid fa-users-viewfinder"></i>
            </div>
            <h2>تقرير العملاء</h2>
            <p>كشف حساب العملاء، المديونيات المعلقة، سجل المدفوعات، والأكثر شراءً.</p>
            <div class="btn-view">فتح التقرير <i class="fa-solid fa-chevron-left mr-2"></i></div>
        </a>

        <a href="{{ route('vouchers.index') }}" class="report-card vouchers-card">
            <div class="icon-box">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <h2>تقرير التذاكر</h2>
            <p>عرض سجل تذاكر المخزن، التذاكر الصادرة، والتفاصيل المرتبطة بها.</p>
            <div class="btn-view">فتح التقرير <i class="fa-solid fa-chevron-left mr-2"></i></div>
        </a>
    </div>

    <div class="back-nav">
        <a href="{{ url('/') }}" class="btn-return">
            <i class="fa-solid fa-house-chimney" style="margin-left: 8px;"></i> العودة للوحة التحكم الرئيسية
        </a>
    </div>
</div>
@endsection