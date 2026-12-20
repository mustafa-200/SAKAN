<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceProvider;
use App\Models\ServiceRequest;
use App\Models\SiteNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardServiceProviderController extends Controller
{
    public function index()
    {
        $providers = ServiceProvider::with('service')->withCount([
            'requests',
            'requests as completed_count' => fn ($q) => $q->where('status', 'completed'),
        ])->orderBy('category')->orderBy('name')->get();
        // المستحق والمتحصل من العمولات المثبتة على الطلبات نفسها
        foreach ($providers as $provider) {
            $done = $provider->requests()->where('status', 'completed')->whereNotNull('commission_amount');
            $provider->commission_due = (float) (clone $done)->where('commission_collected', false)->sum('commission_amount');
            $provider->commission_collected_sum = (float) (clone $done)->where('commission_collected', true)->sum('commission_amount');
        }

        return view('Dashboard.providers.index', compact('providers'));
    }

    public function create()
    {
        return view('Dashboard.providers.form', [
            'provider' => new ServiceProvider(['is_active' => true, 'commission_type' => 'percent']),
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        ServiceProvider::create($this->validated($request));

        return redirect()->route('dashboard.providers.index')->with('success', 'مقدم الخدمة اتسجل.');
    }

    public function edit(ServiceProvider $provider)
    {
        return view('Dashboard.providers.form', [
            'provider' => $provider,
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, ServiceProvider $provider)
    {
        $provider->update($this->validated($request));

        return redirect()->route('dashboard.providers.index')->with('success', 'مقدم الخدمة اتعدل. العمولات القديمة المثبتة ما اتغيرتش.');
    }

    public function destroy(ServiceProvider $provider)
    {
        // مقدم له طلبات ما يتمسحش عشان الحسابات ما تضيعش، يتوقف بس
        if ($provider->requests()->exists()) {
            $provider->update(['is_active' => false]);

            return redirect()->route('dashboard.providers.index')
                ->with('success', 'المقدم ده له طلبات وحسابات، فاتوقف بدل ما يتمسح.');
        }
        $provider->delete();

        return redirect()->route('dashboard.providers.index')->with('success', 'مقدم الخدمة اتمسح.');
    }

    public function requests()
    {
        $requests = ServiceRequest::with(['provider', 'user'])->latest()->get();

        return view('Dashboard.providers.requests', compact('requests'));
    }

    public function updateRequest(Request $request, ServiceRequest $serviceRequest)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(ServiceRequest::STATUSES))],
            'job_value' => 'nullable|numeric|min:0|max:1000000',
        ]);

        $jobValue = isset($data['job_value']) && $data['job_value'] !== null
            ? (float) $data['job_value']
            : ($serviceRequest->job_value !== null ? (float) $serviceRequest->job_value : null);

        $update = [
            'status' => $data['status'],
            'job_value' => $jobValue,
            'commission_collected' => $request->boolean('commission_collected'),
        ];

        if ($data['status'] === 'completed') {
            $commission = $serviceRequest->provider->commissionFor($jobValue);
            if ($commission === null) {
                return back()->withErrors([
                    'job_value' => 'الاتفاق نسبة، فدخّل قيمة الشغلانة الفعلية عشان العمولة تتحسب.',
                ])->withInput();
            }
            $update['commission_amount'] = $commission;
        } else {
            // طلب ما تمش ما عليهوش عمولة
            $update['commission_amount'] = null;
            $update['commission_collected'] = false;
        }

        $changed = $serviceRequest->status !== $data['status'];
        $serviceRequest->update($update);

        if ($changed) {
            SiteNotification::send($serviceRequest->user, 'service_request',
                'حالة طلب الخدمة بقت: '.$serviceRequest->statusLabel(),
                $serviceRequest->provider->name, route('home-services.index'));
        }

        return redirect()->route('dashboard.service-requests.index')->with('success', 'الطلب اتحدث.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'name' => 'required|string|max:150',
            'category' => ['required', Rule::in(array_keys(ServiceProvider::CATEGORIES))],
            'description' => 'nullable|string|max:1000',
            'phone' => 'required|string|max:30',
            'area' => 'nullable|string|max:150',
            'price_from' => 'nullable|numeric|min:0|max:1000000',
            'commission_type' => ['required', Rule::in(['percent', 'fixed'])],
            'commission_value' => 'required|numeric|min:0|max:1000000',
        ]);
        if ($data['commission_type'] === 'percent' && (float) $data['commission_value'] > 100) {
            abort(redirect()->back()->withErrors(['commission_value' => 'النسبة ما تزيدش عن 100%.'])->withInput());
        }
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
