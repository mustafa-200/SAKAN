<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Advertisement;
use App\Models\Contact;
use App\Models\Property;
use App\Models\Service;
use App\Models\Place;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index()
    {
        // العدد اللي الطالب شايفه هو الظاهر له فعلًا
        $propertiesCount = Property::visible()->count();
        $servicesCount = Service::count();
        $contactsCount = Contact::count();
        $ownersCount = \App\Models\Owner::count();
        $usersCount = \App\Models\User::count();
        $placesCount = Place::count();

        $properties = Property::visible()->with(['images', 'owner'])->withAvg('reviews', 'rating')->withCount('reviews')->latest()->take(4)->get();
        $services = Service::with('places')->take(4)->get(); // جلب أول 4 خدمات فقط

        // إعلانات شغالة بس، وكل تحميل للرئيسية مشاهدة حقيقية
        // للإعلانات اللي ظهرت فيه. مفيش إعلانات يعني مفيش قسم أصلًا
        $ads = Advertisement::live()->get();
        if ($ads->isNotEmpty()) {
            Advertisement::whereIn('id', $ads->pluck('id'))->increment('views_count');
        }

        return view('theme.index', compact('properties', 'services', 'ads', 'propertiesCount', 'servicesCount', 'contactsCount', 'ownersCount', 'usersCount', 'placesCount'));
    }

    public function properties(Request $request)
    {
        $query = Property::visible()->with(['images', 'owner'])->withAvg('reviews', 'rating')->withCount('reviews');

        if ($request->filled('q')) {
            $term = '%' . $request->input('q') . '%';
            $query->where(fn ($q) => $q->where('title', 'like', $term)
                ->orWhere('description', 'like', $term)
                ->orWhere('location', 'like', $term));
        }

        // قيم بره القوائم المعروفة بتتجاهل بدل ما ترجع نتيجة فاضية من غير سبب
        if (in_array($request->input('gender'), Property::GENDERS, true)) {
            $query->where('gender', $request->input('gender'));
        }

        if (in_array($request->input('unit_type'), Property::UNIT_TYPES, true)) {
            $query->where('unit_type', $request->input('unit_type'));
        }

        if ($request->boolean('available')) {
            $query->where('is_available', true);
        }

        if ($request->boolean('furnished')) {
            $query->where('is_furnished', true);
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        match ($request->input('sort')) {
            'price_asc' => $query->orderBy('price')->latest(),
            'price_desc' => $query->orderByDesc('price')->latest(),
            'nearest' => $query->nearestToUniversity(),
            default => $query->latest(),
        };

        $properties = $query->paginate(12)->withQueryString();

        return view('theme.properties', compact('properties'));
    }

    public function showProperties($id)
    {
        // المخفية بترد 404 زي اللي مش موجودة، واللوحة والمالك بس اللي شايفينها
        $property = Property::visible()->with(['images', 'owner', 'reviews.user'])->findOrFail($id);
        return view('theme.property-details', compact('property'));
    }

    public function services(Request $request)
    {
        $query = Service::with('places');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled('location')) {
            $query->where('location', $request->input('location'));
        }

        if ($request->filled('rating')) {
            $query->where('rating', '>=', $request->input('rating'));
        }

        if ($request->filled('place')) {
            $query->whereHas('places', function ($q) use ($request) {
                $q->where('name', $request->input('place'));
            });
        }

        $services = $query->get();
        $locations = Service::distinct()->pluck('location');
        $places = Place::all()->pluck('name');

        return view('theme.services', compact('services', 'locations', 'places'));
    }

    public function PropertyDetails($id)
    {
        // المخفية بترد 404 زي اللي مش موجودة، واللوحة والمالك بس اللي شايفينها
        $property = Property::visible()->with(['images', 'owner', 'reviews.user'])->findOrFail($id);
        return view('theme.property-details', compact('property'));
    }

    public function serviceDetails($id)
    {
        $service = Service::with('places')->findOrFail($id);
        return view('theme.service-details', compact('service'));
    }

    public function register()
    {
        return view('theme.register');
    }

    public function contact()
    {
        return view('theme.contact');
    }

    public function store(StoreContactRequest $request)
    {
        $validatedData = $request->validated();
        Contact::create($validatedData);
        return back()->with('status', 'تم إرسال رسالتك سنقوم بالرد في اقرب وقت ممكن');
    }
}
