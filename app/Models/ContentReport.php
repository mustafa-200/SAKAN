<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * بلاغ طالب عن شقة أو سرير فاضي أو تقييم.
 *
 * القرار بيتم على المحتوى نفسه: الإخفاء أو الرفض بيقفل كل البلاغات
 * الجديدة على نفس الحاجة مرة واحدة، وكل صاحب بلاغ بيوصله إشعار
 * بالنتيجة. المحتوى بيختفي من الموقع بس، ما بيتمسحش.
 */
class ContentReport extends Model
{
    public const TYPES = [
        'property' => Property::class,
        'bed' => VacantBed::class,
        'review' => PropertyReview::class,
    ];

    public const TYPE_LABELS = [
        'property' => 'شقة',
        'bed' => 'سرير فاضي',
        'review' => 'تقييم',
    ];

    public const REASONS = [
        'misleading' => 'البيانات أو الصور مش حقيقية',
        'wrong_price' => 'السعر مختلف عن الحقيقة',
        'unavailable' => 'مش متاح أصلًا',
        'fraud' => 'شبهة نصب أو طلب فلوس مقدمًا',
        'offensive' => 'كلام مسيء',
        'spam' => 'إعلان مكرر أو مزعج',
        'other' => 'سبب تاني',
    ];

    public const STATUSES = [
        'new' => 'جديد',
        'hidden' => 'اتراجع والمحتوى اتخفى',
        'rejected' => 'مرفوض',
    ];

    protected $fillable = [
        'user_id', 'reportable_type', 'reportable_id', 'reason',
        'details', 'status', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /** الشقة أو السرير أو التقييم نفسه، أو فاضي لو اتمسح بعد البلاغ */
    public function target(): ?Model
    {
        $class = self::TYPES[$this->reportable_type] ?? null;

        return $class ? $class::find($this->reportable_id) : null;
    }

    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->reportable_type] ?? $this->reportable_type;
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** وصف قصير للمحتوى يتعرض للأدمن، من بياناته الحقيقية بس */
    public static function describe(string $type, ?Model $target): string
    {
        if (! $target) {
            return 'المحتوى ده اتمسح بعد البلاغ.';
        }

        return match ($type) {
            'property' => $target->title.' — '.$target->location,
            'bed' => 'سرير في '.($target->property?->title ?? 'شقة اتمسحت')
                .' بـ'.number_format((float) $target->price).' جنيه',
            'review' => 'تقييم '.$target->rating.' من 5 على '
                .($target->property?->title ?? 'شقة اتمسحت')
                .($target->comment ? ': '.$target->comment : ''),
            default => '',
        };
    }

    public function describeTarget(): string
    {
        return self::describe($this->reportable_type, $this->target());
    }

    public static function isHidden(?Model $target): bool
    {
        return $target !== null && $target->hidden_at !== null;
    }

    /** إخفاء من الموقع من غير مسح: الشقة والتقييم بعلامة، والسرير بيقف كمان */
    public static function hideTarget(string $type, Model $target): void
    {
        $data = ['hidden_at' => now()];

        if ($type === 'bed') {
            $data['is_active'] = false;
        }

        // المحتوى المخفي خرج من قائمة المراجعة خلاص
        if (in_array($type, ['bed', 'review'], true) && ! $target->reviewed_at) {
            $data['reviewed_at'] = now();
        }

        $target->forceFill($data)->save();
    }

    public static function restoreTarget(string $type, Model $target): void
    {
        $data = ['hidden_at' => null];

        if ($type === 'bed') {
            $data['is_active'] = true;
        }

        $target->forceFill($data)->save();
    }

    /**
     * قفل بلاغات نفس المحتوى بحالة واحدة وإشعار أصحابها.
     * $from هي الحالات اللي هتتقفل، عشان رفض بلاغ ما يفتحش محتوى مخفي.
     */
    public static function closeReportsFor(
        string $type, int $id, array $from, string $status,
        User $admin, string $title, string $body,
    ): void {
        $reports = static::with('reporter')
            ->where('reportable_type', $type)
            ->where('reportable_id', $id)
            ->whereIn('status', $from)
            ->get();

        foreach ($reports as $report) {
            $report->update([
                'status' => $status,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            SiteNotification::send($report->reporter, 'content_report', $title, $body, route('notifications.index'));
        }
    }
}
