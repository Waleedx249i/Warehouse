@extends('layouts.app')

@section('title','تعديل بيع')
@section('content')
    <h1 class="text-2xl font-semibold mb-4">تعديل بيع</h1>
    <form method="POST" action="{{ route('sales.update', $sale) }}" class="bg-white p-6 rounded shadow">
        @method('PUT')
        @include('sales._form')
    </form>
@endsection
