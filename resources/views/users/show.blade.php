@extends('layouts.app')

@section('title', 'ملف المستخدم: ' . $user->name)

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f1f5f9; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .profile-container { max-width: 800px; margin: 3rem auto; padding: 0 1rem; }
    
    .profile-card { 
        background: white; 
        border-radius: 20px; 
        box-shadow: 0 15px 35px rgba(0,0,0,0.05); 
        overflow: hidden;
        border: none;
    }

    /* رأس البروفايل */
    .profile-header {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        height: 120px;
        position: relative;
    }

    .profile-avatar-wrapper {
        position: absolute;
        bottom: -50px;
        right: 40px;
        width: 110px;
        height: 110px;
        background: white;
        border-radius: 20px;
        padding: 5px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .profile-avatar {
        width: 100%;
        height: 100%;
        background: #f8fafc;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: #4f46e5;
        font-weight: 800;
        border: 2px dashed #e2e8f0;
    }

    .profile-body { padding: 70px 40px 40px 40px; }

    .user-main-info h1 { margin: 0; font-size: 1.8rem; color: #1e293b; font-weight: 800; }
    .user-main-info p { color: #64748b; margin: 5px 0 20px 0; display: flex; align-items: center; gap: 8px; }

    /* شبكة المعلومات */
    .info-grid { 
        display: grid; 
        grid-template-columns: 1fr 1fr; 
        gap: 1.5rem; 
        margin-top: 2rem; 
        padding-top: 2rem;
        border-top: 1px solid #f1f5f9;
    }

    .info-item { display: flex; align-items: center; gap: 15px; }
    .info-icon { 
        width: 45px; height: 45px; background: #eff6ff; 
        color: #3b82f6; border-radius: 12px; 
        display: flex; align-items: center; justify-content: center; 
        font-size: 1.2rem;
    }

    .info-label { display: block; font-size: 0.8rem; color: #94a3b8; font-weight: 700; }
    .info-value { font-size: 0.95rem; color: #334155; font-weight: 700; }

    /* الأزرار */
    .profile-footer { 
        background: #f8fafc; 
        padding: 1.5rem 40px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center;
    }

    .btn-back-link { color: #64748b; text-decoration: none; font-weight: 700; font-size: 0.9rem; transition: 0.2s; }
    .btn-back-link:hover { color: #1e293b; }

    .btn-edit-profile { 
        background: #4f46e5; color: white; padding: 0.7rem 1.5rem; 
        border-radius: 10px; text-decoration: none; font-weight: 700; 
        transition: 0.3s; display: flex; align-items: center; gap: 8px;
    }
    .btn-edit-profile:hover { background: #4338ca; transform: translateY(-2px); }
</style>

<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header"></div>

        <div class="profile-avatar-wrapper">
            <div class="profile-avatar">
                {{ mb_substr($user->name, 0, 1) }}
            </div>
        </div>

        <div class="profile-body">
            <div class="user-main-info">
                <h1>{{ $user->name }}</h1>
                <p>
                    <i class="fa-solid fa-circle-check text-green-500"></i>
                    مستخدم نشط في النظام
                </p>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <span class="info-label">البريد الإلكتروني</span>
                        <span class="info-value" style="direction: ltr; display: inline-block;">{{ $user->email }}</span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-user-shield"></i></div>
                    <div>
                        <span class="info-label">دور المستخدم</span>
                        <span class="info-value">
                            @if($user->role === 'admin')
                                مسؤول النظام
                            @else
                                مستخدم عادي
                            @endif
                        </span>
                    </div>
                </div>
                

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-calendar-check"></i></div>
                    <div>
                        <span class="info-label">تاريخ التسجيل</span>
                        <span class="info-value">{{ $user->created_at->format('d M, Y') }}</span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <div>
                        <span class="info-label">آخر تحديث للملف</span>
                        <span class="info-value">{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-fingerprint"></i></div>
                    <div>
                        <span class="info-label">رقم المستخدم (ID)</span>
                        <span class="info-value">#{{ $user->id }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="profile-footer">
            <a href="{{ route('users.index') }}" class="btn-back-link">
                <i class="fa-solid fa-arrow-right ml-1"></i> العودة للمستخدمين
            </a>
            <a href="{{ route('users.edit', $user) }}" class="btn-edit-profile">
                <i class="fa-solid fa-user-pen"></i> تعديل البيانات
            </a>
        </div>
    </div>
</div>
@endsection