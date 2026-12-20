<?php

namespace App\Http\Controllers;

use App\Models\InspectionRequest;
use App\Models\Property;
use App\Models\SiteNotification;
use App\Models\User;
use App\Rules\EgyptianPhone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * معاينة موثقة اختيارية. السعر من إعداد واحد وبيتثبت في الطلب،
 * والدفع بره الموقع لحد ما تتوصل بوابة دفع. التقرير وصوره
 * لصاحب الطلب بس، والصور في تخزين خاص بتتقدم من هنا بعد التحقق.
 */
class InspectionController extends Controller
{
    public function create(Property $property)
    {
        abort_if($property->isHidden(), 404);

        return view('theme.inspection-create', [
            'property' => $property,
            'fee' => (float) config('site.inspection_fee'),
        ]);
    }

    public function store(Request $request, Property $property)
    {
        abort_if($property->isHidden(), 404);

        $data = $request->validate([
            'phone' => ['required', new EgyptianPhone],
            'notes' => 'nullable|string|max:1000',
        ]);

        $inspection = InspectionRequest::create($data + [
            'user_id' => $request->user()->id,
            'property_id' => $property->id,
            'fee' => (float) config('site.inspection_fee'),
            'status' => 'new',
        ]);

        foreach (User::where('role', 'admin')->get() as $admin) {
            SiteNotification::send($admin, 'inspection', 'طلب معاينة موثقة جديد',
                $property->title, route('dashboard.inspections.index'));
        }

        return redirect()->route('inspections.show', $inspection)
            ->with('success', 'طلب المعاينة وصل. هنكلمك نرتب المعاد والدفع بره الموقع.');
    }

    public function index(Request $request)
    {
        $inspections = InspectionRequest::with('property')
            ->where('user_id', $request->user()->id)->latest()->get();

        return view('theme.inspections', compact('inspections'));
    }

    public function show(Request $request, InspectionRequest $inspection)
    {
        // صاحب الطلب بس. غيره يشوف 404، حتى وجود الطلب ما يبانش
        abort_unless($inspection->user_id === $request->user()->id, 404);
        $inspection->load('property.owner');

        return view('theme.inspection-show', compact('inspection'));
    }

    public function image(Request $request, InspectionRequest $inspection, int $index)
    {
        abort_unless(
            $inspection->user_id === $request->user()->id || $request->user()->role === 'admin',
            404
        );
        $path = ($inspection->report_images ?? [])[$index] ?? null;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }
}
