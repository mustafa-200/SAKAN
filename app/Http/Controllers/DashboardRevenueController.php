<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\InspectionRequest;
use App\Models\ServiceProvider;
use App\Models\ServiceRequest;

/**
 * محاسبة مصادر الدخل الثلاثة في مكان واحد. أرقام مسجلة في الموقع
 * بس: قيم إعلانات متفق عليها، وعمولات مثبتة على طلبات تمت،
 * ومعاينات خلصت. مفيش دفع إلكتروني، فالتحصيل نفسه بره الموقع.
 */
class DashboardRevenueController extends Controller
{
    public function index()
    {
        $ads = Advertisement::orderBy('sort_order')->get();
        $providers = ServiceProvider::withCount([
            'requests',
            'requests as completed_count' => fn ($q) => $q->where('status', 'completed'),
        ])->orderBy('name')->get();
        foreach ($providers as $provider) {
            $done = $provider->requests()->where('status', 'completed')->whereNotNull('commission_amount');
            $provider->commission_due = (float) (clone $done)->where('commission_collected', false)->sum('commission_amount');
            $provider->commission_collected_sum = (float) (clone $done)->where('commission_collected', true)->sum('commission_amount');
        }

        $doneInspections = InspectionRequest::where('status', 'done');

        return view('Dashboard.revenue', [
            'ads' => $ads,
            'providers' => $providers,
            'adsLive' => $ads->filter->isLive()->count(),
            'adsAgreed' => (float) $ads->sum('agreed_amount'),
            'commissionDue' => (float) ServiceRequest::where('status', 'completed')
                ->where('commission_collected', false)->sum('commission_amount'),
            'commissionCollected' => (float) ServiceRequest::where('status', 'completed')
                ->where('commission_collected', true)->sum('commission_amount'),
            'serviceClients' => ServiceRequest::count(),
            'inspectionsDone' => (clone $doneInspections)->count(),
            'inspectionsFees' => (float) (clone $doneInspections)->sum('fee'),
            'inspectionsOpen' => InspectionRequest::whereIn('status', ['new', 'scheduled'])->count(),
        ]);
    }
}
