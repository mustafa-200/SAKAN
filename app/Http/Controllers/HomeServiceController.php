<?php

namespace App\Http\Controllers;

use App\Models\ServiceProvider;
use App\Models\ServiceRequest;
use App\Models\SiteNotification;
use App\Models\User;
use App\Rules\EgyptianPhone;
use Illuminate\Http\Request;

/**
 * خدمات بعد السكن: الطالب يطلب من الموقع، والطلب بيتسجل عميلًا
 * جايًا من سكني. مقدم الخدمة ما عندوش حساب هنا، فبيانات الطالب
 * ما بتوصلهوش إلا في حدود طلبه هو وعن طريق الإدارة.
 */
class HomeServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceProvider::where('is_active', true)->with('service')->orderBy('category')->orderBy('name');
        if (array_key_exists((string) $request->input('category'), ServiceProvider::CATEGORIES)) {
            $query->where('category', $request->input('category'));
        }
        $providers = $query->get();
        $myRequests = $request->user()
            ? ServiceRequest::with('provider')->where('user_id', $request->user()->id)->latest()->get()
            : collect();

        return view('theme.home-services', compact('providers', 'myRequests'));
    }

    public function store(Request $request, ServiceProvider $provider)
    {
        abort_unless($provider->is_active, 404);

        $data = $request->validate([
            'phone' => ['required', new EgyptianPhone],
            'details' => 'required|string|max:1000',
            'preferred_date' => 'nullable|date|after_or_equal:today',
        ]);

        $serviceRequest = ServiceRequest::create($data + [
            'user_id' => $request->user()->id,
            'service_provider_id' => $provider->id,
            'status' => 'new',
        ]);

        foreach (User::where('role', 'admin')->get() as $admin) {
            SiteNotification::send($admin, 'service_request',
                'طلب خدمة جديد: '.$provider->categoryLabel(),
                $provider->name, route('dashboard.service-requests.index'));
        }

        return redirect()->route('home-services.index')
            ->with('success', 'طلبك وصل. هنكلم مقدم الخدمة ونرجع لك، وحالة الطلب باينة تحت في طلباتك.');
    }
}
