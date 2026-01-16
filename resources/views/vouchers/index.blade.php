@extends('layouts.app')

@section('title', 'تقرير تذاكر المخزن')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        color: #475569;
        font-weight: bold;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-back:hover {
        background-color: #f1f5f9;
        color: #2563eb;
    }
</style>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white no-print">
        <div class="flex items-center gap-4">
            <a href="{{ route('reports.index') }}" class="btn-back">
                <i class="fa fa-arrow-right"></i> رجوع للقائمة
            </a>
            <h1 class="text-xl font-bold text-gray-800">
                <i class="fa fa-file-lines text-blue-600 ml-2"></i> تقرير تذاكر المخزن
            </h1>
        </div>
        
        <div class="text-sm text-gray-400 font-bold">
            <i class="fa fa-clock ml-1"></i> تاريخ التقرير: {{ date('Y-m-d') }}
        </div>
    </div>

    <div class="overflow-x-auto">
        @if($vouchers->isEmpty())
            <div class="text-center py-20 text-gray-400">
                <p class="mb-4">
                    <i class="fa fa-folder-open text-6xl opacity-20"></i>
                </p>
                <p class="text-lg">لا توجد بيانات مسجلة في الأرشيف</p>
            </div>
        @else
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm">
                        <th class="px-6 py-4 font-bold border-b">ID</th>
                        <th class="px-6 py-4 font-bold border-b">رقم التذكرة</th>
                        <th class="px-6 py-4 font-bold border-b">اسم العميل</th>
                        <th class="px-6 py-4 font-bold border-b">أمين المخزن</th>
                        <th class="px-6 py-4 font-bold border-b">اسم  المستلم</th>
                        <th class="px-6 py-4 font-bold border-b text-center">تاريخ الإصدار</th>
                        <th class="px-6 py-4 font-bold border-b text-center no-print">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($vouchers as $voucher)
                        <tr class="hover:bg-gray-50/80 transition duration-150">
                            <td class="px-6 py-4 text-gray-400 text-xs italic font-mono">#{{ $voucher->id }}</td>
                            <td class="px-6 py-4">
                                <span class="font-mono font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded border border-blue-100">
                                    <i class="fa fa-hashtag text-[10px] opacity-50 ml-1"></i>{{ $voucher->voucher_number }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800">{{ $voucher->recipient_name }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                <i class="fa fa-user-gear text-gray-300 ml-1"></i> {{ $voucher->storekeeper_name }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <i class="fa fa-signature text-gray-300 ml-1"></i> {{ $voucher->recipient_sig }}
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-sm text-center">
                                <i class="fa fa-calendar-day ml-1 opacity-40"></i> {{ $voucher->created_at }}
                            </td>
                            <td class="px-6 py-4 no-print">
                                <div class="flex justify-center gap-3">
                                    <a href="{{ route('vouchers.show', $voucher->id) }}" class="flex items-center gap-2 bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-600 hover:text-white transition font-bold text-sm">
                                        <i class="fa fa-eye"></i> عرض
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="p-6 bg-gray-50 border-t border-gray-100 no-print">
        {{ $vouchers->links() }}
    </div>
</div>
@endsection