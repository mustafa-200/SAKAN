<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        // المخفية بتتشال من العرض، ولو رجعت ظاهرة بترجع للمفضلة زي ما كانت
        $properties = $request->user()->favoriteProperties()
            ->visible()
            ->with(['images', 'owner'])
            ->orderByDesc('favorites.created_at')
            ->get();

        return view('theme.favorites', compact('properties'));
    }

    public function toggle(Request $request, Property $property)
    {
        $favorite = $request->user()->favorites()
            ->where('property_id', $property->id)
            ->first();

        if ($favorite) {
            $favorite->delete();

            return back()->with('success', 'تمت إزالة الشقة من المفضلة.');
        }

        abort_if($property->isHidden(), 404);

        $request->user()->favorites()->create(['property_id' => $property->id]);

        return back()->with('success', 'تمت إضافة الشقة للمفضلة.');
    }
}
