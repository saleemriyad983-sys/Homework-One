@extends('layouts.app')
@section('title', 'إحصائيات الإدارة')
@section('content')
    <div class="p-4 bg-white rounded shadow-sm">
        <h1 class="mb-2">لوحة الإدارة</h1>
        <p class="mb-0">عدد الخدمات المتاحة: <strong>{{ $count }}</strong></p>
    </div>
@endsection
