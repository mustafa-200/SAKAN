<?php

namespace App\Services\Assistant;

use App\Models\Property;
use App\Models\Service;
use App\Models\VacantBed;

/**
 * محادثة مساعد سكني: فهم، ثم بحث حقيقي، ثم رد بكروت.
 *
 * المساعد بيدور ويقترح بس. ما بيحجزش وما بيحذفش وما بيطلعش بيانات
 * خاصة؛ الحجز بيتم من صفحة الشقة نفسها بحساب المستخدم.
 */
class AssistantService
{
    private const UNIT_LABELS = ['apartment' => 'شقة', 'room' => 'غرفة', 'bed' => 'سرير', 'studio' => 'استوديو'];

    private const GENDER_LABELS = ['male' => 'شباب', 'female' => 'بنات', 'all' => 'الكل'];

    public function __construct(
        private UnderstandingProvider $provider,
        private PropertySearch $search,
    ) {
    }

    /**
     * @param  array<string, mixed>  $state  معايير المحادثة الحالية من الجلسة
     * @return array{reply: string, cards: array, services: array, suggestions: array<int, string>, state: array}
     */
    public function reply(string $message, array $state = []): array
    {
        $understood = $this->provider->understand($message, $this->search->knownLocations());
        $intent = $understood['intent'];

        if ($intent === 'greeting') {
            return $this->answer('أهلًا بيك في سكني. قولي بتدور على إيه، زي ما بتتكلم عادي، وأنا أدور لك في السكن الموجود فعلًا.', $state, suggestions: $this->starterSuggestions());
        }
        if ($intent === 'thanks') {
            return $this->answer('العفو، أنا هنا لو حبيت تعدّل الطلب أو تدور على حاجة تانية.', $state);
        }
        if ($intent === 'booking_help') {
            return $this->answer("الحجز بسيط: افتح صفحة الشقة اللي عجبتك، وسجّل دخولك، وبعدين ابعت طلب الحجز من نفس الصفحة.\nأنا أقدر أوصّلك للشقة، لكن الطلب نفسه لازم يتبعت من حسابك.", $state, suggestions: $this->starterSuggestions());
        }
        if ($intent === 'off_topic') {
            return $this->answer('أنا مساعد سكني، فأقدر أساعدك في السكن والخدمات الموجودة على الموقع بس. قولي ميزانيتك أو المنطقة اللي بتدور فيها وأنا أبدأ.', $state, suggestions: $this->starterSuggestions());
        }
        if ($intent === 'services') {
            return $this->servicesReply($understood, $state);
        }

        $criteria = $this->mergeCriteria($message, $state, $understood);

        // طلب من غير أي معيار: سؤال متابعة واحد بدل نتائج عشوائية
        if (! array_intersect_key($criteria, array_flip(['budget', 'gender', 'location', 'unit_type', 'furnished', 'rooms', 'tenants', 'near_university']))) {
            return $this->answer('تمام، ندور مع بعض. ميزانيتك في حدود كام تقريبًا؟', $criteria, suggestions: [
                'أقل من 1500 جنيه', 'في حدود ألفين جنيه', 'في حدود 3000 جنيه', 'شقة بنات مفروشة', 'غرفة شباب',
            ]);
        }

        // «عايز سرير» معناها سرير فاضي في شقة ساكنة الأول،
        // ولو مفيش بنرجع لبحث السكن العادي
        if (($criteria['unit_type'] ?? null) === 'bed') {
            $beds = VacantBed::with('property.images')->where('is_active', true)
                // السرير المخفي، واللي في شقة مخفية، بره اقتراحات المساعد
                ->whereNull('hidden_at')
                ->whereHas('property', fn ($q) => $q->visible())
                ->when(isset($criteria['gender']), fn ($q) => $q->whereIn('gender', [$criteria['gender'], 'all']))
                ->when(isset($criteria['budget']), fn ($q) => $q->where('price', '<=', $criteria['budget']))
                ->when(isset($criteria['location']), fn ($q) => $q->whereHas('property',
                    fn ($p) => $p->where('location', 'like', '%'.$criteria['location'].'%')))
                ->orderBy('price')->take(4)->get();
            if ($beds->isNotEmpty()) {
                return $this->answer(
                    'لقيت '.$beds->count().' سرير فاضي في شقق ساكنة فعلًا، والسعر اللي شايفه سعر السرير بس.',
                    $criteria,
                    cards: $beds->map(fn ($bed) => [
                        'id' => $bed->property_id,
                        'title' => 'سرير في '.($bed->property?->title ?? 'سكن'),
                        'location' => $bed->property?->location,
                        'price' => (float) $bed->price,
                        'price_label' => number_format((float) $bed->price).' جنيه للسرير',
                        'image' => $bed->property?->images->first() ? asset($bed->property->images->first()->image_path) : null,
                        'url' => route('beds.index').'#bed-'.$bed->id,
                        'tags' => array_values(array_filter([
                            self::GENDER_LABELS[$bed->gender] ?? null,
                            'ساكن فيها '.$bed->residents_count,
                            $bed->residents_faculties,
                            $bed->property?->distanceLabel(),
                        ])),
                        'reason' => null,
                    ])->all(),
                    suggestions: ['نزّل السعر شوية', 'طلب جديد']);
            }
        }

        $result = $this->search->search($criteria);
        $cards = $result['properties']->map(fn ($p) => $this->card($p))->all();

        if ($result['exact']) {
            $reply = $result['total'] === 1
                ? 'لقيت لك واحدة مطابقة لطلبك: '.$this->describe($criteria).'.'
                : 'لقيت '.$result['total'].' مطابقة لطلبك: '.$this->describe($criteria).'. دول الأقرب ليك.';
            $suggestions = ['خليها مفروشة', 'نزّل السعر شوية', 'طلب جديد'];
        } elseif ($cards) {
            $reply = 'ما لقيتش مطابقة كاملة لـ'.$this->describe($criteria).' في السكن المتاح دلوقتي، بس دول أقرب بدائل حقيقية، وكاتب لك تحت كل واحدة الفرق فين.';
            $suggestions = ['وسّع الميزانية شوية', 'مش مهم المكان', 'طلب جديد'];
        } else {
            $reply = 'لسه مفيش سكن متاح مطابق أو قريب من طلبك في البيانات الحالية. جرّب توسّع الميزانية أو تغيّر المنطقة، أو شوف كل السكن من صفحة السكن.';
            $suggestions = ['وسّع الميزانية شوية', 'طلب جديد'];
        }

        return $this->answer($reply, $criteria, cards: $cards, suggestions: $suggestions);
    }

    private function mergeCriteria(string $message, array $state, array $understood): array
    {
        $t = LocalArabicProvider::normalize($message);
        $adjustments = $understood['adjustments'];

        // طلب سكن صريح جديد بيبدأ من الصفر، والتعديلات القصيرة بتكمل على اللي فات
        $new = $understood['criteria'];
        $fresh = ($adjustments['reset'] ?? false)
            || (preg_match('/(عايز|عاوز|محتاج|بدور|دور لي|هات لي|ابحث)/u', $t)
                && preg_match('/(شقه|شقق|سكن|غرفه|اوضه|سرير|استوديو)/u', $t))
            // «غرفة شباب أقل من ألف وخمسمية» طلب كامل لوحده، مش تعديل على اللي فات
            || (isset($new['unit_type'], $new['budget']) && ! preg_match('/(خليها|خلي|نزل|زود|عدل|غير)/u', $t));
        $criteria = $fresh ? [] : $state;

        foreach ($adjustments['clear'] ?? [] as $field) {
            unset($criteria[$field]);
        }
        $criteria = array_merge($criteria, $understood['criteria']);

        if (($adjustments['lower_price'] ?? false) && isset($criteria['budget'])) {
            $criteria['budget'] = max(300, (int) floor($criteria['budget'] * 0.85 / 50) * 50);
            $criteria['price_mode'] = 'max';
        }
        if (($adjustments['raise_price'] ?? false) && isset($criteria['budget'])) {
            $criteria['budget'] = (int) ceil($criteria['budget'] * 1.2 / 50) * 50;
            $criteria['price_mode'] = 'max';
        }
        // «وسّع الميزانية» من غير ميزانية أصلًا ما تخترعش رقم
        if (($adjustments['raise_price'] ?? false) && ! isset($criteria['budget'])) {
            unset($criteria['price_mode']);
        }

        return $criteria;
    }

