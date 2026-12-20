<?php

namespace App\Http\Controllers;

use App\Models\BookingRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardBookingRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = BookingRequest::with(['user', 'property.owner', 'property.images'])
            ->when(in_array($request->input('status'), BookingRequest::STATUSES, true),
                fn ($query) => $query->where('status', $request->input('status')))
            ->latest()
            ->get();

        return view('Dashboard.booking-requests.index', compact('requests'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(BookingRequest::STATUSES)],
        ]);

        BookingRequest::findOrFail($id)->changeStatus($validated['status']);

        return back()->with('success', 'تم تحديث حالة الطلب.');
    }
}
