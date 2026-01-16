@extends('layouts.app')

@section('title', 'معاينة تذكرة - ' . $voucher->voucher_number)

@section('content')
<style>
    /* تنسيق خاص للطباعة */
    @media print {
        .no-print { display: none !important; }
        body { background: white; }
        .voucher-card { 
            border: 2px solid #000 !important; 
            box-shadow: none !important; 
            margin: 0 !important;
            padding: 20px !important;
        }
        .sidebar { display: none; } /* لإخفاء القائمة الجانبية في حال لم تستخدم كلاس no-print */
    }

    .voucher-card {
        background: white;
        max-width: 850px;
        margin: 0 auto;
        padding: 40px;
        border: 1px solid #e5e7eb;
        min-height: 1000px;
        display: flex;
        flex-direction: column;
    }

    .voucher-header { border-bottom: 2px solid #f3f4f6; padding-bottom: 20px; margin-bottom: 30px; }
    .voucher-title-box h2 { 
        display: inline-block; padding: 8px 30px; border: 3px double #000; 
        font-size: 1.5rem; font-weight: 900; background: #f9fafb;
    }
    
    .data-row { display: flex; align-items: center; margin-bottom: 15px; font-size: 1.1rem; }
    .label { font-weight: bold; min-width: 120px; }
    .value { flex-grow: 1; border-bottom: 1px dotted #ccc; padding-right: 10px; }

    .signature-section { margin-top: auto; padding-top: 50px; }
</style>

<div class="max-w-3xl mx-auto mb-6 flex justify-between items-center no-print">
    <a href="{{ route('vouchers.index') }}" class="text-gray-600 hover:text-blue-600 font-bold flex items-center gap-2">
        <span>→</span> رجوع للأرشيف
    </a>
    <button onclick="window.print()" class="bg-indigo-600 text-white px-10 py-2 rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition">
        🖨️ طباعة التذكرة
    </button>
</div>

<div class="voucher-card shadow-xl rounded-sm">
    
    <div class="voucher-header flex justify-between items-start">
        <div class="header-info">
            <h3 class="text-2xl font-black text-gray-900">Manga System</h3>
            <p class="text-sm font-bold">إدارة المستودعات المركزية</p>
        </div>
        <div class="text-left font-bold text-sm">
            <p>الرقم: <span class="text-red-600 font-mono">{{ $voucher->voucher_number }}</span></p>
            <p>التاريخ: {{ $voucher->created_at }}</p>
        </div>
    </div>

    <div class="text-center my-6 voucher-title-box">
        <h2>تذكرة صــرف أصنـاف</h2>
    </div>

    <div class="data-section">
        <div class="data-row">
            <span class="label">يصرف للسيد /</span>
            <span class="value font-bold text-lg">{{ $voucher->recipient_name }}</span>
        </div>
    </div>

    <table class="w-full my-8 border-2 border-black border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b-2 border-black">
                <th class="border-l border-black p-3 w-12">#</th>
                <th class="border-l border-black p-3 text-right">بيان الصنف</th>
                <th class="border-l border-black p-3 w-32">الكمية (رقم)</th>
                <th class="p-3 text-right">الكمية بالحرف (التفقيط)</th>
            </tr>
        </thead>
        <tbody>
            @php $items = is_array($voucher->items) ? $voucher->items : json_decode($voucher->items, true); @endphp
            
            @foreach($items as $index => $item)
            <tr class="border-b border-gray-300 h-12 text-center">
                <td class="border-l border-black">{{ $index + 1 }}</td>
                <td class="border-l border-black text-right px-4 font-bold">{{ $item['name'] }}</td>
                <td class="border-l border-black font-bold">{{ $item['qty_num'] }}</td>
                <td class="text-right px-4 italic text-sm text-gray-600">{{ $item['qty_text'] }}</td>
            </tr>
            @endforeach

            {{-- ملء الفراغات المتبقية لضمان شكل التذكرة --}}
            @for($i = count($items); $i < 8; $i++)
            <tr class="border-b border-gray-200 h-10">
                <td class="border-l border-black"></td>
                <td class="border-l border-black"></td>
                <td class="border-l border-black"></td>
                <td></td>
            </tr>
            @endfor
        </tbody>
    </table>

    <div class="signature-section grid grid-cols-3 gap-8 text-center">
        <div>
            <p class="font-bold underline mb-10">أمين المخزن</p>
            <p class="font-bold text-sm">{{ $voucher->storekeeper_name }}</p>
            <div class="border-t border-black w-3/4 mx-auto mt-2 pt-1 text-[10px] opacity-40">التوقيع</div>
        </div>

        <div class="flex flex-col items-center">
            <p class="font-bold mb-4">الختم الرسمي</p>
            <div class="w-24 h-24 border-2 border-dashed border-gray-300 rounded-full flex items-center justify-center text-[10px] text-gray-300">
                Seal Area
            </div>
        </div>

        <div>
            <p class="font-bold underline mb-10">المستلم الفعلي</p>
            <p class="font-bold text-sm">{{ $voucher->recipient_sig }}</p>
            <div class="border-t border-black w-3/4 mx-auto mt-2 pt-1 text-[10px] opacity-40">التوقيع</div>
        </div>
    </div>

    <div class="mt-auto pt-10 text-center text-[10px] text-gray-400">
        تمت الطباعة بواسطة النظام الإلكتروني - {{ now()->format('Y-m-d H:i') }}
    </div>
</div>
@endsection