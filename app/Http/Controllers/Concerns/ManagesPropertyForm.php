<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * تحقق وصور الشقة في مكان واحد، عشان الأدمن والمالك يمشوا بنفس القواعد.
 */
trait ManagesPropertyForm
{
    protected function propertyRules(bool $creating, bool $withOwner): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tenants' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0|max:9999999',
            'location' => 'required|string|max:255',
            'rooms' => 'required|integer|min:1',
            'bathroom' => 'required|integer|min:1',
            'gender' => ['nullable', Rule::in(Property::GENDERS)],
            'unit_type' => ['nullable', Rule::in(Property::UNIT_TYPES)],
            'is_available' => 'nullable|boolean',
            'is_furnished' => 'nullable|boolean',
            'deposit' => 'nullable|numeric|min:0|max:99999999',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'vacant_from' => 'nullable|date|after_or_equal:today',
            'nightly_price' => 'nullable|numeric|min:0|max:50000',
            'weekly_price' => 'nullable|numeric|min:0|max:200000',
            // فاضية معناها لسه ما اتقالتش، فمش checkbox بيجبر إجابة
            'has_supervisor' => 'nullable|boolean',
            'has_security_gate' => 'nullable|boolean',
            'house_rules' => 'nullable|string|max:2000',
            // صورة واحدة على الأقل عند الإنشاء، والإضافات اختيارية في التعديل
            'images' => $creating ? 'required|array|min:1' : 'sometimes|nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'deleted_images' => 'sometimes|array',
            'deleted_images.*' => 'integer',
        ];

        if ($withOwner) {
            $rules['owner_id'] = 'required|exists:owners,id';
        }

        return $rules;
    }

    /**
     * البيانات اللي تتسجل في جدول properties بس.
     * الحقول الاختيارية اللي ما اتبعتتش بنسيبها لقيم قاعدة البيانات
     * الافتراضية عند الإنشاء، ولقيمتها الحالية عند التعديل.
     * عشان كده أي checkbox في النموذج لازم يبقى قبله hidden بقيمة 0.
     */
    protected function propertyData(array $validated): array
    {
        unset($validated['images'], $validated['deleted_images']);

        foreach (['gender', 'unit_type', 'is_available', 'is_furnished'] as $field) {
            if (!array_key_exists($field, $validated) || $validated[$field] === null) {
                unset($validated[$field]);
            }
        }

        return $validated;
    }

    protected function storePropertyImages(Request $request, Property $property): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        // المجلد برقم الشقة مش عنوانها: شقتين بنفس العنوان ما يشاركوش مجلد،
        // وتعديل العنوان ما بينقلش حاجة. الصور القديمة بتفضل بمساراتها.
        foreach ($request->file('images') as $image) {
            $path = $image->store("property_images/{$property->id}", 'public_disk');
            PropertyImage::create([
                'property_id' => $property->id,
                'image_path' => $path,
            ]);
        }
    }

    /**
     * حذف صور محددة من الشقة دي بس، رقم صورة بتاع شقة تانية بيتم تجاهله.
     */
    protected function deleteSelectedImages(Request $request, Property $property): void
    {
        if (!$request->filled('deleted_images')) {
            return;
        }

        $images = $property->images()->whereIn('id', $request->input('deleted_images'))->get();

        foreach ($images as $image) {
            Storage::disk('public_disk')->delete($image->image_path);
            $image->delete();
        }
    }

    /**
     * حذف ملفات صور الشقة بالمسارات المسجلة ليها هي بس،
     * مش مجلد عنوان ممكن يكون مشترك مع شقة تانية.
     */
    protected function deleteAllPropertyImages(Property $property): void
    {
        foreach ($property->images as $image) {
            Storage::disk('public_disk')->delete($image->image_path);
        }

        // مجلد الرقم بتاع الشقة دي لوحدها، فآمن يتشال بعد ملفاته
        Storage::disk('public_disk')->deleteDirectory("property_images/{$property->id}");
        $property->images()->delete();
    }
}
