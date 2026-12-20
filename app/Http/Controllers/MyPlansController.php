<?php

namespace App\Http\Controllers;

use App\Models\ListingInterest;
use App\Models\ShortStay;
use App\Models\VideoTour;
use Illuminate\Http\Request;

class MyPlansController extends Controller
{
    /** كل خطط الطالب في مكان واحد: جولات، ليالي امتحانات، واهتمامات */
    public function index(Request $request)
    {
        $id = $request->user()->id;
        $tours = VideoTour::with('property')->where('user_id', $id)->latest()->get();
        $stays = ShortStay::with('property')->where('user_id', $id)->latest()->get();
        $interests = ListingInterest::with(['property', 'bed'])->where('user_id', $id)->latest()->get();

        return view('theme.my-plans', compact('tours', 'stays', 'interests'));
    }
}
