@extends('layouts.app')
@section('title', 'الرئيسية')
@section('content')
    <div class="p-4 bg-white rounded shadow-sm">
        <h1 class="mb-2">أهلاً بك في عيادة الابتسامة</h1>
        <p class="text-muted mb-3">خدمات طب الأسنان الوقائية والتجميلية.</p>
        <a href="{{ route('services.index') }}" class="btn btn-primary">استعراض الخدمات</a>
    </div>
@endsection
