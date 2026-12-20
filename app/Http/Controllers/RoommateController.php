<?php

namespace App\Http\Controllers;

use App\Rules\EgyptianPhone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoommateController extends Controller
{
    public function index(Request $request)
    {
        $profile = $request->user()->roommateProfile;
        // الاقتراحات للي عمل ملف بس، والزائر أصلًا ما بيوصلش هنا
        $suggestions = $profile ? $profile->suggestions() : collect();

        return view('theme.roommates', compact('profile', 'suggestions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gender' => ['required', Rule::in(['male', 'female'])],
            'faculty' => 'required|string|max:120',
            'budget' => 'required|integer|min:200|max:50000',
            'area' => 'nullable|string|max:120',
            'bio' => 'nullable|string|max:500',
            'contact_phone' => ['nullable', 'string', 'max:20', new EgyptianPhone],
        ], [], [
            'gender' => 'شباب ولا بنات', 'faculty' => 'الكلية أو التخصص',
            'budget' => 'الميزانية', 'area' => 'المنطقة', 'bio' => 'النبذة',
            'contact_phone' => 'رقم التواصل',
        ]);

        $showContact = $request->boolean('show_contact') && ! empty($validated['contact_phone']);

        $request->user()->roommateProfile()->updateOrCreate([], array_merge($validated, [
            'smoking' => $request->boolean('smoking'),
            'prefers_quiet' => $request->boolean('prefers_quiet'),
            'is_visible' => $request->boolean('is_visible'),
            'show_contact' => $showContact,
            // رقم من غير إذن إظهار ما يتخزنش أصلًا
            'contact_phone' => $showContact ? $validated['contact_phone'] : null,
        ]));

        return redirect()->route('roommates.index')
            ->with('success', 'ملفك اتحفظ. دي الاقتراحات القريبة منك لو موجودة.');
    }

    public function destroy(Request $request)
    {
        $request->user()->roommateProfile()->delete();

        return redirect()->route('roommates.index')->with('success', 'ملف شريك السكن اتمسح.');
    }
}
