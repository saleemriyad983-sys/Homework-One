@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-4 fw-bold text-danger">404</h1>
        <p class="lead mb-4">الصفحة غير موجودة</p>
        <a href="{{ route('home') }}" class="btn btn-primary">العودة إلى الرئيسية</a>
    </div>
@endsection
