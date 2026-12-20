<?php

namespace App\Services\Assistant;

use App\Models\Property;
use Illuminate\Support\Collection;

/**
 * البحث عن سكن بمعايير مفهومة، من قاعدة البيانات الحقيقية بس.
 *
 * المطابقة الكاملة الأول، ولو مفيش بنوسّع خطوة خطوة ونقول لكل بديل
 * هو قريب ليه. الجنس والإتاحة ما بيترخوش: شقة شباب مش بديل لطلب بنات.
 */
class PropertySearch
{
    public function knownLocations(): array
    {
        return Property::visible()->whereNotNull('location')->distinct()->pluck('location')
            ->merge(\App\Models\Place::query()->pluck('name'))
            ->filter()->unique()->values()->all();
    }

    /** @return array{properties: Collection, exact: bool, total: int} */
    public function search(array $criteria, int $limit = 4): array
    {
        $exact = $this->query($criteria)->get();
        if ($exact->isNotEmpty()) {
            $sorted = $this->rank($exact, $criteria);

            return ['properties' => $sorted->take($limit)->values(), 'exact' => true, 'total' => $exact->count()];
        }

        // بدائل: نوسّع بالتدريج ونجمع من غير تكرار
        $seen = [];
        $alternatives = collect();
        foreach ($this->relaxations($criteria) as $relaxed) {
            foreach ($this->rank($this->query($relaxed)->get(), $criteria) as $property) {
                if (! isset($seen[$property->id])) {
                    $seen[$property->id] = true;
                    $property->setAttribute('assistant_reason', $this->reason($property, $criteria));
                    $alternatives->push($property);
                }
                if ($alternatives->count() >= $limit) {
                    break 2;
                }
            }
        }

        return ['properties' => $alternatives->values(), 'exact' => false, 'total' => 0];
    }

    private function relaxations(array $c): array
    {
        $steps = [];
        if (isset($c['budget'])) {
            $wider = $c;
            $wider['budget'] = (int) ceil($c['budget'] * 1.3 / 50) * 50;
            $wider['price_mode'] = 'max';
            $steps[] = $wider;
        }
        if (isset($c['furnished'])) {
            $steps[] = array_diff_key($c, ['furnished' => 1]);
        }
        if (isset($c['location'])) {
            $steps[] = array_diff_key($c, ['location' => 1]);
        }
        $loose = array_diff_key($c, ['furnished' => 1, 'location' => 1, 'rooms' => 1, 'tenants' => 1]);
        if (isset($loose['budget'])) {
            $loose['budget'] = (int) ceil($c['budget'] * 1.5 / 50) * 50;
            $loose['price_mode'] = 'max';
        }
        $steps[] = $loose;
        // آخر خطوة: نفس الجنس والمتاح، مرتبين بالأقرب للسعر
        $steps[] = array_intersect_key($c, ['gender' => 1, 'available_only' => 1]);

        return $steps;
    }

    private function query(array $c)
    {
        // المساعد ما بيقترحش شقة مخفية ولا بيعدّها في بدائله
        $query = Property::visible()->with('images');

        if ($c['available_only'] ?? true) {
            $query->where('is_available', true);
        }
        if (isset($c['gender'])) {
            // «الكل» تنفع للشباب والبنات
            $query->whereIn('gender', [$c['gender'], 'all']);
        }
        if (isset($c['unit_type'])) {
            $query->where('unit_type', $c['unit_type']);
        }
        if (isset($c['furnished'])) {
            $query->where('is_furnished', $c['furnished']);
        }
        if (isset($c['rooms'])) {
            $query->where('rooms', '>=', $c['rooms']);
        }
        if (isset($c['tenants'])) {
            $query->where('tenants', '>=', $c['tenants']);
        }
        if (isset($c['location'])) {
            $query->where('location', 'like', '%'.$c['location'].'%');
        }
        if (isset($c['budget'])) {
            if (($c['price_mode'] ?? 'max') === 'around') {
                $query->whereBetween('price', [$c['budget'] * 0.7, $c['budget'] * 1.2]);
            } else {
                $query->where('price', '<=', $c['budget']);
            }
        }

        return $query;
    }

    /** الأقرب لطلب المستخدم الأول: السعر، وبعده الجنس المضبوط */
    private function rank(Collection $properties, array $c): Collection
    {
        // طالب الجامعة الأول: الأقرب لها يطلع الأول، واللي بلا
        // إحداثيات في الآخر بدل ما يختفي أو يتخترع له بعد
        if (! empty($c['near_university'])) {
            return $properties->sortBy(fn ($p) => [
                $p->distanceToUniversityKm() ?? 9999,
                isset($c['budget']) ? abs((float) $p->price - $c['budget']) : 0,
            ])->values();
        }

        return $properties->sortBy(function ($p) use ($c) {
            $score = 0;
            if (isset($c['budget'])) {
                $score += abs((float) $p->price - $c['budget']);
            }
            if (isset($c['gender']) && $p->gender !== $c['gender']) {
                $score += 250;
            }
            if (isset($c['location']) && ! str_contains((string) $p->location, $c['location'])) {
                $score += 500;
            }
            if (isset($c['furnished']) && (bool) $p->is_furnished !== $c['furnished']) {
                $score += 300;
            }

            return $score;
        })->values();
    }

    private function reason(Property $p, array $c): string
    {
        $notes = [];
        if (isset($c['budget']) && (float) $p->price > $c['budget']) {
            $notes[] = 'أغلى بـ'.number_format((float) $p->price - $c['budget']).' جنيه من ميزانيتك';
        } elseif (isset($c['budget'])) {
            $notes[] = 'جوه ميزانيتك';
        }
        if (isset($c['location']) && ! str_contains((string) $p->location, $c['location'])) {
            $notes[] = 'في '.$p->location.' مش '.$c['location'];
        }
        if (($c['furnished'] ?? null) === true && ! $p->is_furnished) {
            $notes[] = 'غير مفروشة';
        }
        if (isset($c['rooms']) && $p->rooms < $c['rooms']) {
            $notes[] = $p->rooms.' غرف بس';
        }
        if (isset($c['unit_type']) && $p->unit_type !== $c['unit_type']) {
            $notes[] = 'نوعها مختلف عن طلبك';
        }
        if (! empty($c['near_university']) && ! $p->hasCoordinates()) {
            $notes[] = 'مكانها مش متسجل على الخريطة فبعدها عن الجامعة مش معروف';
        }

        return implode('، ', $notes) ?: 'قريبة من طلبك';
    }
}
