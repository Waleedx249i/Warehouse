@extends('layouts.app')

@section('title', 'تعديل صنف: ' . $item->name)

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f0f2f5; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .main-container { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
    
    .edit-card { 
        background: white; 
        border-radius: 12px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
        border: none; 
        overflow: hidden;
    }

    /* رأس الكرت بلون أزرق للتعديل */
    .card-header-edit { 
        background: #0056b3; 
        color: white; 
        padding: 1.2rem 1.5rem; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
    }
    .card-header-edit h2 { margin: 0; font-size: 1.3rem; font-weight: 700; }
    .item-id-badge { background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; }

    .form-body { padding: 2rem; }

    /* تنسيق الحقول داخل الـ _form */
    .grid-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
    .input-group { margin-bottom: 1rem; }
    label { display: block; margin-bottom: 0.5rem; font-weight: 700; color: #1a202c; font-size: 0.9rem; }
    
    .form-control { 
        width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; 
        font-family: 'Tajawal', sans-serif; font-weight: 600; transition: 0.3s;
    }
    .form-control:focus { border-color: #0056b3; outline: none; box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1); }

    /* الأزرار */
    .btn-update { 
        background: #0056b3; color: white; border: none; padding: 0.8rem 2.5rem; 
        border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.3s; font-size: 1.1rem;
    }
    .btn-update:hover { background: #004494; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

    .btn-cancel { 
        background: #718096; color: white; text-decoration: none; padding: 0.8rem 2rem; 
        border-radius: 8px; font-weight: 700; transition: 0.3s;
    }
    .btn-cancel:hover { background: #4a5568; }

    /* تنبيهات الخطأ */
    .error-text { color: #e53e3e; font-size: 0.8rem; margin-top: 4px; font-weight: bold; }
</style>

<div class="main-container">
    <div class="edit-card">
        <div class="card-header-edit">
            <h2><i class="fa-solid fa-pen-to-square"></i> تعديل بيانات الصنف</h2>
            <span class="item-id-badge">كود الصنف: #{{ $item->id }}</span>
        </div>

        <form method="POST" action="{{ route('items.update', $item) }}" class="form-body">
            @csrf
            @method('PUT')

            @include('items._form')

            <hr style="border:0; border-top: 1px solid #edf2f7; margin: 2rem 0;">

            <div style="display: flex; justify-content: flex-end; gap: 1rem; align-items: center;">
                <a href="{{ route('items.index') }}" class="btn-cancel">إلغاء</a>
                <button type="submit" class="btn-update">
                    <i class="fa-solid fa-save"></i> حفظ التغييرات
                </button>
            </div>
        </form>
    </div>
</div>
@endsection