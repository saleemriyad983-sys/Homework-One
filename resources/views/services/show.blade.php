@extends('layouts.app')
@section('title', $service['name'])
@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="card-title mb-3">{{ $service['name'] }}</h1>
            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item"><strong>المعرّف:</strong> {{ $service['id'] }}</li>
                <li class="list-group-item"><strong>التصنيف:</strong> {{ $service['category'] }}</li>
                <li class="list-group-item"><strong>المدة:</strong> {{ $service['duration'] }}</li>
                <li class="list-group-item"><strong>السعر:</strong> {{ $service['price'] }} $</li>
                <li class="list-group-item"><strong>الوصف:</strong> {{ $service['description'] }}</li>
            </ul>
            <a href="{{ route('services.index') }}" class="btn btn-secondary">رجوع إلى القائمة</a>
        </div>
    </div>
@endsection
