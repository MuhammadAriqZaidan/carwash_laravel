<?php


namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{

    /**
     * Display a listing of the resource.
     */
public function index() 
{
    $cars = Auth::user()->cars;

    if (!Auth::check()) {
         return redirect()->route('login');
    }

    return view('cars.index', compact('cars'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        request()->validate([
            'brand' => 'required|string|max:70',
            'plate_number' => 'required|string|max:50',
            'model' => 'required|string|max:100',
        ]);

        Car::create([
            'user_id' => Auth::user()->id,
            'brand' => $request->brand,
            'model' => $request->model,
            'plate_number' => $request->plate_number
        ]);

        return redirect()->route('cars.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $car = Car::findOrFail($id);
        return view('cars.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $car = Car::findOrFail($id);
        return view('cars.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        request()->validate([
            'brand' => 'required|string|max:255',
            'plate_number' => 'required|string|max:50',
        ]);
        $car = Car::findOrFail($id);

        $car->update(request()->only('brand', 'plate_number'));

        return redirect()->route('cars.index')->with('success', 'Car updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $car = Car::findOrFail($id);
        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Car deleted!');
    }
}
