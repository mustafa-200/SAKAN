<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\NotifiesPropertySide;
use App\Models\Property;
use App\Models\ShortStay;
use App\Rules\EgyptianPhone;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ShortStayController extends Controller
{
    use NotifiesPropertySide;

    public function index(Request $request)
    {
        $checkIn = $request->filled('check_in') ? Carbon::parse($request->input('check_in')) : null;
        $checkOut = $request->filled('check_out') ? Carbon::parse($request->input('check_out')) : null;
        $datesOk = $checkIn && $checkOut && $checkOut->gt($checkIn);
        $nights = $datesOk ? $checkIn->diffInDays($checkOut) : null;

        $properties = Property::visible()->with('images')
            ->withAvg('reviews', 'rating')->withCount('reviews')
            ->whereNotNull('nightly_price')
            ->when(in_array($request->input('gender'), ['male', 'female'], true),
                fn ($q) => $q->whereIn('gender', [$request->input('gender'), 'all']))
            ->orderBy('nightly_price')
            ->get();

        if ($datesOk) {
            // اللي محجوز ومقبول في التواريخ دي ما يتعرضش أصلًا
            $properties = $properties->reject(
                fn ($p) => ShortStay::hasAcceptedOverlap($p->id, $checkIn, $checkOut)
            )->values();
        }

        return view('theme.exam-nights', compact('properties', 'checkIn', 'checkOut', 'nights', 'datesOk'));
    }

    public function store(Request $request, Property $property)
    {
        abort_if($property->isHidden(), 404);
        abort_unless($property->nightly_price, 404);
        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'phone' => ['required', 'string', 'max:20', new EgyptianPhone],
        ]);

        $in = Carbon::parse($validated['check_in']);
        $out = Carbon::parse($validated['check_out']);
        $nights = $in->diffInDays($out);
        if ($nights > 60) {
            return back()->withErrors(['check_out' => 'الإقامة القصيرة لحد 60 ليلة. للإيجار الطويل استخدم طلب الحجز العادي.'])->withInput();
        }
        if (ShortStay::hasAcceptedOverlap($property->id, $in, $out)) {
            return redirect()->route('short-stays.index')->with('error', 'الوحدة دي محجوزة ومقبولة في التواريخ دي. جرّب تواريخ تانية.')->withInput();
        }

        ShortStay::create([
            'user_id' => $request->user()->id, 'property_id' => $property->id,
            'check_in' => $in, 'check_out' => $out, 'nights' => $nights,
            'total_price' => ShortStay::priceFor($property, $nights),
            'phone' => $validated['phone'], 'status' => 'new',
        ]);
        $this->notifyPropertySide($property, 'short_stay_new', 'طلب ليالي امتحانات جديد');

        return redirect()->route('plans.index')
            ->with('success', 'طلب الإقامة وصل. ده طلب تواصل من غير دفع إلكتروني، والتأكيد بيتم مع المالك.');
    }
}
