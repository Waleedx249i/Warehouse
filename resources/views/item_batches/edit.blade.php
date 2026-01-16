@extends('layouts.app')

@section('title','تعديل دفعة')
@section('content')
<div class="max-w-5xl mx-auto mt-6">
    <div class="bg-white rounded-xl shadow-xl border-t-4 border-amber-500 overflow-hidden">
        <div class="p-4 bg-amber-50 border-b border-amber-100">
            <h1 class="text-xl font-bold text-amber-900"><i class="fa-solid fa-pen-to-square ml-2"></i> تعديل بيانات الدفعة رقم #{{ $item_batch->id }}</h1>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('item-batches.update', $item_batch) }}">
                @method('PUT')
                @include('item_batches._form')
            </form>
        </div>
    </div>
</div>
@endsection