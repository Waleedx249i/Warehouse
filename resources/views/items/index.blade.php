@extends('layouts.app')

@section('title', 'قائمة الأصناف')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f4f7f6; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .main-container { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
    
    /* رأس الصفحة */
    .page-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 1.5rem; 
        background: white; 
        padding: 1rem 1.5rem; 
        border-radius: 12px; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        border-right: 5px solid #0366d6;
    }
    .page-header h1 { font-size: 1.5rem; color: #2d3748; margin: 0; display: flex; align-items: center; gap: 10px; }

    /* أزرار الإجراءات */
    .btn-create { background: #0366d6; color: white; padding: 0.6rem 1.2rem; border-radius: 8px; text-decoration: none; font-weight: bold; transition: 0.3s; display: flex; align-items: center; gap: 8px; }
    .btn-create:hover { background: #0255b3; box-shadow: 0 4px 12px rgba(3, 102, 214, 0.2); }

    /* الجدول */
    .table-card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e2e8f0; }
    .custom-table { width: 100%; border-collapse: collapse; text-align: right; }
    .custom-table th { background: #f8f9fa; padding: 1rem; color: #4a5568; font-weight: 700; border-bottom: 2px solid #edf2f7; font-size: 0.9rem; }
    .custom-table td { padding: 1rem; border-bottom: 1px solid #edf2f7; vertical-align: middle; color: #2d3748; }
    
    /* تمييز الصفوف عند التحويم */
    .custom-table tr:hover { background-color: #f0f7ff; transition: 0.2s; }

    /* شارات الكمية */
    .badge-qty { padding: 4px 10px; border-radius: 6px; font-weight: bold; font-size: 0.85rem; }
    .qty-safe { background: #f0fff4; color: #2f855a; border: 1px solid #c6f6d5; }
    .qty-low { background: #fff5f5; color: #c53030; border: 1px solid #fed7d7; }

    /* أزرار التحكم داخل الجدول */
    .action-icons { display: flex; gap: 10px; }
    .btn-edit { color: #0366d6; background: #eef6ff; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 6px; transition: 0.2s; }
    .btn-edit:hover { background: #0366d6; color: white; }
    
    .btn-delete { color: #e53e3e; background: #fff5f5; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 6px; border: none; cursor: pointer; transition: 0.2s; }
    .btn-delete:hover { background: #e53e3e; color: white; }

    /* التنقل السفلي */
    .nav-buttons { display: flex; justify-content: center; gap: 1rem; margin-top: 2rem; }
    .btn-secondary { background: #718096; color: white; padding: 0.7rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
</style>

<div class="main-container">
      <div class="nav-buttons">
        <a href="{{ route('inventory') }}" class="btn-secondary">
            <i class="fa-solid fa-warehouse"></i> العودة للمخزن
        </a>
        <a href="{{ url('/') }}" class="btn-secondary" style="background: #2d3748;">
            <i class="fa-solid fa-house"></i> الرئيسية
        </a>
    </div>
    
    <div class="page-header">
        <h1><i class="fa-solid fa-boxes-stacked"></i> إدارة أصناف المخزن</h1>
        <a href="{{ route('items.create') }}" class="btn-create">
            <i class="fa-solid fa-plus-circle"></i> إنشاء صنف جديد
        </a>
    </div>

    <div class="table-card">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 80px;">الكود (#)</th>
                    <th>اسم الصنف</th>
                    <th>الحجم / القياس</th>
                    <th>الكمية المتوفرة</th>
                    <th style="text-align: center;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td><span style="color: #718096; font-weight: bold;">{{ $item->id }}</span></td>
                    <td>
                        <a href="{{ route('items.show', $item) }}" style="text-decoration: none; color: #0366d6; font-weight: 700;">
                            {{ $item->name }} 
                        </a>
                        <span class="">( {{ $item->description }} ) </span>
                    </td>
                    <td><span style="background: #edf2f7; padding: 3px 8px; border-radius: 4px; font-size: 0.9rem;">{{ $item->size ?? 'N/A' }}</span></td>
                    <td>
                        <span class="badge-qty {{ $item->quantity > 5 ? 'qty-safe' : 'qty-low' }}">
                            {{ $item->quantity }} | {{ $item->type ?? '—' }}
                        </span>
                    </td>
                    <td>
                        <div class="action-icons" style="justify-content: center;">
                            <a href="{{ route('items.edit', $item) }}" class="btn-edit" title="تعديل">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            
                            <form method="POST" action="{{ route('items.destroy', $item) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذا الصنف نهائياً؟')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 3rem; color: #a0aec0;">
                        <i class="fa-solid fa-box-open" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <p>لا توجد أصناف مسجلة حالياً</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $items->links() }}
    </div>

  

</div>
@endsection