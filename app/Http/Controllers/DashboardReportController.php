<?php

namespace App\Http\Controllers;

use App\Models\ContentReport;
use App\Models\Property;
use App\Models\PropertyReview;
use App\Models\VacantBed;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * البلاغات والمراجعة عند الأدمن في صفحة واحدة.
 *
 * السرير والتقييم بيظهروا للطالب على طول أول ما يتنشروا، وبيستنوا
 * هنا مراجعة لاحقة: الأدمن يعلّم إنهم اتشافوا أو يخفيهم. والبلاغ
 * بيتحسم بإخفاء المحتوى أو رفض البلاغ، والمخفي يقدر يرجع من نفس
 * الصفحة. مفيش حاجة بتتمسح في أي خطوة.
 */
class DashboardReportController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->input('status'), array_keys(ContentReport::STATUSES), true)
            ? $request->input('status')
            : null;

        $reports = ContentReport::with(['reporter', 'reviewer'])
            ->when($status, fn ($q) => $q->where('status', $status))
            // الجديد الأول، وبعده الأحدث
            ->orderByRaw("CASE WHEN status = 'new' THEN 0 ELSE 1 END")
            ->latest()
            ->get();

        return view('Dashboard.reports', [
            'reports' => $reports,
            'status' => $status,
            'newReportsCount' => ContentReport::where('status', 'new')->count(),
            'beds' => VacantBed::with(['property', 'poster'])->awaitingReview()->latest()->get(),
            'reviews' => PropertyReview::with(['property', 'user'])->awaitingReview()->latest()->get(),
            'hiddenProperties' => Property::with('owner')->whereNotNull('hidden_at')->latest('hidden_at')->get(),
            'hiddenBeds' => VacantBed::with(['property', 'poster'])->whereNotNull('hidden_at')->latest('hidden_at')->get(),
            'hiddenReviews' => PropertyReview::with(['property', 'user'])->whereNotNull('hidden_at')->latest('hidden_at')->get(),
        ]);
    }

    /** حسم بلاغ: إخفاء المحتوى، أو رفض البلاغ، أو ترجيع محتوى مخفي */
    public function update(Request $request, ContentReport $report)
    {
        $action = $request->validate([
            'action' => ['required', Rule::in(['hide', 'reject', 'restore'])],
        ])['action'];

        $type = $report->reportable_type;
        $target = $report->target();

        if (! $target) {
            // المحتوى اتمسح بعد البلاغ، فالبلاغ نفسه مالوش لازمة مفتوح
            ContentReport::closeReportsFor($type, $report->reportable_id, ['new', 'hidden'], 'rejected',
                $request->user(), 'بلاغك اتراجع',
                'المحتوى اللي بلّغت عنه مش موجود على الموقع خلاص.');

            return back()->with('success', 'المحتوى كان اتمسح أصلًا، والبلاغ اتقفل وصاحبه وصله إشعار.');
        }

        $label = ContentReport::describe($type, $target);

        if ($action === 'hide') {
            ContentReport::hideTarget($type, $target);
            ContentReport::closeReportsFor($type, $target->id, ['new', 'rejected'], 'hidden',
                $request->user(), 'بلاغك اتراجع والمحتوى اتخفى',
                $label.' — شكرًا إنك نبهتنا.');

            return back()->with('success', 'المحتوى اتخفى من الموقع، وكل اللي بلّغوا عنه وصلهم إشعار. تقدر ترجّعه من تحت في أي وقت.');
        }

        if ($action === 'restore') {
            ContentReport::restoreTarget($type, $target);
            ContentReport::closeReportsFor($type, $target->id, ['new', 'hidden'], 'rejected',
                $request->user(), 'بلاغك اتراجع تاني',
                $label.' — بعد المراجعة المحتوى رجع ظاهر على الموقع.');

            return back()->with('success', 'المحتوى رجع ظاهر على الموقع، وأصحاب البلاغات وصلهم إشعار.');
        }

        ContentReport::closeReportsFor($type, $target->id, ['new'], 'rejected',
            $request->user(), 'بلاغك اتراجع',
            $label.' — راجعناه وسبناه ظاهر. لو عندك تفاصيل زيادة ابعت بلاغ جديد.');

        return back()->with('success', 'البلاغ اترفض والمحتوى فضل ظاهر، وصاحب البلاغ وصله إشعار.');
    }

    /** مراجعة لاحقة من غير بلاغ: اتشاف وتمام، أو إخفاء، أو ترجيع مخفي */
    public function moderate(Request $request, string $type, $id)
    {
        abort_unless(isset(ContentReport::TYPES[$type]), 404);

        $action = $request->validate([
            'action' => ['required', Rule::in(['approve', 'hide', 'restore'])],
        ])['action'];

        $class = ContentReport::TYPES[$type];
        $target = $class::findOrFail($id);

        if ($action === 'approve') {
            abort_unless(in_array($type, ['bed', 'review'], true), 404);
            $target->forceFill(['reviewed_at' => now()])->save();

            return back()->with('success', 'اتعلّم عليه إنه اتراجع، وفضل ظاهر زي ما هو.');
        }

        if ($action === 'hide') {
            ContentReport::hideTarget($type, $target);
            ContentReport::closeReportsFor($type, $target->id, ['new', 'rejected'], 'hidden',
                $request->user(), 'بلاغك اتراجع والمحتوى اتخفى',
                ContentReport::describe($type, $target).' — شكرًا إنك نبهتنا.');

            return back()->with('success', 'المحتوى اتخفى من الموقع من غير ما يتمسح.');
        }

        ContentReport::restoreTarget($type, $target);
        ContentReport::closeReportsFor($type, $target->id, ['new', 'hidden'], 'rejected',
            $request->user(), 'بلاغك اتراجع تاني',
            ContentReport::describe($type, $target).' — بعد المراجعة المحتوى رجع ظاهر على الموقع.');

        return back()->with('success', 'المحتوى رجع ظاهر على الموقع.');
    }
}
