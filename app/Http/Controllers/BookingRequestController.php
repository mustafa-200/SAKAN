<?php

namespace App\Http\Controllers;

use App\Models\BookingRequest;
use App\Models\Property;
use App\Models\SiteNotification;
use App\Models\User;
use App\Rules\EgyptianPhone;
use Illuminate\Http\Request;

class BookingRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = $request->user()->bookingRequests()
            ->with(['property.images', 'property.owner'])
            ->latest()
            ->get();

        return view('theme.my-requests', compact('requests'));
    }

    public function store(Request $request, Property $property)
    {
        abort_if($property->isHidden(), 404);

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20', new EgyptianPhone],
            'move_in_date' => 'nullable|date',
            'message' => 'nullable|string|max:1000',
        ]);

        $alreadyOpen = BookingRequest::where('user_id', $request->user()->id)
            ->where('property_id', $property->id)
            ->whereIn('status', BookingRequest::OPEN_STATUSES)
            ->exists();

        if ($alreadyOpen) {
            return back()
                ->with('error', 'إنت بعت طلب للشقة دي قبل كده ولسه شغال. تابع حالته من صفحة طلباتي، ولو اترفض هتقدر تبعت طلب جديد.')
                ->withInput();
        }

        $booking = $request->user()->bookingRequests()->create($validated + [
            'property_id' => $property->id,
            'status' => 'new',
        ]);

        // الطلب الجديد يخطر مالك الشقة، ولو مش مربوط بحساب يخطر الإدارة
        $ownerUser = $property->owner?->user;
        if ($ownerUser) {
            SiteNotification::send($ownerUser, 'booking_new',
                'طلب حجز جديد على شقتك', $property->title, route('owner.requests.index'));
        } else {
            foreach (User::where('role', 'admin')->get() as $admin) {
                SiteNotification::send($admin, 'booking_new',
                    'طلب حجز جديد', $property->title, route('dashboard.booking-requests.index'));
            }
        }

        return redirect()->route('booking-requests.index')
            ->with('success', 'تم إرسال طلب الحجز. المالك هيتواصل معاك على الرقم اللي سيبته.');
    }
}
