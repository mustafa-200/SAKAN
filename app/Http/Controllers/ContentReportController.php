<?php

namespace App\Http\Controllers;

use App\Models\ContentReport;
use App\Models\Property;
use App\Models\PropertyReview;
use App\Models\SiteNotification;
use App\Models\User;
use App\Models\VacantBed;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * بلاغ من طالب مسجل عن شقة أو سرير أو تقييم.
 *
 * البلاغ ما بيخفيش حاجة لوحده: بيروح للأدمن يراجعه، وصاحبه بيوصله
 * إشعار بالنتيجة. المحتوى المخفي أصلًا مش ظاهر فمش هيتبلغ عنه،
 * وبلاغ جديد مفتوح من نفس الطالب على نفس الحاجة ما بيتكررش.
 */
class ContentReportController extends Controller
{
    public function store(Request $request, string $type, $id)
    {
        abort_unless(isset(ContentReport::TYPES[$type]), 404);

        $target = $this->visibleTarget($type, $id);

        // حقيبة أخطاء لكل نموذج بلاغ لوحده، عشان صفحة فيها تقييمات
        // كتير ما تعرضش نفس الخطأ تحت كل تقييم
        $data = $request->validateWithBag('report_'.$type.'_'.$target->id, [
            'reason' => ['required', Rule::in(array_keys(ContentReport::REASONS))],
            'details' => 'nullable|required_if:reason,other|string|max:1000',
        ], [
            'details.required_if' => 'اكتب السبب في سطر، عشان الإدارة تعرف تراجع إيه.',
        ], [
            'reason' => 'سبب البلاغ',
            'details' => 'التفاصيل',
        ]);

        if ($this->isOwnContent($request->user(), $type, $target)) {
            return back()->with('error', 'ده المحتوى بتاعك إنت. لو عاوز تشيله أو تعدله، اعمل كده من حسابك أو كلم إدارة سكني.');
        }

        $open = ContentReport::where('user_id', $request->user()->id)
            ->where('reportable_type', $type)
            ->where('reportable_id', $target->id)
            ->where('status', 'new')
            ->exists();

        if ($open) {
            return back()->with('error', 'إنت بلّغت عن الحاجة دي قبل كده وبلاغك لسه عند الإدارة. هيوصلك إشعار أول ما يتراجع.');
        }

        ContentReport::create($data + [
            'user_id' => $request->user()->id,
            'reportable_type' => $type,
            'reportable_id' => $target->id,
            'status' => 'new',
        ]);

        foreach (User::where('role', 'admin')->get() as $admin) {
            SiteNotification::send($admin, 'content_report_new',
                'بلاغ جديد عن '.ContentReport::TYPE_LABELS[$type],
                ContentReport::describe($type, $target),
                route('dashboard.reports.index'));
        }

        return back()->with('success', 'بلاغك وصل للإدارة. هنراجعه وهيوصلك إشعار بالنتيجة، واسمك ما بيظهرش لصاحب المحتوى.');
    }

    /** المحتوى الظاهر للطالب بس، والمخفي أو الواقف بيرد 404 زي اللي مش موجود */
    private function visibleTarget(string $type, $id): Model
    {
        return match ($type) {
            'property' => Property::visible()->findOrFail($id),
            'bed' => VacantBed::where('is_active', true)->whereNull('hidden_at')
                ->whereHas('property', fn ($q) => $q->visible())
                ->findOrFail($id),
            'review' => PropertyReview::whereNull('hidden_at')
                ->whereHas('property', fn ($q) => $q->visible())
                ->findOrFail($id),
        };
    }

    private function isOwnContent(User $user, string $type, Model $target): bool
    {
        return match ($type) {
            'bed', 'review' => (int) $target->user_id === (int) $user->id,
            'property' => $user->owner !== null && (int) $target->owner_id === (int) $user->owner->id,
            default => false,
        };
    }
}
