<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function index()
    {
        $places = Place::paginate(10);
        return view('Dashboard.places.index', compact('places'));
    }

    public function create()
    {
        return view('Dashboard.places.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Place::create($request->all());
        return redirect()->route('places.index')->with('success', 'تم إضافة المكان بنجاح');
    }

    public function show(Place $place)
    {
        $place->load('services');
        return view('Dashboard.places.show', compact('place'));
    }

    public function edit(Place $place)
    {
        return view('Dashboard.places.edit', compact('place'));
    }

    public function update(Request $request, Place $place)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $place->update($request->all());
        return redirect()->route('places.index')->with('success', 'تم تحديث المكان بنجاح');
    }

    public function destroy(Place $place)
    {
        $place->delete();
        return redirect()->route('places.index')->with('success', 'تم حذف المكان بنجاح');
    }
}
