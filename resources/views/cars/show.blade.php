@extends('layouts.app')

@section('title', 'Chi tiết xe: ' . $car->model)

@section('content')
    <div class="container">
        <h1 class="mb-4">Chi tiết xe: {{ $car->model }}</h1>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        @if ($car->image)
                            <img src="{{ asset('images/' . $car->image) }}" class="img-fluid rounded" alt="Ảnh của {{ $car->model }}" style="max-width: 100%; height: auto;">
                        @else
                            <img src="{{ asset('images/default.png') }}" class="img-fluid rounded" alt="Không có ảnh" style="max-width: 100%; height: auto;">
                        @endif
                    </div>
                    <div class="col-md-8">
                        <p><strong>ID:</strong> {{ $car->id }}</p>
                        <p><strong>Model:</strong> {{ $car->model }}</p>
                        <p><strong>Hãng sản xuất:</strong> {{ $car->mf?->mf_name ?? 'N/A' }}</p>
                        <p><strong>Mô tả:</strong> {{ $car->description }}</p>
                        <p><strong>Ngày sản xuất:</strong> {{ \Carbon\Carbon::parse($car->produced_on)->format('d/m/Y') }}</p>
                        <p>
                            <a href="{{ route('cars.index') }}" class="btn btn-secondary mt-3">Quay lại danh sách</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection