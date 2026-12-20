<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Place;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('places')->paginate(10);
        return view('Dashboard.services.index', compact('services'));
    }

    public function create()
    {
        $places = Place::all(); // جلب كل الأماكن
        return view('Dashboard.services.create', compact('places'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'rating' => 'required|numeric|min:0|max:5',
            'location' => 'required|string|max:255',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'place_ids' => 'nullable|array',
            'place_ids.*' => 'exists:places,id',
        ]);

        // التعامل مع رفع الصورة
        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('services', 'public');
            $validated['image_path'] = $imagePath;
        }

        // إنشاء الخدمة
        $service = Service::create($validated);

        // ربط الأماكن المختارة، من غير تكرار الزوج نفسه
        $service->places()->sync(array_unique($validated['place_ids'] ?? []));

        return redirect()->route('services.index')->with('success', 'تم إضافة الخدمة بنجاح');
    }

    public function show(Service $service)
    {
        $service->load('places');
        return view('Dashboard.services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        $places = Place::all();
        $service->load('places');
        return view('Dashboard.services.edit', compact('service', 'places'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'rating' => 'required|numeric|min:0|max:5',
            'location' => 'required|string|max:255',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'place_ids' => 'nullable|array',
            'place_ids.*' => 'exists:places,id',
        ]);

        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('services', 'public');
            $validated['image_path'] = $imagePath;
        } else {
            $validated['image_path'] = $service->image_path;
        }

        $service->update($validated);
        $service->places()->sync(array_unique($request->input('place_ids', [])));

        return redirect()->route('services.index')->with('success', 'تم تحديث الخدمة بنجاح');
    }

    public function destroy(Service $service)
    {
        $service->places()->detach();
        $service->delete();
        return redirect()->route('services.index')->with('success', 'تم حذف الخدمة بنجاح');
    }
}