    private function servicesReply(array $understood, array $state): array
    {
        $query = Service::with('places');
        $keywords = array_diff($understood['keywords'], ['خدمات', 'خدمه']);
        if ($keywords) {
            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->orWhere('name', 'like', '%'.$word.'%')
                        ->orWhere('description', 'like', '%'.$word.'%');
                }
            });
        }
        if (isset($understood['criteria']['location'])) {
            $location = $understood['criteria']['location'];
            $query->where(fn ($q) => $q->where('location', 'like', '%'.$location.'%')
                ->orWhereHas('places', fn ($p) => $p->where('name', 'like', '%'.$location.'%')));
        }
        $services = $query->take(4)->get();

        if ($services->isEmpty() && $keywords) {
            $services = Service::with('places')->take(4)->get();
            $reply = $services->isEmpty()
                ? 'لسه مفيش خدمات مسجلة على الموقع دلوقتي.'
                : 'ما لقيتش الخدمة دي بالظبط في المسجل عندنا، بس دي الخدمات الموجودة فعلًا.';
        } else {
            $reply = $services->isEmpty()
                ? 'لسه مفيش خدمات مسجلة على الموقع دلوقتي.'
                : 'دي الخدمات الموجودة فعلًا على سكني.';
        }

        return $this->answer($reply, $state, services: $services->map(fn ($s) => [
            'id' => $s->id,
            'title' => $s->name,
            'location' => $s->location,
            'image' => $s->image_path ? asset($s->image_path) : null,
            'url' => route('theme.service-details', ['id' => $s->id]),
            'tags' => array_values(array_filter([$s->rating ? 'تقييم '.$s->rating : null])),
        ])->all(), suggestions: $this->starterSuggestions());
    }

    private function card(Property $p): array
    {
        $tags = array_values(array_filter([
            self::UNIT_LABELS[$p->unit_type] ?? null,
            self::GENDER_LABELS[$p->gender] ?? null,
            $p->is_furnished ? 'مفروش' : null,
            $p->rooms ? $p->rooms.' غرف' : null,
            $p->is_available ? 'متاح' : 'غير متاح',
            $p->distanceLabel(),
            $p->travelLabel(),
            $p->averageRating() ? 'تقييمها '.$p->averageRating().' من 5' : null,
        ]));

        return [
            'id' => $p->id,
            'title' => $p->title,
            'location' => $p->location,
            'price' => (float) $p->price,
            'price_label' => number_format((float) $p->price).' جنيه',
            'image' => $p->images->first() ? asset($p->images->first()->image_path) : null,
            'url' => route('theme.Property-details', ['id' => $p->id]),
            'tags' => $tags,
            'reason' => $p->getAttribute('assistant_reason'),
        ];
    }

    private function describe(array $c): string
    {
        $parts = [];
        $parts[] = self::UNIT_LABELS[$c['unit_type'] ?? ''] ?? 'سكن';
        if (isset($c['gender'])) {
            $parts[] = self::GENDER_LABELS[$c['gender']];
        }
        if (($c['furnished'] ?? null) === true) {
            $parts[] = 'مفروش';
        }
        if (($c['furnished'] ?? null) === false) {
            $parts[] = 'غير مفروش';
        }
        if (isset($c['rooms'])) {
            $parts[] = $c['rooms'].' غرف على الأقل';
        }
        if (isset($c['tenants'])) {
            $parts[] = 'تكفي '.$c['tenants'].' سكان';
        }
        if (isset($c['location'])) {
            $parts[] = 'في '.$c['location'];
        }
        if (! empty($c['near_university'])) {
            $parts[] = 'الأقرب للجامعة الأول، والمسافات تقريبية بخط مستقيم';
        }
        if (isset($c['budget'])) {
            $parts[] = (($c['price_mode'] ?? 'max') === 'around' ? 'حوالي ' : 'لحد ').number_format($c['budget']).' جنيه';
        }

        return implode('، ', $parts);
    }

    private function starterSuggestions(): array
    {
        return ['شقة بنات مفروشة في حدود ألفين جنيه', 'غرفة شباب أقل من ألف وخمسمية', 'شقة قريبة من الجامعة في حدود ألفين', 'إيه الخدمات الموجودة؟'];
    }

    private function answer(string $reply, array $state, array $cards = [], array $services = [], array $suggestions = []): array
    {
        return [
            'reply' => $reply,
            'cards' => $cards,
            'services' => $services,
            'suggestions' => $suggestions,
            'state' => $state,
        ];
    }
}
