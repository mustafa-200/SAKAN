<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardAdvertisementController extends Controller
{
    public function index()
    {
        $ads = Advertisement::orderBy('sort_order')->orderByDesc('id')->get();

        return view('Dashboard.ads.index', compact('ads'));
    }

    public function create()
    {
        return view('Dashboard.ads.form', ['ad' => new Advertisement(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('ads', 'public');
        }
        Advertisement::create($data);

        return redirect()->route('dashboard.ads.index')->with('success', 'الإعلان اتسجل.');
    }

    public function edit(Advertisement $ad)
    {
        return view('Dashboard.ads.form', compact('ad'));
    }

    public function update(Request $request, Advertisement $ad)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            if ($ad->image_path) {
                Storage::disk('public')->delete($ad->image_path);
            }
            $data['image_path'] = $request->file('image')->store('ads', 'public');
        }
        $ad->update($data);

        return redirect()->route('dashboard.ads.index')->with('success', 'الإعلان اتعدل.');
    }

    public function destroy(Advertisement $ad)
    {
        if ($ad->image_path) {
            Storage::disk('public')->delete($ad->image_path);
        }
        $ad->delete();

        return redirect()->route('dashboard.ads.index')->with('success', 'الإعلان اتمسح.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'business_name' => 'required|string|max:150',
            'offer_text' => 'required|string|max:255',
            'student_discount' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:3072',
            // روابط ويب بس، عشان الدوسة ما توديش لحتة غريبة
            'link_url' => 'nullable|url:http,https|max:500',
            'phone' => 'nullable|string|max:30',
            'starts_on' => 'required|date',
            'ends_on' => 'required|date|after_or_equal:starts_on',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'agreed_amount' => 'nullable|numeric|min:0|max:1000000',
        ], [
            'ends_on.after_or_equal' => 'تاريخ النهاية لازم يكون بعد البداية أو في نفس اليوم.',
            'link_url.url' => 'الرابط لازم يكون رابط ويب كامل.',
        ]);
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
