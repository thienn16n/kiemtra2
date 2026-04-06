<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm món ăn mới</title>
    <!-- Thêm Bootstrap để nhanh chóng làm giao diện Form chuẩn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Thêm Bảng Thực Phẩm Nông Sản</h4>
                    </div>
                    <div class="card-body">
                        
                        <!-- Yêu cầu 4: Hiển thị lỗi Chung ở trên cùng -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Vui lòng kiểm tra lại các lỗi sau!</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Yêu cầu 5: Form nhập liệu -->
                        <form action="{{ route('food.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Tên sản phẩm</label>
                                <!-- Yêu cầu 4: Đánh dấu input bị lỗi (is-invalid) -->
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Ví dụ: Nho Xanh">
                                <!-- Yêu cầu 4: Hiển thị lỗi dưới từng Input -->
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">Danh mục (Loại)</label>
                                <select class="form-select @error('category') is-invalid @enderror" id="category" name="category">
                                    <option value="">-- Chọn danh mục --</option>
                                    <option value="Hoa quả" {{ old('category') == 'Hoa quả' ? 'selected' : '' }}>Hoa quả</option>
                                    <option value="Thực phẩm hữu cơ" {{ old('category') == 'Thực phẩm hữu cơ' ? 'selected' : '' }}>Thực phẩm hữu cơ</option>
                                    <option value="Thực phẩm khô" {{ old('category') == 'Thực phẩm khô' ? 'selected' : '' }}>Thực phẩm khô</option>
                                    <option value="Sản phẩm nổi bật" {{ old('category') == 'Sản phẩm nổi bật' ? 'selected' : '' }}>Sản phẩm nổi bật</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Đơn giá (VNĐ)</label>
                                    <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}">
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Số lượng</label>
                                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity') }}">
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('food.index') }}" class="btn btn-secondary">Xem danh sách</a>
                                <button type="submit" class="btn btn-success px-4">Lưu Dữ Liệu</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
