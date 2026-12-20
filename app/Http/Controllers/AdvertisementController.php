<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;

/** عروض الطلبة للزائر، وعدّ دوسات الإعلان قبل ما يروح للمعلن */
class AdvertisementController extends Controller
{
    public function offers()
    {
        $ads = Advertisement::live()->get();
        // الظهور في صفحة العروض مشاهدة زي ظهور السلايدر بالظبط
        Advertisement::whereIn('id', $ads->pluck('id'))->increment('views_count');

        return view('theme.student-offers', compact('ads'));
    }

    public function click(Advertisement $advertisement)
    {
        // الإعلان الموقوف أو المنتهي مش موجود للزائر، ولا عدّاده بيزيد
        abort_unless($advertisement->isLive(), 404);

        $advertisement->increment('clicks_count');

        if ($advertisement->link_url) {
            return redirect()->away($advertisement->link_url);
        }
        if ($advertisement->phone) {
            return redirect('tel:'.$advertisement->phone);
        }

        return redirect()->route('offers.index');
    }
}
