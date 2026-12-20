<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PropertyImage; 
use Illuminate\Support\Facades\Storage; 

class PropertyImageController extends Controller
{
    public function destroy($id)
    {
        $image = PropertyImage::findOrFail($id);

        // حذف الصورة من التخزين
        $path = str_replace('public/', '', $image->image_path);
        if (Storage::disk('public')->exists($path)) {
        Storage::disk('public')->delete($path);
        }

        // حذف السجل من قاعدة البيانات
        $image->delete();

        return redirect()->back()->with('success', 'تم حذف الصورة بنجاح');
    }

}