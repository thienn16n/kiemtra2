<!doctype html>
<html lang="en">
<head>
    <title>Chương Trình Tính Toán</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
            padding-top: 40px;
        }
        .card {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 15px;
        }
        .result-box {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            min-height: 45px;
            font-weight: bold;
        }
        .error-feedback {
            width: 100%;
            margin-top: 0.25rem;
            font-size: 80%;
            color: #dc3545;
        }
        .is-invalid {
            border-color: #dc3545 !important;
        }
        .alert-error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4">
                    <h3 class="text-center text-primary mb-4">
                        GIẢI PHƯƠNG TRÌNH ax + b = 0
                    </h3>

                    <!-- HIỂN THỊ LỖI TỔNG QUÁT -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- HIỂN THỊ LỖI CHIA CHO 0 -->
                    @if($errors->has('chia'))
                        <div class="alert alert-danger">
                            {{ $errors->first('chia') }}
                        </div>
                    @endif

                    <form method="post" action="{{ route('ptb1.calculate') }}" id="calcForm">
                        @csrf
                        
                        <div class="form-group">
                            <label>Hệ số a <span class="text-danger">*</span></label>
                            <input autofocus 
                                   type="number" 
                                   step="any"
                                   name="hsa" 
                                   value="{{ old('hsa', $a ?? '') }}" 
                                   class="form-control @error('hsa') is-invalid @enderror"
                                   required>
                            @error('hsa')
                                <div class="error-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Hệ số b <span class="text-danger">*</span></label>
                            <input type="number" 
                                   step="any"
                                   name="hsb" 
                                   value="{{ old('hsb', $b ?? '') }}" 
                                   class="form-control @error('hsb') is-invalid @enderror"
                                   required>
                            @error('hsb')
                                <div class="error-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-center">
                            <button type="submit" name="type" value="pt" 
                                    class="btn btn-primary btn-block mb-2 @error('type') is-invalid @enderror">
                                Giải phương trình
                            </button>
                            
                            @error('type')
                                <div class="error-feedback text-center mb-2">{{ $message }}</div>
                            @enderror

                            <hr>

                            <div class="btn-group" role="group">
                                <button type="submit" name="type" value="cong" 
                                        class="btn btn-primary">+</button>
                                <button type="submit" name="type" value="tru" 
                                        class="btn btn-primary">-</button>
                                <button type="submit" name="type" value="nhan" 
                                        class="btn btn-primary">*</button>
                                <button type="submit" name="type" value="chia" 
                                        class="btn btn-primary">/</button>
                            </div>
                        </div>

                        <br>
                        
                        <a href="{{ route('ptb1.calculate') }}" class="btn btn-secondary btn-block">
                            Reset
                        </a>

                        <hr>

                        <div class="result-box text-center text-danger">
                            {{ $kq ?? '' }}
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- CLIENT-SIDE VALIDATION -->
    <script>
        document.getElementById('calcForm').addEventListener('submit', function(e) {
            let a = document.querySelector('input[name="hsa"]').value.trim();
            let b = document.querySelector('input[name="hsb"]').value.trim();
            let type = document.activeElement.value;
            
            // Xóa các thông báo lỗi cũ
            document.querySelectorAll('.client-error').forEach(el => el.remove());
            
            let hasError = false;
            
            // Kiểm tra hệ số a
            if(a === '') {
                showError('hsa', 'Hệ số a không được để trống');
                hasError = true;
            } else if(isNaN(a)) {
                showError('hsa', 'Hệ số a phải là số');
                hasError = true;
            }
            
            // Kiểm tra hệ số b
            if(b === '') {
                showError('hsb', 'Hệ số b không được để trống');
                hasError = true;
            } else if(isNaN(b)) {
                showError('hsb', 'Hệ số b phải là số');
                hasError = true;
            }
            
            // Kiểm tra phép tính
            if(!type) {
                alert('Vui lòng chọn phép tính!');
                hasError = true;
            }
            
            // Kiểm tra chia cho 0
            if(type === 'chia' && parseFloat(b) === 0) {
                alert('Không thể chia cho 0!');
                hasError = true;
            }
            
            if(hasError) {
                e.preventDefault();
            }
        });
        
        function showError(fieldName, message) {
            let field = document.querySelector(`input[name="${fieldName}"]`);
            field.classList.add('is-invalid');
            
            let errorDiv = document.createElement('div');
            errorDiv.className = 'error-feedback client-error';
            errorDiv.textContent = message;
            
            field.parentNode.appendChild(errorDiv);
        }
        
        // Xóa class is-invalid khi người dùng bắt đầu nhập
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('is-invalid');
                let clientError = this.parentNode.querySelector('.client-error');
                if(clientError) clientError.remove();
            });
        });
    </script>
</body>
</html>