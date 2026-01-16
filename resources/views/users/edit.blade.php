@extends('layouts.app')

@section('title', 'تعديل بيانات المستخدم')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f8fafc; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .form-container { max-width: 600px; margin: 3rem auto; padding: 0 1rem; }
    
    .edit-card { 
        background: white; 
        border-radius: 15px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
        overflow: hidden; 
        border: none;
    }

    /* رأس الكرت بلون أصفر/برتقالي للتعديل */
    .card-header-edit { 
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); 
        color: white; 
        padding: 1.5rem; 
        text-align: center;
    }
    .card-header-edit h1 { margin: 0; font-size: 1.4rem; font-weight: 700; }
    .user-badge { 
        display: inline-block; 
        margin-top: 8px; 
        background: rgba(255,255,255,0.2); 
        padding: 2px 12px; 
        border-radius: 20px; 
        font-size: 0.8rem; 
    }

    .form-body { padding: 2rem; }

    /* تنسيق الحقول */
    .input-group { margin-bottom: 1.2rem; }
    label { display: block; margin-bottom: 0.4rem; font-weight: 700; color: #334155; font-size: 0.9rem; }
    
    .input-wrapper { position: relative; }
    .input-wrapper i { 
        position: absolute; 
        right: 12px; 
        top: 50%; 
        transform: translateY(-50%); 
        color: #94a3b8; 
    }

    .form-control { 
        width: 100%; 
        padding: 0.75rem 2.5rem 0.75rem 0.8rem; 
        border: 2px solid #e2e8f0; 
        border-radius: 10px; 
        font-family: 'Tajawal', sans-serif; 
        transition: 0.3s;
        background: #fff;
    }
    .form-control:focus { 
        border-color: #f59e0b; 
        outline: none; 
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1); 
    }

    /* تنبيه كلمة المرور */
    .password-hint { 
        background: #fffbeb; 
        border-right: 4px solid #f59e0b; 
        padding: 10px; 
        margin-top: 8px; 
        font-size: 0.8rem; 
        color: #92400e; 
        border-radius: 4px;
    }

    /* الأزرار */
    .btn-update { 
        width: 100%; 
        background: #f59e0b; 
        color: white; 
        border: none; 
        padding: 0.8rem; 
        border-radius: 10px; 
        font-weight: 700; 
        cursor: pointer; 
        transition: 0.3s; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        gap: 8px;
        font-size: 1rem;
    }
    .btn-update:hover { background: #d97706; transform: translateY(-1px); }

    .btn-cancel {
        display: block;
        text-align: center;
        margin-top: 1rem;
        color: #64748b;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
    }
</style>

<div class="form-container">
    <div class="edit-card">
        <div class="card-header-edit">
            <h1><i class="fa-solid fa-user-gear"></i> تعديل بيانات المستخدم</h1>
            <span class="user-badge">تحديث ملف: {{ $user->name }}</span>
        </div>

        <form action="{{ route('users.update', $user->id) }}" method="POST" class="form-body">
            @csrf
            @method('PUT')

            <div class="input-group">
                <label for="name">الاسم الكامل</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-id-card"></i>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                        class="form-control" placeholder="أدخل الاسم">
                </div>
                @error('name') <p style="color: #ef4444; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</p> @enderror
            </div>
             <div class="input-group">
                <label for="role">دور المستخدم *</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user-shield"></i>
                    <select name="role" id="role" required class="form-control">
                        <option value="" disabled selected>اختر دور المستخدم</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>مسؤول (Admin)</option>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>مستخدم عادي (User)</option>
                    </select>
                </div>
                @error('role') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="input-group">
                <label for="email">البريد الإلكتروني</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                        class="form-control" placeholder="email@example.com" style="direction: ltr; text-align: right;">
                </div>
                @error('email') <p style="color: #ef4444; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</p> @enderror
            </div>

            <div class="input-group">
                <label for="password">كلمة مرور جديدة (اختياري)</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-key"></i>
                    <input type="password" name="password" id="password"
                        class="form-control" placeholder="••••••••">
                </div>
                <div class="password-hint">
                    <i class="fa-solid fa-circle-info"></i> اترك الحقل فارغاً إذا كنت لا ترغب في تغيير كلمة المرور الحالية.
                </div>
                @error('password') <p style="color: #ef4444; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn-update">
                    <i class="fa-solid fa-save"></i> حفظ التحديثات
                </button>
                <a href="{{ route('users.index') }}" class="btn-cancel">
                    <i class="fa-solid fa-xmark"></i> إلغاء والتراجع
                </a>
            </div>
        </form>
    </div>
</div>
@endsection