<?php

namespace App\Http\Controllers;

use App\Models\InspectionRequest;
use App\Models\SiteNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardInspectionController extends Controller
{
    public function index()
    {
        $inspections = InspectionRequest::with(['property', 'user'])->latest()->get();

        return view('Dashboard.inspections.index', compact('inspections'));
    }

    public function edit(InspectionRequest $inspection)
    {
        $inspection->load(['property.owner', 'user']);

        return view('Dashboard.inspections.form', compact('inspection'));
    }

    public function update(Request $request, InspectionRequest $inspection)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(InspectionRequest::STATUSES))],
            'result' => ['nullable', Rule::in(array_keys(InspectionRequest::RESULTS))],
            'report_notes' => 'nullable|string|max:5000',
            'images' => 'nullable|array|max:12',
            'images.*' => 'image|mimes:jpeg,png,webp|max:5120',
        ]);

        if ($data['status'] === 'done' && empty($data['result']) && ! $inspection->result) {
            return back()->withErrors(['result' => 'التقرير الجاهز لازم له نتيجة: مطابقة أو فيها ملاحظات.'])->withInput();
        }

        // صور التقرير خاصة، فبتتخزن في التخزين الخاص مش العام
        $images = $inspection->report_images ?? [];
        foreach ($request->file('images', []) as $file) {
            $images[] = $file->store('inspections/'.$inspection->id, 'local');
        }

        $wasDone = $inspection->status === 'done';
        $inspection->update([
            'status' => $data['status'],
            'result' => $data['result'] ?? $inspection->result,
            'report_notes' => $data['report_notes'] ?? $inspection->report_notes,
            'report_images' => $images,
            'reported_at' => $data['status'] === 'done' ? ($inspection->reported_at ?? now()) : $inspection->reported_at,
        ]);

        if ($data['status'] === 'done' && ! $wasDone) {
            SiteNotification::send($inspection->user, 'inspection',
                'تقرير المعاينة جاهز', $inspection->property->title,
                route('inspections.show', $inspection));
        }

        return redirect()->route('dashboard.inspections.index')->with('success', 'طلب المعاينة اتحدث.');
    }
}
