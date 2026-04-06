<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage; // Import Storage facade
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Mf;
class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $cars = Car::with('mf')->paginate(10);
    return view('cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $mfs = Mf::all();
    return view('cars.create', compact('mfs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'description' => 'required|string',
            'model' => 'required|string|max:255',
            'produced_on' => 'required|date',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Required image, max 2MB
            'mf_id' => 'required|exists:mfs,id' // mf_id must exist in mfs table
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName); // Move to public/images folder
            $validatedData['image'] = $imageName; // Store image name in database
        }

        Car::create($validatedData);

        return redirect()->route('cars.index')->with('success', 'Thêm xe thành công');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $car = Car::with('mf')->findOrFail($id); // Eager load manufacturer relationship
        return view('cars.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $car = Car::findOrFail($id);
    $mfs = Mf::all();

    return view('cars.edit', compact('car', 'mfs'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $car = Car::findOrFail($id);

        $validatedData = $request->validate([
            'description' => 'required|string',
            'model' => 'required|string|max:255',
            'produced_on' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Image is optional for update
            'mf_id' => 'required|exists:mfs,id'
        ]);

        // Handle image upload if a new one is provided
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($car->image && file_exists(public_path('images/' . $car->image))) {
                unlink(public_path('images/' . $car->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $validatedData['image'] = $imageName; // Update image name in database
        } else {
            // If no new image is uploaded, retain the existing one
            $validatedData['image'] = $car->image;
        }

        $car->update($validatedData);

        return redirect()->route('cars.index')->with('success', 'Cập nhật thành công');
    }
    public function destroy($id)
{
    $car = Car::findOrFail($id);

        // Delete the associated image file before deleting the record
        if ($car->image && file_exists(public_path('images/' . $car->image))) {
            unlink(public_path('images/' . $car->image));
        }

        $car->delete();

    return redirect()->route('cars.index')->with('success', 'Xóa thành công');
}}
