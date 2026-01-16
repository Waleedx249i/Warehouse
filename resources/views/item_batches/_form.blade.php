<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .grid-container { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.2rem; }
    .full-width { grid-column: span 3; }
    label { display: block; margin-bottom: 0.4rem; font-weight: 700; color: #1e293b; font-size: 0.9rem; }
    .form-input { 
        width: 100%; padding: 0.7rem; border: 2px solid #e2e8f0; border-radius: 8px; 
        font-family: 'Tajawal', sans-serif; font-weight: 600; transition: 0.3s;
    }
    .form-input:focus { border-color: #6366f1; outline: none; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1); }
    .bg-focus { background-color: #f8fafc; }
    .price-input { border-color: #fbbf24; background-color: #fffbeb; }
    .qty-input { border-color: #10b981; background-color: #ecfdf5; }
</style>

@csrf
<div class="grid-container">
    <div>
        <label><i class="fa-solid fa-box-open text-indigo-600"></i> الصنف *</label>
       <select name="item_id" class="form-input bg-focus" required>
    <option value="" disabled selected>اختر الصنف</option>
    @foreach($items as $item)
        <option value="{{ $item->id }}" {{ (old('item_id', $batch->item_id ?? '') == $item->id) ? 'selected' : '' }}>
            {{ $item->name }} | {{ $item->type }} | {{ $item->size }}
        </option>
    @endforeach
</select>
    </div>

    <div>
        <label><i class="fa-solid fa-user-edit text-indigo-600"></i> أدخل بواسطة *</label>
        <input type="text" name="intered_by" value="{{ old('intered_by', $batch->intered_by ?? Auth::user()->name) }}" class="form-input" required>
    </div>

    <div>
        <label><i class="fa-solid fa-calendar-day text-indigo-600"></i> التاريخ *</label>
        <input type="date" name="date" value="{{ old('date', $batch->date ?? date('Y-m-d')) }}" class="form-input" required>
    </div>

    <div>
        <label><i class="fa-solid fa-layer-group text-emerald-600"></i> الكمية الواردة *</label>
        <input type="number" name="quantity" value="{{ old('quantity', $batch->quantity ?? '') }}" class="form-input qty-input" placeholder="0" required>
    </div>

    <div>
        <label><i class="fa-solid fa-money-bill-wave text-amber-600"></i> سعر الوحدة (شراء) *</label>
        <input type="text" name="price" value="{{ old('price', $batch->price ?? '') }}" class="form-input price-input" placeholder="0.00" required>
    </div>

    <div class="flex items-end">
        <p class="text-xs text-gray-500 pb-2">يرجى التأكد من دقة البيانات المالية قبل الحفظ.</p>
    </div>

    <div class="full-width">
        <label><i class="fa-solid fa-comment-dots text-indigo-600"></i> ملاحظات إضافية</label>
        <textarea name="notes" class="form-input" rows="2" placeholder="أدخل أي ملاحظات تخص هذه الدفعة...">{{ old('notes', $batch->notes ?? '') }}</textarea>
    </div>
</div>

<div class="flex justify-end gap-3 mt-6 pt-4 border-t">
    <a href="{{ route('item-batches.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300 transition">إلغاء</a>
    <button type="submit" class="px-8 py-2 bg-indigo-600 text-white rounded-lg font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
        <i class="fa-solid fa-save ml-1"></i> حفظ البيانات
    </button>
</div>