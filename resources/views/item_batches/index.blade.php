@extends('layouts.app')

@section('title', 'سجل الدفعات الواردة')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f4f7f6; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .main-container { max-width: 1250px; margin: 1.5rem auto; padding: 0 1rem; }
    
    /* الهيدر */
    .page-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 1.2rem; 
        background: white; 
        padding: 1rem 1.5rem; 
        border-radius: 12px; 
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        border-right: 5px solid #6366f1; /* لون أرجواني لتمييز الدفعات */
    }
    .page-header h1 { font-size: 1.4rem; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 10px; }

    /* الأزرار */
    .btn-add { background: #6366f1; color: white; padding: 0.6rem 1.2rem; border-radius: 8px; text-decoration: none; font-weight: bold; transition: 0.3s; display: flex; align-items: center; gap: 8px; }
    .btn-add:hover { background: #4f46e5; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); }

    /* الجدول */
    .table-wrapper { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e2e8f0; }
    .batch-table { width: 100%; border-collapse: collapse; text-align: right; }
    .batch-table th { background: #f8fafc; padding: 1rem; color: #475569; font-weight: 700; border-bottom: 2px solid #f1f5f9; font-size: 0.9rem; }
    .batch-table td { padding: 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .batch-table tr:hover { background-color: #f5f3ff; transition: 0.2s; }

    /* تنسيق البيانات */
    .item-name { color: #1e293b; font-weight: 700; text-decoration: none; }
    .qty-text { color: #059669; font-weight: bold; background: #ecfdf5; padding: 4px 10px; border-radius: 6px; }
    .price-tag { color: #d97706; font-weight: bold; font-family: 'Courier New', monospace; }
    .date-badge { color: #64748b; font-size: 0.85rem; font-weight: 600; }

    /* الأكشن */
    .actions { display: flex; gap: 8px; justify-content: flex-start; }
    .edit-link { color: #6366f1; background: #eef2ff; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: bold; transition: 0.2s; }
    .edit-link:hover { background: #6366f1; color: white; }
    
    .delete-btn { color: #ef4444; background: #fef2f2; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-family: 'Tajawal'; font-size: 0.85rem; font-weight: bold; transition: 0.2s; }
    .delete-btn:hover { background: #ef4444; color: white; }
</style>

<div class="main-container">
    
    <div class="page-header">
        <h1><i class="fa-solid fa-truck-ramp-box"></i> سجل دفعات التوريد</h1>
        <a href="{{ route('item-batches.create') }}" class="btn-add">
            <i class="fa-solid fa-plus-circle"></i> إضافة دفعة واردة
        </a>
    </div>

    <div class="table-wrapper">
        <table class="batch-table">
            <thead>
                <tr>
                    <th style="width: 60px;">#</th>
                    <th>الصنف</th>
                    <th>الكمية الواردة</th>
                    <th>سعر الوحدة</th>
                    <th>تاريخ التوريد</th>
                    <th>إجراءات التحكم</th>
                </tr>
            </thead>
            <tbody>
                @forelse($batches as $batch)
                <tr>
                    <td><span style="color: #94a3b8;">{{ $batch->id }}</span></td>
                    <td>
                        <div class="item-name">
                            <i class="fa-solid fa-box" style="color: #94a3b8; margin-left: 5px;"></i>
                            {{ $batch->item->name ?? 'صنف غير معروف' }}
                        </div>
                    </td>
                    <td><span class="qty-text">+ {{ $batch->quantity }}</span></td>
                    <td><span class="price-tag">{{ number_format($batch->price, 2) }}</span> <small>ج.س</small></td>
                    <td>
                        <span class="date-badge">
                            <i class="fa-regular fa-calendar-check" style="margin-left: 5px;"></i>
                            {{ $batch->date }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('item-batches.edit', $batch) }}" class="edit-link">
                                <i class="fa-solid fa-pen-to-square"></i> تعديل
                            </a>
                            
                            <form method="POST" action="{{ route('item-batches.destroy', $batch) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn" onclick="return confirm('هل تريد حذف هذه الدفعة؟ سيؤثر هذا على إجمالي المخزن.')">
                                    <i class="fa-solid fa-trash-can"></i> حذف
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 4rem; color: #94a3b8;">
                        <i class="fa-solid fa-inbox" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
                        لا توجد دفعات مسجلة حالياً
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $batches->links() }}
    </div>

</div>
@endsection