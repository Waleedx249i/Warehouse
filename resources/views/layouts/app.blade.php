<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Manga System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; }
        .sidebar-item:hover { background-color: rgba(59, 130, 246, 0.1); color: #2563eb; }
        .active-link { background-color: #2563eb; color: white !important; }
    </style>
</head>
<body class="bg-gray-100 flex min-h-screen">

    @auth
     @if(auth()->user()->role === 'admin')
    <aside class="w-64 bg-white shadow-xl flex flex-col fixed h-full z-50 no-print">
        <div class="p-6 border-b">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg">M</div>
                <span class="font-black text-xl tracking-tight text-gray-800">MANGA SYST</span>
            </div>
        </div>

        <nav class="flex-grow p-4 space-y-2 mt-4">
            <p class="text-xs font-semibold text-gray-400 px-3 py-2 uppercase">القائمة الرئيسية</p>
            
            <a href="{{ route('items.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 transition duration-200">
                <span class="text-lg">📦</span> الأصناف
            </a>

            <a href="{{ route('item-batches.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 transition duration-200">
                <span class="text-lg">🚚</span> الدفعات
            </a>

            <a href="{{ route('sales.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 transition duration-200">
                <span class="text-lg">💰</span> المبيعات
            </a>

            <a href="{{ route('payments.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 transition duration-200">
                <span class="text-lg">💳</span> المدفوعات
            </a>

           
            <div class="pt-4 mt-4 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-400 px-3 py-2 uppercase">الإدارة</p>
                <a href="{{ route('users.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 transition duration-200">
                    <span class="text-lg">👥</span> المستخدمون
                </a>
                <a href="{{ route('vouchers.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 transition duration-200">
                    <span class="text-lg">📄</span> أرشيف التذاكر
                </a>
            </div>
          
        </nav>

        <div class="p-4 border-t bg-gray-50">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-sm">👤</div>
                <div class="overflow-hidden">
                    <p class="text-sm font-bold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-red-50 text-red-600 py-2 rounded-lg text-sm font-bold hover:bg-red-100 transition">
                    🚪 تسجيل الخروج
                </button>
            </form>
        </div>
    </aside>
      @endif
    @endauth

    <main class="flex-grow @auth @if(auth()->user()->role === 'admin') mr-64 @endif @endauth transition-all duration-300">
        
       

        <div class="p-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-r-4 border-green-500 text-green-700 rounded-lg shadow-sm flex items-center gap-3">
                    <span class="text-xl">✅</span>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-100 border-r-4 border-red-500 text-red-700 rounded-lg shadow-sm">
                    <p class="font-bold mb-2">حدثت بعض الأخطاء:</p>
                    <ul class="list-disc mr-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="animate-fadeIn">
                @yield('content')
            </div>
        </div>
    </main>

</body>
</html>