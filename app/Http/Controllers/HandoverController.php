<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\NotifiesPropertySide;
use App\Models\ListingInterest;
use App\Models\Property;
use App\Rules\EgyptianPhone;
use Illuminate\Http\Request;

class HandoverController extends Controller
{
    use NotifiesPropertySide;

    /** شقق هتفضى في تاريخ جاي، قبل ما تنزل السوق */
    public function index()
    {
        $properties = Property::visible()->with('images')
            ->withAvg('reviews', 'rating')->withCount('reviews')
            ->whereNotNull('vacant_from')
            ->where('vacant_from', '>=', today())
            ->orderBy('vacant_from')
            ->get();

        return view('theme.soon-vacant', compact('properties'));
    }

    /** الأدمن أو مالك الشقة بيعلن تاريخ فضيانها */
    public function announce(Request $request, Property $property)
    {
        abort_unless($this->canManageProperty($request->user(), $property), 404);
        $validated = $request->validate([
            'vacant_from' => 'required|date|after_or_equal:today',
        ]);
        $property->update($validated);

        return redirect()->route('handover.index')->with('success', 'الشقة بقت ظاهرة في هتفضى قريب بسعرها الحالي.');
    }

    public function interest(Request $request, Property $property)
    {
        abort_if($property->isHidden(), 404);
        abort_unless($property->vacant_from && $property->vacant_from->gte(today()), 404);
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20', new EgyptianPhone],
            'message' => 'nullable|string|max:1000',
        ]);

        $open = ListingInterest::where('user_id', $request->user()->id)
            ->where('property_id', $property->id)->where('kind', 'handover')
            ->whereIn('status', ['new', 'contacted', 'accepted'])->exists();
        if ($open) {
            return back()->with('error', 'اهتمامك بالشقة دي متسجل قبل كده. تابعه من صفحة خططي.');
        }

        ListingInterest::create($validated + [
            'user_id' => $request->user()->id, 'property_id' => $property->id,
            'kind' => 'handover', 'status' => 'new',
        ]);
        $this->notifyPropertySide($property, 'handover_interest', 'طالب مهتم بشقة هتفضى قريب');

        return redirect()->route('plans.index')->with('success', 'اهتمامك اتسجل قبل ما الشقة تنزل السوق.');
    }
}
