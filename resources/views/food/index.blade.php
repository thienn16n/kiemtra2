<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh mục Sản Phẩm</title>
    <!-- Sử dụng Tailwind để giống với yêu cầu layout Food -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-bold text-gray-800 border-l-4 border-green-600 pl-4">Thực Đơn Sản Phẩm Của Chúng Tôi</h1>
            <a href="{{ route('food.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-md transition shadow">
                + Thêm Sản Phẩm Mới
            </a>
        </div>

        <!-- Loop Category (Yêu cầu 6: Hiển thị phân nhóm) -->
        @forelse($groupedFoods as $category => $items)
            <div class="mb-12 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                
                <h2 class="text-2xl font-bold text-green-700 mb-6 border-b-2 border-gray-100 pb-2">
                    <i class="fas fa-leaf mr-2"></i> Nhóm: {{ $category }}
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($items as $food)
                        <div class="border rounded-lg overflow-hidden hover:shadow-lg transition flex flex-col bg-gray-50 border-gray-200">
                            <!-- Ảnh minh hoạ -->
                            <div class="h-40 bg-white flex items-center justify-center p-4">
                                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=300&auto=format&fit=crop" class="max-h-full object-contain" alt="Food Image">
                            </div>
                            
                            <!-- Thông tin sản phẩm -->
                            <div class="p-4 flex-grow flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-lg text-gray-800 mb-1">{{ $food->name }}</h3>
                                    <p class="text-xs text-gray-500 mb-3">Số lượng còn: {{ $food->quantity }}</p>
                                </div>
                                <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-200">
                                    <span class="text-red-500 font-bold">{{ number_format($food->price, 0, ',', '.') }} VNĐ</span>
                                    <button class="bg-white border hover:bg-gray-100 px-3 py-1 text-sm rounded">Chi tiết</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-12 bg-white rounded-xl">
                <p class="text-gray-500 text-lg">Chưa có dữ liệu. Vui lòng chạy lệnh php artisan db:seed hoặc thêm thủ công.</p>
            </div>
        @endforelse
    </div>

</body>
</html>
