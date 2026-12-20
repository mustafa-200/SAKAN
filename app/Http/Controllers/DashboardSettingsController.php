<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Rules\EgyptianPhone;
use Illuminate\Http\Request;

/**
 * إعدادات الموقع للأدمن بس: التليفون والبريد وسعر المعاينة والجامعة.
 *
 * أول مرة الصفحة بتتفتح بالقيم اللي في .env، والحفظ بيكتب في قاعدة
 * البيانات وبيركّب القيم على الإعدادات على طول، فالموقع كله بيسمع
 * التغيير من غير ما حد يلمس ملفات.
 */
class DashboardSettingsController extends Controller
{
    public function edit()
    {
        return view('Dashboard.settings', [
            'phone' => config('site.phone'),
            'email' => config('site.email'),
            'inspectionFee' => config('site.inspection_fee'),
            'university' => config('site.university'),
            'savedBefore' => SiteSetting::query()->exists(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20', new EgyptianPhone],
            'email' => 'required|email:rfc|max:255',
            'inspection_fee' => 'required|numeric|gt:0|max:100000',
            'university_name' => 'required|string|max:255',
            'university_latitude' => 'required|numeric|between:-90,90',
            'university_longitude' => 'required|numeric|between:-180,180',
        ], [
            'email.email' => 'اكتب بريدًا صحيحًا.',
            'inspection_fee.gt' => 'سعر المعاينة لازم يكون أكبر من صفر.',
            'university_latitude.between' => 'خط العرض بيكون من 90- لحد 90.',
            'university_longitude.between' => 'خط الطول بيكون من 180- لحد 180.',
        ], [
            'phone' => 'رقم التليفون',
            'email' => 'البريد',
            'inspection_fee' => 'سعر المعاينة',
            'university_name' => 'اسم الجامعة',
            'university_latitude' => 'خط العرض',
            'university_longitude' => 'خط الطول',
        ]);

        // صفر وصفر مش مكان، ده معناه إن النقطة ما اتختارتش
        if ((float) $data['university_latitude'] === 0.0 && (float) $data['university_longitude'] === 0.0) {
            return back()->withErrors([
                'university_latitude' => 'اختار مكان الجامعة على الخريطة أو اكتب إحداثياتها الحقيقية.',
            ])->withInput();
        }

        SiteSetting::saveMany([
            'phone' => SiteSetting::localPhone($data['phone']),
            'email' => trim($data['email']),
            'inspection_fee' => $data['inspection_fee'],
            'university_name' => trim($data['university_name']),
            'university_latitude' => $data['university_latitude'],
            'university_longitude' => $data['university_longitude'],
        ]);

        // الطلب الحالي نفسه يسمع القيم الجديدة، مش من الطلب اللي جاي بس
        SiteSetting::applyToConfig();

        return redirect()->route('dashboard.settings.edit')
            ->with('success', 'الإعدادات اتحفظت، والموقع شغال بيها من دلوقتي.');
    }
}
