@extends('layouts.app')

@section('title', 'إضافة مستخدم جديد')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f3f4f6; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .form-container { max-width: 650px; margin: 3rem auto; padding: 0 1rem; }
    
    .user-card { 
        background: white; 
        border-radius: 15px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
        overflow: hidden; 
        border: none;
    }

    /* رأس الكرت */
    .card-header-user { 
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); 
        color: white; 
        padding: 1.5rem; 
        text-align: center;
    }
    .card-header-user h1 { margin: 0; font-size: 1.4rem; font-weight: 700; }
    .card-header-user p { margin: 5px 0 0; opacity: 0.8; font-size: 0.9rem; }

    .form-body { padding: 2rem; }

    /* تنسيق الحقول */
    .input-group { margin-bottom: 1.2rem; }
    label { display: block; margin-bottom: 0.4rem; font-weight: 700; color: #374151; font-size: 0.9rem; }
    
    .input-wrapper { position: relative; }
    .input-wrapper i { 
        position: absolute; 
        right: 12px; 
        top: 50%; 
        transform: translateY(-50%); 
        color: #9ca3af; 
    }

    .form-control { 
        width: 100%; 
        padding: 0.7rem 2.5rem 0.7rem 0.8rem; /* مساحة للأيقونة على اليمين */
        border: 2px solid #e5e7eb; 
        border-radius: 10px; 
        font-family: 'Tajawal', sans-serif; 
        transition: 0.3s;
        background: #f9fafb;
    }
    .form-control:focus { 
        border-color: #6366f1; 
        background: white; 
        outline: none; 
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); 
    }

    /* الأزرار */
    .btn-submit { 
        width: 100%; 
        background: #4f46e5; 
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
    .btn-submit:hover { background: #4338ca; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }

    .error-msg { color: #dc2626; font-size: 0.8rem; margin-top: 5px; font-weight: 600; }
</style>

<div class="form-container">
    <div class="user-card">
        <div class="card-header-user">
            <h1><i class="fa-solid fa-user-plus"></i> إنشاء مستخدم جديد</h1>
            <p>قم بتعبئة البيانات لمنح صلاحيات الوصول للنظام</p>
        </div>

        <form action="{{ route('users.store') }}" method="POST" class="form-body">
            @csrf

            <div class="input-group">
                <label for="name">الاسم الكامل</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-signature"></i>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        class="form-control" placeholder="أدخل اسم الموظف أو المستخدم">
                </div>
                @error('name') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="input-group">
                <label for="email">البريد الإلكتروني (اسم المستخدم)</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="form-control" placeholder="example@domain.com" style="direction: ltr; text-align: right;">
                </div>
                @error('email') <p class="error-msg">{{ $message }}</p> @enderror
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

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="input-group">
                    <label for="password">كلمة المرور</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" id="password" required
                            class="form-control" placeholder="••••••••">
                    </div>
                    @error('password') <p class="error-msg">{{ $message }}</p> @enderror
                </div>

                <div class="input-group">
                    <label for="password_confirmation">تأكيد كلمة المرور</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-shield-check"></i>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="form-control" placeholder="••••••••">
                    </div>
                </div>
            </div>

            <div style="margin-top: 1.5rem;">
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-user-check"></i> إنشاء الحساب الآن
                </button>
            </div>

            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="{{ route('users.index') }}" style="color: #6b7280; text-decoration: none; font-size: 0.85rem; font-weight: 600;">
                    <i class="fa-solid fa-arrow-right"></i> العودة لقائمة المستخدمين
                </a>
            </div>
        </form>
    </div>
</div>
@endsection