@extends('layouts.app')

@section('title', 'Danh sách xe')

@section('content')

<h1 class="mb-4">Danh sách xe</h1>

<a href="{{ route('cars.create') }}" class="btn btn-primary mb-3">Thêm xe mới</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Model</th>
        <th>Hãng</th>
        <th>Hình</th>
        <th>Hành động</th>
    </tr>

    @forelse($cars as $car)
    <tr>
        <td>{{ $car->id }}</td>
        <td>{{ $car->model }}</td>
        <td>{{ $car->mf?->mf_name ?? 'N/A' }}</td> {{-- Sử dụng null-safe operator và toán tử null coalescing --}}
        <td>
            <img src="/images/{{ $car->image }}" width="100" alt="Ảnh của {{ $car->model }}">
        </td>
        <td>
            <a href="{{ route('cars.show', $car->id) }}" class="btn btn-primary btn-sm">Xem</a>
            <a href="{{ route('cars.edit', $car->id) }}" class="btn btn-info btn-sm">Sửa</a>

            <form action="{{ route('cars.destroy', $car->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa xe {{ $car->model }} này không?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center">Không có xe nào để hiển thị.</td>
    </tr>
    @endforelse
</table>

{{ $cars->links() }}
@endsection
