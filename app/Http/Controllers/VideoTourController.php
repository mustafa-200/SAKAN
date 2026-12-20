<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\NotifiesPropertySide;
use App\Models\Property;
use App\Models\VideoTour;
use Illuminate\Http\Request;

class VideoTourController extends Controller
{
    use NotifiesPropertySide;

    public function create(Property $property)
    {
        abort_if($property->isHidden(), 404);

        return view('theme.video-tour', compact('property'));
    }

    public function store(Request $request, Property $property)
    {
        abort_if($property->isHidden(), 404);

        $validated = $request->validate([
            'scheduled_at' => 'required|date|after:now',
            'message' => 'nullable|string|max:1000',
        ]);

        VideoTour::create($validated + [
            'user_id' => $request->user()->id, 'property_id' => $property->id, 'status' => 'new',
        ]);
        $this->notifyPropertySide($property, 'video_tour_new', 'طلب جولة فيديو جديد');

        return redirect()->route('plans.index')
            ->with('success', 'طلب الجولة وصل. لو اتقبل، رابط مكالمة الفيديو هيظهر لك هنا وفي إشعاراتك.');
    }
}
