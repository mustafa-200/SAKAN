<?php

namespace App\Http\Controllers;

use App\Models\Property;

class ParentsController extends Controller
{
    /**
     * صفحة الأهالي: بتتفتح من غير حساب عشان الطالب يبعت رابطها لبلده.
     * بيانات أمان حقيقية بس، واللي ما اتقالش بيتكتب إنه ما اتقالش،
     * ومن غير أي بيانات خاصة عن الساكنين.
     */
    public function show($id)
    {
        $property = Property::visible()->with(['images', 'reviews.user'])
            ->withAvg('reviews', 'rating')->withCount('reviews')
            ->findOrFail($id);

        return view('theme.parents', compact('property'));
    }
}
