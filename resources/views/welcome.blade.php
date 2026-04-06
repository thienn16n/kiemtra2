<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AT10 FOOD - Thực phẩm hữu cơ</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|playfair-display:600,700" rel="stylesheet" />
    
    <!-- Heroicons / FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <!-- Tailwind CSS (CDN fallback for instant rendering) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#65a30d', // lime-600
                        primaryHover: '#4d7c0f', // lime-700
                        secondary: '#f3f4f6', 
                        dark: '#1f2937'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        .hero-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('https://images.unsplash.com/photo-1542838132-92C53300491E?auto=format&fit=crop&q=80&w=1920');
            background-size: cover;
            background-position: center;
        }
        
        .product-card:hover .product-img {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-white">

    <!-- Top Header Bar -->
    <div class="bg-primary text-white text-sm py-2 px-4 md:px-8 hidden md:flex justify-between items-center transition-all duration-300">
        <div class="flex space-x-6">
            <span><i class="fa-solid fa-phone mr-2"></i> 0123.456.789</span>
            <span><i class="fa-solid fa-envelope mr-2"></i> contact@demo.com</span>
            <span><i class="fa-solid fa-clock mr-2"></i> Mở cửa từ 8:00 - 22:00</span>
        </div>
        <div class="flex space-x-4 items-center">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="hover:text-gray-200 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-gray-200 transition">Đăng nhập</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="hover:text-gray-200 transition">Đăng ký</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>

    <!-- Main Navigation -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 md:px-8 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="/" class="flex items-center">
                <div class="font-serif text-3xl font-bold text-primary tracking-tight">AT10 FOOD</div>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden lg:flex space-x-8 items-center">
                <a href="#" class="text-primary font-semibold border-b-2 border-primary pb-1">Trang chủ</a>
                <a href="#" class="text-gray-600 font-medium hover:text-primary transition">Giới thiệu</a>
                <a href="#" class="text-gray-600 font-medium hover:text-primary transition">Sản phẩm</a>
                <a href="#" class="text-gray-600 font-medium hover:text-primary transition">Liên hệ</a>
                <a href="#" class="text-gray-600 font-medium hover:text-primary transition">Hướng dẫn</a>
            </nav>

            <!-- Icons -->
            <div class="flex items-center space-x-5 text-gray-600">
                <button class="hover:text-primary text-xl transition"><i class="fa-solid fa-magnifying-glass"></i></button>
                <div class="relative cursor-pointer hover:text-primary transition">
                    <i class="fa-solid fa-basket-shopping text-xl"></i>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">0</span>
                </div>
                <button class="lg:hidden text-2xl"><i class="fa-solid fa-bars"></i></button>
            </div>
        </div>
    </header>

    <!-- Hero Banner -->
    <section class="hero-bg h-[500px] md:h-[650px] flex items-center justify-center text-center px-4">
        <div class="max-w-3xl text-white">
            <h2 class="text-2xl md:text-3xl font-medium mb-4 italic tracking-wider animate-fade-in-up">Cảm xúc vui</h2>
            <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6">Thực phẩm hữu cơ</h1>
            <p class="text-lg md:text-xl mb-10 opacity-90 max-w-2xl mx-auto">Tốt cho sức khỏe, tốt cho cuộc sống. Chúng tôi cam kết mang đến những sản phẩm tươi ngon nhất từ những nông trại xanh.</p>
            <a href="#" class="bg-primary hover:bg-primaryHover text-white font-bold py-4 px-10 rounded-full transition-all transform hover:scale-105 inline-block shadow-lg">Xem ngay</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-12 bg-gray-50 border-b border-gray-200">
        <div class="container mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center text-gray-700">
                <div class="p-6 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="text-primary text-4xl mb-4"><i class="fa-solid fa-leaf"></i></div>
                    <h3 class="font-bold text-xl mb-2 text-dark">100% Hữu cơ</h3>
                    <p class="text-sm text-gray-500">Sản phẩm đạt chuẩn nông nghiệp hữu cơ</p>
                </div>
                <div class="p-6 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="text-primary text-4xl mb-4"><i class="fa-solid fa-truck-fast"></i></div>
                    <h3 class="font-bold text-xl mb-2 text-dark">Giao hàng cực nhanh</h3>
                    <p class="text-sm text-gray-500">Đảm bảo độ tươi ngon đến tận tay 24/7</p>
                </div>
                <div class="p-6 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="text-primary text-4xl mb-4"><i class="fa-solid fa-headset"></i></div>
                    <h3 class="font-bold text-xl mb-2 text-dark">Hỗ trợ 24/7</h3>
                    <p class="text-sm text-gray-500">Trải nghiệm mua sắm an tâm mọi lúc</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Slider Section -->
    <section class="py-20 container mx-auto px-4 md:px-8">
        <div class="text-center mb-14">
            <h2 class="text-sm text-primary font-bold tracking-widest uppercase mb-2">Tươi ngon mỗi ngày</h2>
            <h3 class="text-4xl font-serif font-bold text-dark">Sản Phẩm Của Chúng Tôi</h3>
            <div class="w-16 h-1 bg-primary mx-auto mt-6 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Product 1 -->
            <div class="product-card group relative bg-white border border-gray-100 rounded-2xl p-4 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="absolute top-4 left-4 z-10">
                    <span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">-10%</span>
                </div>
                <div class="h-56 overflow-hidden rounded-xl bg-gray-50 mb-4 flex items-center justify-center relative">
                    <img src="https://images.unsplash.com/photo-1596591606975-97ee5cef3a1e?w=500&auto=format&fit=crop" alt="Nho Xanh" class="product-img object-contain h-48 w-full transition-transform duration-500">
                    
                    <!-- Hover Action Buttons -->
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                        <button class="bg-white text-gray-800 hover:text-white hover:bg-primary h-10 w-10 rounded-full flex items-center justify-center shadow-lg transition-colors"><i class="fa-solid fa-basket-shopping"></i></button>
                        <button class="bg-white text-gray-800 hover:text-white hover:bg-primary h-10 w-10 rounded-full flex items-center justify-center shadow-lg transition-colors"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
                <div class="text-center">
                    <h4 class="font-bold text-lg text-dark mb-1 group-hover:text-primary transition-colors cursor-pointer">NHO XANH</h4>
                    <div class="flex justify-center items-center space-x-2 text-sm">
                        <span class="text-gray-400 line-through">150,000đ</span>
                        <span class="text-red-500 font-bold text-lg">135,000đ</span>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card group relative bg-white border border-gray-100 rounded-2xl p-4 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="h-56 overflow-hidden rounded-xl bg-gray-50 mb-4 flex items-center justify-center relative">
                    <img src="https://images.unsplash.com/photo-1595855761665-2244fdecbe68?w=500&auto=format&fit=crop" alt="Mùng Tơi" class="product-img object-contain h-48 w-full transition-transform duration-500">
                    
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                        <button class="bg-white text-gray-800 hover:text-white hover:bg-primary h-10 w-10 rounded-full flex items-center justify-center shadow-lg transition-colors"><i class="fa-solid fa-basket-shopping"></i></button>
                        <button class="bg-white text-gray-800 hover:text-white hover:bg-primary h-10 w-10 rounded-full flex items-center justify-center shadow-lg transition-colors"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
                <div class="text-center">
                    <h4 class="font-bold text-lg text-dark mb-1 group-hover:text-primary transition-colors cursor-pointer">MÙNG TƠI</h4>
                    <div class="flex justify-center items-center space-x-2 text-sm">
                        <span class="text-primary font-bold text-lg">25,000đ</span>
                    </div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card group relative bg-white border border-gray-100 rounded-2xl p-4 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="absolute top-4 left-4 z-10">
                    <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">New</span>
                </div>
                <div class="h-56 overflow-hidden rounded-xl bg-gray-50 mb-4 flex items-center justify-center relative">
                    <img src="https://images.unsplash.com/photo-1550258987-190a2d41a8ba?w=500&auto=format&fit=crop" alt="Dứa" class="product-img object-contain h-48 w-full transition-transform duration-500">
                    
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                        <button class="bg-white text-gray-800 hover:text-white hover:bg-primary h-10 w-10 rounded-full flex items-center justify-center shadow-lg transition-colors"><i class="fa-solid fa-basket-shopping"></i></button>
                        <button class="bg-white text-gray-800 hover:text-white hover:bg-primary h-10 w-10 rounded-full flex items-center justify-center shadow-lg transition-colors"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
                <div class="text-center">
                    <h4 class="font-bold text-lg text-dark mb-1 group-hover:text-primary transition-colors cursor-pointer">DỨA NGỌT</h4>
                    <div class="flex justify-center items-center space-x-2 text-sm">
                        <span class="text-primary font-bold text-lg">35,000đ</span>
                    </div>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="product-card group relative bg-white border border-gray-100 rounded-2xl p-4 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="h-56 overflow-hidden rounded-xl bg-gray-50 mb-4 flex items-center justify-center relative">
                    <img src="https://images.unsplash.com/photo-1512808204646-646738dfc7bb?w=500&auto=format&fit=crop" alt="Cà Chua" class="product-img object-contain h-48 w-full transition-transform duration-500">
                    
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                        <button class="bg-white text-gray-800 hover:text-white hover:bg-primary h-10 w-10 rounded-full flex items-center justify-center shadow-lg transition-colors"><i class="fa-solid fa-basket-shopping"></i></button>
                        <button class="bg-white text-gray-800 hover:text-white hover:bg-primary h-10 w-10 rounded-full flex items-center justify-center shadow-lg transition-colors"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
                <div class="text-center">
                    <h4 class="font-bold text-lg text-dark mb-1 group-hover:text-primary transition-colors cursor-pointer">CÀ CHUA</h4>
                    <div class="flex justify-center items-center space-x-2 text-sm">
                        <span class="text-gray-400 line-through">45,000đ</span>
                        <span class="text-red-500 font-bold text-lg">39,000đ</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-12 text-center">
            <a href="#" class="inline-block border-2 border-primary text-primary hover:bg-primary hover:text-white font-bold py-3 px-8 rounded-full transition-colors">Xem tất cả sản phẩm</a>
        </div>
    </section>

    <!-- Testimonials Banner -->
    <section class="py-20 relative bg-[#2a4519] overflow-hidden">
        <!-- Background decorative elements -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-yellow-400/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
        
        <div class="container mx-auto px-4 md:px-8 relative z-10 text-center text-white">
            <h2 class="text-sm font-bold text-primary tracking-widest uppercase mb-2">Đánh Giá</h2>
            <h3 class="text-4xl font-serif font-bold mb-10">Nhận Xét Của Khách Hàng</h3>
            
            <div class="max-w-2xl mx-auto">
                <i class="fa-solid fa-quote-left text-4xl text-primary opacity-50 mb-6 block"></i>
                <p class="text-xl md:text-2xl font-serif italic mb-8 leading-relaxed">
                    "Chúng tôi rất hài lòng về sản phẩm của công ty. Cảm ơn bạn đã mang đến những thực phẩm tuyệt vời, an toàn cho cả gia đình. Dịch vụ tuyệt vời!"
                </p>
                <div class="flex items-center justify-center space-x-4">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&auto=format&fit=crop" alt="Avatar" class="w-14 h-14 rounded-full border-2 border-primary object-cover">
                    <div class="text-left">
                        <h5 class="font-bold text-lg">Nguyễn Thị Hoa</h5>
                        <p class="text-sm text-gray-300">Khách hàng thân thiết</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="py-20 container mx-auto px-4 md:px-8 bg-white">
        <div class="text-center mb-14">
            <h2 class="text-sm text-primary font-bold tracking-widest uppercase mb-2">Cập nhật tin tức</h2>
            <h3 class="text-4xl font-serif font-bold text-dark">Tin Tức Mới Nhất</h3>
            <div class="w-16 h-1 bg-primary mx-auto mt-6 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- News Article 1 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow border border-gray-100 group">
                <div class="h-60 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?w=800&auto=format&fit=crop" alt="News Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-2 rounded-lg text-center shadow-sm">
                        <span class="block text-primary font-bold text-xl leading-none">15</span>
                        <span class="block text-xs text-gray-500 font-semibold uppercase mt-1">Tháng 4</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                        <span class="flex items-center hover:text-primary cursor-pointer"><i class="fa-regular fa-user mr-2 text-primary"></i> Admin</span>
                        <span class="flex items-center hover:text-primary cursor-pointer"><i class="fa-regular fa-folder mr-2 text-primary"></i> Sức Khỏe</span>
                    </div>
                    <a href="#" class="block"><h4 class="font-bold text-xl text-dark mb-3 leading-tight group-hover:text-primary transition-colors">Làm thế nào để chọn thực phẩm sạch</h4></a>
                    <p class="text-gray-600 mb-5 line-clamp-2">Những mẹo nhỏ giúp bạn phân biệt thực phẩm hữu cơ với những loại thực phẩm khác trên thị trường một cách chuẩn xác.</p>
                    <a href="#" class="inline-flex items-center text-primary font-semibold hover:text-primaryHover transition-colors border-b-2 border-primaryHover pb-1">Xem chi tiết <i class="fa-solid fa-arrow-right ml-2 text-sm"></i></a>
                </div>
            </div>

            <!-- News Article 2 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow border border-gray-100 group">
                <div class="h-60 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1543362906-acfc16c67564?w=800&auto=format&fit=crop" alt="News Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-2 rounded-lg text-center shadow-sm">
                        <span class="block text-primary font-bold text-xl leading-none">12</span>
                        <span class="block text-xs text-gray-500 font-semibold uppercase mt-1">Tháng 4</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                        <span class="flex items-center hover:text-primary cursor-pointer"><i class="fa-regular fa-user mr-2 text-primary"></i> Admin</span>
                        <span class="flex items-center hover:text-primary cursor-pointer"><i class="fa-regular fa-folder mr-2 text-primary"></i> Dinh Dưỡng</span>
                    </div>
                    <a href="#" class="block"><h4 class="font-bold text-xl text-dark mb-3 leading-tight group-hover:text-primary transition-colors">Lợi ích tuyệt vời của thực phẩm hữu cơ</h4></a>
                    <p class="text-gray-600 mb-5 line-clamp-2">Ăn sạch không còn là trào lưu, đó là phong cách sống đem lại những cải thiện rõ rệt cho sức khỏe người dùng.</p>
                    <a href="#" class="inline-flex items-center text-primary font-semibold hover:text-primaryHover transition-colors border-b-2 border-primaryHover pb-1">Xem chi tiết <i class="fa-solid fa-arrow-right ml-2 text-sm"></i></a>
                </div>
            </div>

            <!-- News Article 3 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow border border-gray-100 group">
                <div class="h-60 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=800&auto=format&fit=crop" alt="News Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-2 rounded-lg text-center shadow-sm">
                        <span class="block text-primary font-bold text-xl leading-none">05</span>
                        <span class="block text-xs text-gray-500 font-semibold uppercase mt-1">Tháng 4</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                        <span class="flex items-center hover:text-primary cursor-pointer"><i class="fa-regular fa-user mr-2 text-primary"></i> Admin</span>
                        <span class="flex items-center hover:text-primary cursor-pointer"><i class="fa-regular fa-folder mr-2 text-primary"></i> Chế Biến</span>
                    </div>
                    <a href="#" class="block"><h4 class="font-bold text-xl text-dark mb-3 leading-tight group-hover:text-primary transition-colors">Cách chế biến thực phẩm tốt nhất</h4></a>
                    <p class="text-gray-600 mb-5 line-clamp-2">Hướng dẫn những quy trình nấu nướng không làm mất đi các vi lượng thiết yếu và hương vị tươi sạch nguyên bản.</p>
                    <a href="#" class="inline-flex items-center text-primary font-semibold hover:text-primaryHover transition-colors border-b-2 border-primaryHover pb-1">Xem chi tiết <i class="fa-solid fa-arrow-right ml-2 text-sm"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-gray-300 pt-16 pb-8 border-t-4 border-primary">
        <div class="container mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                <!-- Info -->
                <div>
                    <h3 class="text-white font-serif text-2xl font-bold mb-6 tracking-wide">AT10 FOOD</h3>
                    <p class="mb-6 opacity-80 text-sm leading-relaxed">
                        Hệ thống cung cấp thực phẩm sạch, an toàn vì sức khỏe cộng đồng. Sản phẩm được chọc lọc từ những nông trại theo tiêu chuẩn quốc tế.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition hover:text-white"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition hover:text-white"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition hover:text-white"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition hover:text-white"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-white font-bold text-lg mb-6 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-12 after:h-1 after:bg-primary">LIÊN HỆ</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <i class="fa-solid fa-location-dot mt-1 mr-3 text-primary"></i>
                            <span class="text-sm">Số 123 Đường Phan Chu Trinh, Quận 10, TP.HCM</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fa-solid fa-phone mr-3 text-primary"></i>
                            <a href="tel:0123456789" class="hover:text-primary transition text-sm">0123.456.789</a>
                        </li>
                        <li class="flex items-center">
                            <i class="fa-solid fa-envelope mr-3 text-primary"></i>
                            <a href="mailto:contact@demo.com" class="hover:text-primary transition text-sm">contact@demo.com</a>
                        </li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h4 class="text-white font-bold text-lg mb-6 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-12 after:h-1 after:bg-primary">HỖ TRỢ KHÁCH HÀNG</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="hover:text-primary transition text-sm flex items-center"><i class="fa-solid fa-angle-right text-xs mr-2 text-primary opacity-50"></i> Kinh nghiệm mua hàng</a></li>
                        <li><a href="#" class="hover:text-primary transition text-sm flex items-center"><i class="fa-solid fa-angle-right text-xs mr-2 text-primary opacity-50"></i> Hướng dẫn mua hàng</a></li>
                        <li><a href="#" class="hover:text-primary transition text-sm flex items-center"><i class="fa-solid fa-angle-right text-xs mr-2 text-primary opacity-50"></i> Chính sách đổi trả</a></li>
                        <li><a href="#" class="hover:text-primary transition text-sm flex items-center"><i class="fa-solid fa-angle-right text-xs mr-2 text-primary opacity-50"></i> Hình thức thanh toán</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h4 class="text-white font-bold text-lg mb-6 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-12 after:h-1 after:bg-primary">ĐĂNG KÝ NHẬN TIN</h4>
                    <p class="text-sm mb-4">Đăng ký để nhận những thông tin mới nhất và ưu đãi đặc quyền từ AT10 Food.</p>
                    <form class="flex mt-2">
                        <input type="email" placeholder="Nhập email của bạn..." class="bg-gray-800 text-white px-4 py-3 w-full rounded-l-md focus:outline-none focus:ring-1 focus:ring-primary border border-gray-700">
                        <button type="submit" class="bg-primary hover:bg-primaryHover text-white px-4 py-3 rounded-r-md transition"><i class="fa-solid fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-800 pt-8 mt-8 flex flex-col md:flex-row justify-between items-center text-center text-sm opacity-70">
                <p>&copy; 2026 AT10 FOOD. Tất cả các quyền được bảo lưu.</p>
                <div class="mt-4 md:mt-0 flex space-x-4">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a4/Paypal_2014_logo.png/640px-Paypal_2014_logo.png" class="h-6 opacity-80 bg-white px-1 rounded grayscale hover:grayscale-0 transition cursor-pointer" alt="Paypal">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b5/Visa_Inc._logo.svg/640px-Visa_Inc._logo.svg.png" class="h-6 opacity-80 bg-white px-1 rounded grayscale hover:grayscale-0 transition cursor-pointer" alt="Visa">
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
