<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\FoodRequest;
use Illuminate\Support\Facades\DB;

class FoodController extends Controller
{
    public function index()
    {
        $foods = DB::table('t_food')->get();
        // Group by category to fulfill Requirement 6
        $groupedFoods = collect($foods)->groupBy('category');
        return view('food.index', compact('groupedFoods'));
    }

    public function create()
{
    return view('food.create');
}

public function store(FoodRequest $request)
{
    DB::table('t_food')->insert([
        'name' => $request->name,
        'price' => $request->price,
        'category' => $request->category,
        'quantity' => $request->quantity,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Thêm thành công');
}
}
