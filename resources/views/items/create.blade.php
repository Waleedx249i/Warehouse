@extends('layouts.app')

@section('title', 'إضافة صنف جديد')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f0f2f5; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .main-container { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
    
    .create-card { 
        background: white; 
        border-radius: 12px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
        border: none; 
        overflow: hidden;
    }

    /* رأس الكرت بلون أخضر للإضافة */
    .card-header-create { 
        background: #28a745; 
        color: white; 
        padding: 1.2rem 1.5rem; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
    }
    .card-header-create h2 { margin: 0; font-size: 1.3rem; font-weight: 700; }
    .status-badge { background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; }

    .form-body { padding: 2rem; }

    /* تنسيق الحقول (سيطبق على ما بداخل _form) */
    .grid-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
    .input-group { margin-bottom: 1rem; }
    
    label { display: block; margin-bottom: 0.5rem; font-weight: 700; color: #1a202c; font-size: 0.9rem; }
    
    .form-control { 
        width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; 
        font-family: 'Tajawal', sans-serif; font-weight: 600; transition: 0.3s;
        background-color: #fdfdfd;
    }
    .form-control:focus { border-color: #28a745; outline: none; box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1); }

    /* الأزرار */
    .btn-save { 
        background: #28a745; color: white; border: none; padding: 0.8rem 2.5rem; 
        border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.3s; font-size: 1.1rem;
        display: flex; align-items: center; gap: 8px;
    }
    .btn-save:hover { background: #218838; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(40, 167, 69, 0.2); }

    .btn-back { 
        background: #718096; color: white; text-decoration: none; padding: 0.8rem 2rem; 
        border-radius: 8px; font-weight: 700; transition: 0.3s;
    }
    .btn-back:hover { background: #4a5568; }

    hr { border: 0; border-top: 1px solid #edf2f7; margin: 2rem 0; }
</style>

<div class="main-container">
    <div class="create-card">
        <div class="card-header-create">
            <h2><i class="fa-solid fa-folder-plus"></i> إضافة صنف جديد للمخزن</h2>
            <span class="status-badge">نموذج إدخال البيانات</span>
        </div>

        <form method="POST" action="{{ route('items.store') }}" class="form-body">
            @csrf
            
            @if ($errors->any())
                <div style="background: #fff5f5; color: #c53030; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #fed7d7;">
                    <ul style="margin: 0; padding-right: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="fields-wrapper">
                @include('items._form')
            </div>

            <hr>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; align-items: center;">
                <a href="{{ route('items.index') }}" class="btn-back">
                    <i class="fa-solid fa-xmark"></i> إلغاء
                </a>
                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-check"></i> حفظ الصنف الجديد
                </button>
            </div>
        </form>
    </div>

    <p style="text-align: center; margin-top: 1.5rem; color: #718096; font-size: 0.85rem;">
        <i class="fa-solid fa-circle-info"></i> تأكد من ملء الحقول المطلوبة (*) لضمان دقة جرد المخزن.
    </p>
</div>
@endsection