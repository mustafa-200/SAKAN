<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tenants' => 'nullable|integer',
            'price' => 'required|numeric',
            'location' => 'nullable|string',
            'rooms' => 'nullable|integer',
            'bathroom' => 'nullable|integer',
            'owner' => 'nullable|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $property = Property::findOrFail($id);

        // تحديث البيانات الأساسية
        $property->update([
            'title' => $request->title,
            'description' => $request->description,
            'tenants' => $request->tenants,
            'price' => $request->price,
            'location' => $request->location,
            'rooms' => $request->rooms,
            'bathroom' => $request->bathroom,
            'owner' => $request->owner,
        ]);

        // رفع الصور الجديدة
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                $imageName = time() . '_' . $imageFile->getClientOriginalName();
                $path = $imageFile->store('property_images', 'public');
                $property->images()->create([
                 'image_path' => $path,]);
            }
        }

        return redirect()->route('dashboard.properties.edit', $property->id)->with('success', 'تم تحديث العقار بنجاح');
    }
}
