<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\CarController;
use App\Http\Controllers\FoodController;

Route::resource('cars', CarController::class);
Route::get('/food', [FoodController::class, 'index'])->name('food.index');
Route::get('/food/create', [FoodController::class, 'create'])->name('food.create');
Route::post('/food/store', [FoodController::class, 'store'])->name('food.store');
/* Trang chủ */
Route::get('/', function () {
    return view('welcome');
});

// Route GET để hiển thị form
Route::get('ptb1', function(){
    $a = '';
    $b = '';
    $kq = '';
    return view('ptb1', compact('a', 'b', 'kq'));
});

// Route POST để xử lý form với Validation
Route::post('ptb1', function(Request $req){
    
    // SERVER-SIDE VALIDATION
    $validated = $req->validate([
        'hsa' => 'required|numeric',
        'hsb' => 'required|numeric',
        'type' => 'required|in:pt,cong,tru,nhan,chia'
    ], [
        'hsa.required' => 'Hệ số a không được để trống',
        'hsa.numeric' => 'Hệ số a phải là số',
        'hsb.required' => 'Hệ số b không được để trống',
        'hsb.numeric' => 'Hệ số b phải là số',
        'type.required' => 'Vui lòng chọn phép tính',
        'type.in' => 'Phép tính không hợp lệ'
    ]);

    $a = $req->input('hsa');
    $b = $req->input('hsb');
    $type = $req->input('type');
    $kq = '';

    switch($type){
        case "pt":
            if($a == 0){
                if($b == 0)
                    $kq = "Phương trình vô số nghiệm";
                else
                    $kq = "Phương trình vô nghiệm";
            }
            else{
                $kq = "x = " . number_format(-$b/$a, 2);
            }
            break;

        case "cong":
            $kq = $a . " + " . $b . " = " . ($a + $b);
            break;

        case "tru":
            $kq = $a . " - " . $b . " = " . ($a - $b);
            break;

        case "nhan":
            $kq = $a . " × " . $b . " = " . ($a * $b);
            break;

        case "chia":
            if($b == 0){
                return back()->withErrors(['chia' => 'Không thể chia cho 0'])->withInput();
            }
            else{
                $kq = $a . " ÷ " . $b . " = " . ($a / $b);
            }
            break;
    }
    return view('ptb1', compact('a', 'b', 'kq'));
})->name('ptb1.calculate');

