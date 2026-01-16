@extends('layouts.app')

@section('title','إضافة دفعة توريد')
@section('content')
<div class="max-w-5xl mx-auto mt-6">
    <div class="bg-white rounded-xl shadow-xl border-t-4 border-indigo-600 overflow-hidden">
        <div class="p-4 bg-indigo-50 border-b border-indigo-100">
            <h1 class="text-xl font-bold text-indigo-900"><i class="fa-solid fa-plus-circle ml-2"></i> تسجيل دفعة واردة جديدة</h1>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('item-batches.store') }}">
                @include('item_batches._form')
            </form>
        </div>
    </div>
</div>
@endsection