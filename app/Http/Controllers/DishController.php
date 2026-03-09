<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Dish::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);
        $dish = Dish::create($validatedData);
        return response()->json($dish, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id)
    {
        $dish=Dish::findorFail($id);
        $validatedData = request()->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'category' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
        ]);
        $dish->update($validatedData);
        return response()->json($dish, 200);
    }
    public function search($query)
    {
        $dishes = Dish::where('name', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->orWhere('category', 'like', "%$query%")
            ->get();
        return response()->json($dishes);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dish=Dish::findorFail($id);
        $dish->delete();
        return response()->json("Sikeresen törölve");
    }
}
