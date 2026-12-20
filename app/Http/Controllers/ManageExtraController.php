<?php

namespace App\Http\Controllers;

use App\Models\ListingInterest;
use App\Models\ShortStay;
use App\Models\SiteNotification;
use App\Models\VideoTour;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ManageExtraController extends Controller
{
    /**
     * إدارة الجولات وليالي الامتحانات والاهتمامات.
     * الأدمن يشوف الكل، والمالك شققه بس، واللي نزل سرير يشوف طلباته.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' || $user->owner
            || ListingInterest::whereHas('bed', fn ($q) => $q->where('user_id', $user->id))->exists(), 404);

        $tours = $this->scope($request, VideoTour::with(['user', 'property']))->latest()->get();
        $stays = $this->scope($request, ShortStay::with(['user', 'property']))->latest()->get();
        $interests = ListingInterest::with(['user', 'property', 'bed'])
            ->when($user->role !== 'admin', function ($q) use ($user) {
                $q->where(function ($inner) use ($user) {
                    $inner->whereHas('bed', fn ($b) => $b->where('user_id', $user->id));
                    if ($user->owner) {
                        $inner->orWhereHas('property', fn ($p) => $p->where('owner_id', $user->owner->id));
                    }
                });
            })
            ->latest()->get();

        return view('theme.manage-extra', compact('tours', 'stays', 'interests'));
    }

    public function update(Request $request, string $type, $id)
    {
        $models = [
            'tour' => [VideoTour::class, VideoTour::STATUSES, VideoTour::STATUS_LABELS, 'جولة الفيديو'],
            'stay' => [ShortStay::class, ShortStay::STATUSES, ShortStay::STATUS_LABELS, 'ليالي الامتحانات'],
            'interest' => [ListingInterest::class, ListingInterest::STATUSES, ListingInterest::STATUS_LABELS, 'طلبك'],
        ];
        abort_unless(isset($models[$type]), 404);
        [$class, $statuses, $labels, $label] = $models[$type];

        $validated = $request->validate(['status' => ['required', Rule::in($statuses)]]);
        $status = $validated['status'];

        $query = $class::with(['user', 'property']);
        if ($type === 'interest' && $request->user()->role !== 'admin') {
            $user = $request->user();
            $query->where(function ($q) use ($user) {
                $q->whereHas('bed', fn ($b) => $b->where('user_id', $user->id));
                if ($user->owner) {
                    $q->orWhereHas('property', fn ($p) => $p->where('owner_id', $user->owner->id));
                }
            });
            $item = $query->findOrFail($id);
        } else {
            $item = $this->scope($request, $query)->findOrFail($id);
        }

        // قبول إقامة بيتداخل مع مقبول تاني على نفس الوحدة يتمنع
        if ($type === 'stay' && $status === 'accepted'
            && ShortStay::hasAcceptedOverlap($item->property_id, $item->check_in, $item->check_out, $item->id)) {
            return back()->with('error', 'في حجز مقبول على نفس الوحدة في التواريخ دي، فالطلب ده ما ينفعش يتقبل.');
        }

        if ($type === 'tour') {
            $item->changeStatus($status);
        } else {
            $item->update(['status' => $status]);
        }

        SiteNotification::send($item->user, $type.'_status',
            'حالة '.$label.': '.($labels[$status] ?? $status),
            $item->property?->title.($type === 'tour' && $status === 'accepted'
                ? ' — رابط مكالمة الفيديو ظهر في صفحة خططي' : ''),
            route('plans.index'));

        return back()->with('success', 'تم تحديث الحالة، والطالب وصله إشعار.');
    }

    protected function scope(Request $request, $query)
    {
        $user = $request->user();
        if ($user->role === 'admin') {
            return $query;
        }
        if (! $user->owner) { return $query->whereRaw('1 = 0'); }

        return $query->whereHas('property', fn ($p) => $p->where('owner_id', $user->owner->id));
    }
}
