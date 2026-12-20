<?php

namespace App\Http\Controllers;

use App\Models\BookingRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OwnerRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = $this->ownRequests($request)
            ->with(['user', 'property.images'])
            ->when(in_array($request->input('status'), BookingRequest::STATUSES, true),
                fn ($query) => $query->where('status', $request->input('status')))
            ->latest()
            ->get();

        return view('owner.requests', compact('requests'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(BookingRequest::STATUSES)],
        ]);

        // طلب على شقة مالك تاني بيطلع 404
        $this->ownRequests($request)->findOrFail($id)->changeStatus($validated['status']);

        return back()->with('success', 'تم تحديث حالة الطلب.');
    }

    protected function ownRequests(Request $request)
    {
        return BookingRequest::whereHas('property',
            fn ($query) => $query->where('owner_id', $request->user()->owner->id));
    }
}
