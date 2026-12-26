@extends('layouts.app')
@section('title', 'قائمة الخدمات')
@section('content')
    <h1 class="mb-4">الخدمات الطبية</h1>
    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-secondary">
                <tr>
                    <th>#</th>
                    <th>الخدمة</th>
                    <th>التصنيف</th>
                    <th>المدة</th>
                    <th>السعر</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr @class([
                        'table-primary' => $loop->first,
                        'table-warning' => $loop->last && ! $loop->first,
                    ])>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $service['name'] }}
                            @if ($loop->first)
                                <span class="badge bg-primary me-1">الأولى</span>
                            @endif
                            @if ($loop->last)
                                <span class="badge bg-secondary me-1">الأخيرة</span>
                            @endif
                            @if ($service['price'] < 50)
                                <span class="badge bg-success me-1">عرض خاص</span>
                            @endif
                        </td>
                        <td>{{ $service['category'] }}</td>
                        <td>{{ $service['duration'] }}</td>
                        <td>{{ $service['price'] }} $</td>
                        <td>
                            <a href="{{ route('services.show', $service['id']) }}" class="btn btn-sm btn-outline-primary">
                                التفاصيل
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">لا يوجد عناصر حالياً</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
