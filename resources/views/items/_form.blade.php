<div class="grid-row">
    <div class="input-group">
        <label><i class="fa-solid fa-tag"></i> اسم الصنف *</label>
        <input type="text" name="name" value="{{ old('name', $item->name ?? '') }}" class="form-control" placeholder="أدخل اسم الصنف" required>
        @error('name') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="input-group">
        <label><i class="fa-solid fa-layer-group"></i> التمييز *</label>
        <input type="text" name="type" value="{{ old('type', $item->type ?? '') }}" class="form-control" placeholder="كرتونة , جوال , باكيت " required>
        @error('type') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="input-group">
        <label><i class="fa-solid fa-ruler-combined"></i> المقاس / الحجم *</label>
        <input type="text" name="size" value="{{ old('size', $item->size ?? '') }}" class="form-control" placeholder="أدخل المقاس" required>
        @error('size') <span class="error-text">{{ $message }}</span> @enderror
    </div>
</div>

<div class="grid-row">
    <div class="input-group">
        <label><i class="fa-solid fa-boxes-stacked"></i> الكمية الحالية *</label>
        <input type="number" name="quantity" value="{{ old('quantity', $item->quantity ?? '') }}" class="form-control" style="background: #f0fff4; border-color: #68d391;" required>
        @error('quantity') <span class="error-text">{{ $message }}</span> @enderror
    </div>

    <div class="input-group" style="grid-column: span 2;">
        <label><i class="fa-solid fa-align-right"></i> الوصف / ملاحظات إضافية</label>
        <input type="text" name="description" value="{{ old('description', $item->description ?? '') }}" class="form-control" placeholder="أدخل أي ملاحظات تخص الصنف">
    </div>
</div>