<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\NotifiesPropertySide;
use App\Models\ListingInterest;
use App\Models\Property;
use App\Models\SiteNotification;
use App\Models\VacantBed;
use App\Rules\EgyptianPhone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VacantBedController extends Controller
{
    use NotifiesPropertySide;

    public function index(Request $request)
    {
        $beds = VacantBed::with('property.images')
            ->where('is_active', true)
            ->whereNull('hidden_at')
            // سرير في شقة مخفية ما يظهرش هو كمان
            ->whereHas('property', fn ($q) => $q->visible())
            ->when(in_array($request->input('gender'), ['male', 'female'], true),
                fn ($q) => $q->whereIn('gender', [$request->input('gender'), 'all']))
            ->when($request->filled('max_price'),
                fn ($q) => $q->where('price', '<=', (float) $request->input('max_price')))
            ->when($request->filled('q'), fn ($q) => $q->whereHas('property',
                fn ($p) => $p->where('location', 'like', '%'.$request->input('q').'%')
                    ->orWhere('title', 'like', '%'.$request->input('q').'%')))
            ->orderBy('price')
            ->get();

        $properties = $request->user()
            ? Property::visible()->orderBy('title')->get(['id', 'title', 'location'])
            : collect();

        return view('theme.beds', compact('beds', 'properties'));
    }

    /** ساكن أو مالك بينزل سرير فاضي في شقة موجودة على الموقع */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // الشقة المخفية ما ينزلش عليها سرير جديد
            'property_id' => ['required', Rule::exists('properties', 'id')->whereNull('hidden_at')],
            'price' => 'required|numeric|min:50|max:50000',
            'gender' => ['required', Rule::in(['male', 'female', 'all'])],
            'residents_count' => 'required|integer|min:1|max:20',
            'residents_faculties' => 'nullable|string|max:255',
            'available_from' => 'required|date',
            'note' => 'nullable|string|max:255',
        ]);

        VacantBed::create($validated + ['user_id' => $request->user()->id, 'is_active' => true]);

        return redirect()->route('beds.index')->with('success', 'السرير اتنشر. اللي مهتم هيبعت لك طلب تواصل وهتشوفه في إشعاراتك.');
    }

    public function interest(Request $request, VacantBed $bed)
    {
        abort_unless($bed->is_active && ! $bed->isHidden() && $bed->property && ! $bed->property->isHidden(), 404);
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20', new EgyptianPhone],
            'message' => 'nullable|string|max:1000',
        ]);

        $open = ListingInterest::where('user_id', $request->user()->id)
            ->where('vacant_bed_id', $bed->id)
            ->whereIn('status', ['new', 'contacted', 'accepted'])->exists();
        if ($open) {
            return back()->with('error', 'إنت بعت طلب للسرير ده قبل كده ولسه شغال. تابعه من صفحة خططي.');
        }

        ListingInterest::create($validated + [
            'user_id' => $request->user()->id,
            'property_id' => $bed->property_id,
            'vacant_bed_id' => $bed->id,
            'kind' => 'bed', 'status' => 'new',
        ]);

        // اللي نزل الإعلان الأول، وبعده مالك الشقة أو الإدارة
        if ($bed->poster && $bed->poster->id !== $request->user()->id) {
            SiteNotification::send($bed->poster, 'bed_interest', 'طالب مهتم بالسرير الفاضي',
                $bed->property?->title, route('manage.extra.index'));
        } else {
            $this->notifyPropertySide($bed->property, 'bed_interest', 'طلب جديد على سرير فاضي');
        }

        return redirect()->route('plans.index')->with('success', 'طلبك وصل. هيتواصلوا معاك على الرقم اللي سيبته.');
    }
}
