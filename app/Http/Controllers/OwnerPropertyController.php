<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesPropertyForm;
use Illuminate\Http\Request;

/**
 * شقق المالك اللي داخل بحسابه. كل بحث هنا مربوط بسجل المالك بتاعه،
 * فشقة مالك تاني بتطلع 404 حتى لو الرقم اتكتب في الرابط بإيده.
 */
class OwnerPropertyController extends Controller
{
    use ManagesPropertyForm;

    public function index(Request $request)
    {
        $properties = $request->user()->owner->properties()
            ->with('images')
            ->withCount('bookingRequests')
            ->latest()
            ->get();

        return view('owner.properties.index', compact('properties'));
    }

    public function create()
    {
        $property = null;

        return view('owner.properties.form', compact('property'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->propertyRules(creating: true, withOwner: false));

        $property = $request->user()->owner->properties()
            ->create($this->propertyData($validated));

        $this->storePropertyImages($request, $property);

        return redirect()->route('owner.properties.index')
            ->with('success', 'تم نشر الشقة بنجاح.');
    }

    public function edit(Request $request, $id)
    {
        $property = $this->ownProperty($request, $id);

        return view('owner.properties.form', compact('property'));
    }

    public function update(Request $request, $id)
    {
        $property = $this->ownProperty($request, $id);

        $validated = $request->validate($this->propertyRules(creating: false, withOwner: false));

        $property->update($this->propertyData($validated));
        $this->deleteSelectedImages($request, $property);
        $this->storePropertyImages($request, $property);

        return redirect()->route('owner.properties.index')
            ->with('success', 'تم تحديث الشقة بنجاح.');
    }

    public function destroy(Request $request, $id)
    {
        $property = $this->ownProperty($request, $id);

        $this->deleteAllPropertyImages($property);
        $property->delete();

        return redirect()->route('owner.properties.index')
            ->with('success', 'تم حذف الشقة بنجاح.');
    }

    protected function ownProperty(Request $request, $id)
    {
        return $request->user()->owner->properties()
            ->with('images')
            ->findOrFail($id);
    }
}
