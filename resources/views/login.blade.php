@extends('layouts.app')

@section('title', 'تسجيل الدخول - نظام إدارة المخازن')

@section('content')
<div class="min-h-[80vh] flex flex-col items-center justify-center">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-black text-blue-900 mb-2 tracking-tighter">اسم شركتنا</h1>
        <div class="inline-block bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm font-bold border border-blue-200">
            <i class="fa fa-boxes-stacked ml-1"></i> نظام إدارة المخازن والمبيعات
        </div>
    </div>

    <div class="max-w-md w-full mx-auto bg-white p-10 rounded-[2rem] shadow-xl border border-gray-100">
        <h2 class="text-2xl font-black text-gray-800 mb-6 text-center">تسجيل الدخول</h2>
        
        <form method="POST" action="#">
            @csrf
            
            <div class="mb-5">
                <label class="block mb-2 font-bold text-gray-700 text-sm">البريد الإلكتروني</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
                        <i class="fa fa-envelope"></i>
                    </span>
                    <input type="email" name="email" 
                        class="w-full border-2 border-gray-50 bg-gray-50 rounded-xl pr-10 py-3 focus:border-blue-500 focus:bg-white outline-none transition-all font-bold" 
                        placeholder="example@mail.com" required />
                </div>
            </div>

            <div class="mb-8">
                <label class="block mb-2 font-bold text-gray-700 text-sm">كلمة المرور</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
                        <i class="fa fa-lock"></i>
                    </span>
                    <input type="password" name="password" 
                        class="w-full border-2 border-gray-50 bg-gray-50 rounded-xl pr-10 py-3 focus:border-blue-500 focus:bg-white outline-none transition-all font-bold" 
                        placeholder="••••••••" required />
                </div>
            </div>

            <div class="space-y-4">
                <button type="submit" 
                    class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-black text-lg shadow-lg shadow-blue-200 transition-all active:scale-95">
                    دخول للنظام
                </button>
                
               
            </div>
        </form>
    </div>

    <p class="mt-10 text-gray-400 text-xs font-bold uppercase tracking-widest">
        جميع الحقوق محفوظة &copy; {{ date('2026') }}
    </p>
</div>
@endsection