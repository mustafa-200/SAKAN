<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoommateProfile extends Model
{
    protected $fillable = [
        'user_id', 'gender', 'faculty', 'budget', 'area', 'smoking',
        'prefers_quiet', 'bio', 'is_visible', 'show_contact', 'contact_phone',
    ];

    protected $casts = [
        'budget' => 'integer',
        'smoking' => 'boolean',
        'prefers_quiet' => 'boolean',
        'is_visible' => 'boolean',
        'show_contact' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** الرقم يرجع بس لو صاحبه اختار صراحة يظهره */
    public function visiblePhone(): ?string
    {
        return $this->show_contact ? $this->contact_phone : null;
    }

    /**
     * طلبة ينفعوا شركاء: نفس الجنس وميزانية قريبة، مرتبين بالتوافق.
     * كل اقتراح معاه أسبابه مكتوبة، عشان الطالب يفهم هو ظهر ليه.
     */
    public function suggestions()
    {
        // قريب يعني الفرق في حدود ٥٠٠ جنيه أو تلت الميزانية، أيهما أكبر
        $margin = max(500, (int) round($this->budget / 3));

        return static::with('user')
            ->where('is_visible', true)
            ->where('gender', $this->gender)
            ->where('user_id', '!=', $this->user_id)
            ->whereBetween('budget', [$this->budget - $margin, $this->budget + $margin])
            ->get()
            ->map(function (self $other) {
                $reasons = ['ميزانيته قريبة من ميزانيتك'];
                $score = 2;

                if ($this->area && $other->area && trim($this->area) === trim($other->area)) {
                    $reasons[] = 'بيدور في نفس المنطقة';
                    $score += 3;
                }
                if (trim($this->faculty) === trim($other->faculty)) {
                    $reasons[] = 'في نفس الكلية أو التخصص';
                    $score += 2;
                }
                if ($this->smoking === $other->smoking) {
                    $reasons[] = $this->smoking ? 'متفقين في موضوع التدخين' : 'غير مدخن زيك';
                    $score++;
                }
                if ($this->prefers_quiet && $other->prefers_quiet) {
                    $reasons[] = 'بيفضل الهدوء زيك';
                    $score++;
                }

                $other->setAttribute('match_reasons', $reasons);
                $other->setAttribute('match_score', $score);

                return $other;
            })
            ->sortByDesc('match_score')
            ->values();
    }
}
