@extends('layouts.app')

@section('title', 'إدارة المستخدمين')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f8fafc; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .main-container { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
    
    /* رأس الصفحة */
    .page-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 2rem; 
    }
    .page-header h1 { font-size: 1.75rem; color: #1e293b; font-weight: 800; margin: 0; }

    /* زر الإضافة */
    .btn-add-user { 
        background: #4f46e5; color: white; padding: 0.6rem 1.5rem; 
        border-radius: 10px; text-decoration: none; font-weight: 700; 
        transition: 0.3s; display: flex; align-items: center; gap: 8px;
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
    }
    .btn-add-user:hover { background: #4338ca; transform: translateY(-2px); }

    /* الجدول */
    .table-wrapper { 
        background: white; border-radius: 16px; 
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
        overflow: hidden; border: 1px solid #e2e8f0; 
    }
    .modern-table { width: 100%; border-collapse: collapse; text-align: right; }
    .modern-table th { background: #f1f5f9; padding: 1.2rem 1rem; color: #64748b; font-weight: 700; font-size: 0.9rem; }
    .modern-table td { padding: 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .modern-table tr:hover { background-color: #f8fafc; }

    /* صورة المستخدم الافتراضية */
    .user-avatar { 
        width: 40px; height: 40px; background: #e2e8f0; 
        border-radius: 10px; display: flex; align-items: center; 
        justify-content: center; color: #475569; font-weight: bold;
        font-size: 1.1rem;
    }

    /* إجراءات التحكم */
    .action-group { display: flex; gap: 10px; }
    .action-btn { 
        padding: 6px 12px; border-radius: 8px; font-size: 0.85rem; 
        font-weight: 700; text-decoration: none; transition: 0.2s;
        display: flex; align-items: center; gap: 5px;
    }
    .btn-edit { color: #4f46e5; background: #eef2ff; }
    .btn-edit:hover { background: #4f46e5; color: white; }
    .btn-delete { color: #ef4444; background: #fef2f2; border: none; cursor: pointer; font-family: 'Tajawal'; }
    .btn-delete:hover { background: #ef4444; color: white; }

    .user-email { color: #64748b; font-size: 0.85rem; font-family: sans-serif; }
</style>

<div class="main-container">
    <div class="page-header">
        <h1><i class="fa-solid fa-users-gear text-indigo-600 ml-2"></i> إدارة المستخدمين</h1>
        <a href="{{ route('users.create') }}" class="btn-add-user">
            <i class="fa-solid fa-user-plus"></i> إضافة مستخدم جديد
        </a>
    </div>

    <div class="table-wrapper">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width: 80px;">#</th>
                    <th>المستخدم</th>
                    <th>البريد الإلكتروني</th>
                    <th>تاريخ الانضمام</th>
                    <th style="text-align: center;">التحكم</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td><span style="color: #94a3b8; font-weight: bold;">{{ $u->id }}</span></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="user-avatar">
                                {{ mb_substr($u->name, 0, 1) }}
                            </div>
                            <div>
                                <a href="{{ route('users.show', $u) }}" style="text-decoration: none; color: #1e293b; font-weight: 700;">
                                    {{ $u->name }}
                                </a>
                                <div style="font-size: 0.75rem; color: #10b981;">نشط</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="user-email">{{ $u->email }}</span>
                    </td>
                    <td>
                        <span style="color: #64748b; font-size: 0.85rem;">
                            <i class="fa-regular fa-calendar ml-1"></i> {{ $u->created_at->format('Y/m/d') }}
                        </span>
                    </td>
                    <td>
                        <div class="action-group" style="justify-content: center;">
                            <a href="{{ route('users.edit', $u) }}" class="action-btn btn-edit">
                                <i class="fa-solid fa-user-pen"></i> تعديل
                            </a>
                            <form method="POST" action="{{ route('users.destroy', $u) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn btn-delete" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم نهائياً؟')">
                                    <i class="fa-solid fa-trash-can"></i> حذف
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
</div>

@endsection