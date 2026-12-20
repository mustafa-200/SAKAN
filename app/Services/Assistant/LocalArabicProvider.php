<?php

namespace App\Services\Assistant;

/**
 * فهم طلبات السكن بالعربي والمصري بقواعد محلية.
 *
 * مفيش خدمة خارجية ولا مفتاح: بنطبّع الحروف والأرقام الأول، وبعدين
 * نطلع السعر والجنس والمفروش والنوع والغرف والمكان من الجملة.
 * الأماكن بتتطابق مع اللي موجود فعلًا في قاعدة البيانات، مش قائمة محفوظة.
 */
class LocalArabicProvider implements UnderstandingProvider
{
    private const SMALL = [
        'واحد' => 1, 'واحده' => 1, 'اتنين' => 2, 'اثنين' => 2, 'تنين' => 2,
        'تلاته' => 3, 'ثلاثه' => 3, 'تلات' => 3, 'ثلاث' => 3,
        'اربعه' => 4, 'اربع' => 4, 'خمسه' => 5, 'خمس' => 5,
        'سته' => 6, 'ست' => 6, 'سبعه' => 7, 'سبع' => 7,
        'تمانيه' => 8, 'ثمانيه' => 8, 'تماني' => 8, 'ثمان' => 8,
        'تسعه' => 9, 'تسع' => 9, 'عشره' => 10, 'عشر' => 10,
    ];

    private const TENS = [
        'عشرين' => 20, 'تلاتين' => 30, 'ثلاثين' => 30, 'اربعين' => 40,
        'خمسين' => 50, 'ستين' => 60, 'سبعين' => 70, 'تمانين' => 80,
        'ثمانين' => 80, 'تسعين' => 90,
    ];

    private const HUNDREDS = [
        'ميه' => 100, 'مايه' => 100, 'متين' => 200, 'مايتين' => 200,
        'تلتميه' => 300, 'ثلاثميه' => 300, 'ربعميه' => 400, 'اربعميه' => 400,
        'خمسميه' => 500, 'ستميه' => 600, 'سبعميه' => 700,
        'تمنميه' => 800, 'ثمانميه' => 800, 'تسعميه' => 900,
    ];

    private const SERVICE_WORDS = [
        'خدمات', 'خدمه', 'مطعم', 'مطاعم', 'اكل', 'كافيه', 'قهوه', 'مكتبه',
        'صيدليه', 'سوبر', 'ماركت', 'بقاله', 'مغسله', 'غسيل', 'جيم', 'نادي',
        'مواصلات', 'مستشفي', 'عياده', 'مخبز', 'عيش', 'خضار', 'فاكهه', 'حلاق',
        'مكوجي', 'كوي', 'نت', 'انترنت', 'مكتبه', 'تصوير', 'طباعه',
    ];

    public static function normalize(string $text): string
    {
        $text = strtr($text, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            'إ' => 'ا', 'أ' => 'ا', 'آ' => 'ا', 'ٱ' => 'ا', 'ة' => 'ه',
            'ى' => 'ي', 'ؤ' => 'و', 'ئ' => 'ي', 'ـ' => '', '٬' => '', '٫' => '.',
        ]);
        // تشكيل وحركات
        $text = preg_replace('/[\x{064B}-\x{0652}\x{0670}]/u', '', $text);
        $text = preg_replace('/(?<=\d),(?=\d{3}\b)/', '', $text);
        // النقطة العشرية تفضل، عشان 2.5 ألف ما تبقاش خمسة آلاف
        $text = preg_replace('/[؟?!،,؛:()\[\]"\'«»]/u', ' ', $text);
        $text = preg_replace('/(?<!\d)\.|\.(?!\d)/', ' ', $text);

        return trim(preg_replace('/\s+/u', ' ', mb_strtolower($text)));
    }

    public function understand(string $message, array $knownLocations = []): array
    {
        $t = self::normalize($message);
        $criteria = [];
        $adjustments = [];

        // تعديلات على طلب شغال أصلًا
        if (preg_match('/(نزل|قلل|رخص|ارخص|اقل من كده|اهدي|اوفر)/u', $t) && preg_match('/(سعر|شويه|ارخص|اقل)/u', $t)) {
            $adjustments['lower_price'] = true;
        }
        if (preg_match('/(زود|ارفع|علي|اغلي|اكتر من كده|وسع)/u', $t) && preg_match('/(سعر|ميزانيه|شويه|اغلي)/u', $t)) {
            $adjustments['raise_price'] = true;
        }
        if (preg_match('/(مش مهم المكان|اي مكان|في اي حته|شيل المكان)/u', $t)) {
            $adjustments['clear'][] = 'location';
        }
        if (preg_match('/(شيل المفروش|مش لازم مفروش|مفروش او لا)/u', $t)) {
            $adjustments['clear'][] = 'furnished';
        }
        if (preg_match('/(ابدا من جديد|طلب جديد|انسي اللي فات|من الاول)/u', $t)) {
            $adjustments['reset'] = true;
        }

        // الجنس
        if (preg_match('/(بنات|طالبات|اناث|للبنات|بنوته)/u', $t)) {
            $criteria['gender'] = 'female';
        } elseif (preg_match('/(شباب|اولاد|ذكور|للشباب|ولاد)/u', $t)) {
            $criteria['gender'] = 'male';
        }

        // مفروش: النفي الأول عشان «مش مفروشة» ما تتفهمش مفروشة
        if (! in_array('furnished', $adjustments['clear'] ?? [], true)) {
            if (preg_match('/(غير مفروش|مش مفروش|بدون فرش|فاضيه من الفرش|مش مفرشه)/u', $t)) {
                $criteria['furnished'] = false;
            } elseif (preg_match('/(مفروش|مفرشه|بالفرش|فيها عفش|بعفش)/u', $t)) {
                $criteria['furnished'] = true;
            }
        }

        // الغرف قبل النوع، عشان «شقة 3 غرف» ما تبقاش غرفة
        if (preg_match('/غرفتين/u', $t)) {
            $criteria['rooms'] = 2;
        } elseif (preg_match('/(\d+)\s*(غرف|اوض|حجرات)/u', $t, $m)) {
            $criteria['rooms'] = (int) $m[1];
        } elseif (preg_match('/(غرف|اوض)\s*(\d+)/u', $t, $m)) {
            $criteria['rooms'] = (int) $m[2];
        } else {
            foreach (self::SMALL as $word => $n) {
                if (preg_match('/(^|\s)'.preg_quote($word, '/').'\s+(غرف|اوض|حجرات)/u', $t)) {
                    $criteria['rooms'] = $n;
                    break;
                }
            }
        }
        if (isset($criteria['rooms']) && ($criteria['rooms'] < 1 || $criteria['rooms'] > 12)) {
            unset($criteria['rooms']);
        }

        // السكان
        if (preg_match('/(\d+)\s*(سكان|اشخاص|افراد|طلبه)/u', $t, $m)) {
            $criteria['tenants'] = (int) $m[1];
        } elseif (preg_match('/(تكفي|احنا|نحن|عددنا)\s*(\d+)/u', $t, $m)) {
            $criteria['tenants'] = (int) $m[2];
        } else {
            foreach (self::SMALL as $word => $n) {
                if (preg_match('/(^|\s)'.preg_quote($word, '/').'\s+(سكان|اشخاص|افراد)/u', $t)) {
                    $criteria['tenants'] = $n;
                    break;
                }
            }
        }
        if (isset($criteria['tenants']) && ($criteria['tenants'] < 1 || $criteria['tenants'] > 20)) {
            unset($criteria['tenants']);
        }

        // نوع الوحدة
        if (preg_match('/(استوديو|ستوديو|استديو)/u', $t)) {
            $criteria['unit_type'] = 'studio';
        } elseif (preg_match('/(سرير|سراير)/u', $t)) {
            $criteria['unit_type'] = 'bed';
        } elseif (preg_match('/(شقه|شقق|شقتي)/u', $t)) {
            $criteria['unit_type'] = 'apartment';
        } elseif (preg_match('/(غرفه|اوضه)/u', $t)) {
            $criteria['unit_type'] = 'room';
        }

        if (preg_match('/(حتى غير المتاح|حتي غير المتاح|كل الشقق|المتاح وغير)/u', $t)) {
            $criteria['available_only'] = false;
        } elseif (preg_match('/(متاح|متاحه|فاضي|فاضيه|خاليه)/u', $t)) {
            $criteria['available_only'] = true;
        }

        // القرب من الجامعة: ترتيب بالأقرب، مش فلتر يقفل النتائج
        if (preg_match('/(قريب\S*\s+(من\s+)?الجامعه|اقرب\s+\S*\s*(للجامعه|من الجامعه)|جنب الجامعه|جمب الجامعه|بجوار الجامعه|حوالين الجامعه|عند الجامعه|لازق\S* في الجامعه|مش بعيده عن الجامعه|للجامعه)/u', $t)) {
            $criteria['near_university'] = true;
        }

        // السعر
        $budget = $this->parseBudget($t);
        if ($budget !== null) {
            $criteria['budget'] = $budget;
            // «قريب من الجامعة» مش معناها سعر تقريبي
            $priceText = preg_replace('/قريب\S*\s+(من\s+)?الجامعه/u', ' ', $t);
            $criteria['price_mode'] = preg_match('/(حوالي|تقريبا|قريب من|رينج|في رينج)/u', $priceText) ? 'around' : 'max';
            // «نزّل السعر» مع رقم صريح معناها الرقم الجديد، مش خصم فوقه
            unset($adjustments['lower_price'], $adjustments['raise_price']);
        }

        // المكان من البيانات الحقيقية
        if (! in_array('location', $adjustments['clear'] ?? [], true)) {
            $location = $this->matchLocation($t, $knownLocations);
            if ($location !== null) {
                $criteria['location'] = $location;
            }
        }

        $keywords = [];
        foreach (self::SERVICE_WORDS as $word) {
            if (str_contains(' '.$t.' ', ' '.$word.' ') || str_contains($t, $word)) {
                $keywords[] = $word;
            }
        }

        return [
            'intent' => $this->intent($t, $criteria, $adjustments, $keywords),
            'criteria' => $criteria,
            'adjustments' => $adjustments,
            'keywords' => array_values(array_unique($keywords)),
        ];
    }

    private function intent(string $t, array $criteria, array $adjustments, array $keywords): string
    {
        if (preg_match('/^(ازيك|ازيكم|السلام|سلام|اهلا|هاي|صباح|مساء|عامل ايه)/u', $t) && ! $criteria) {
            return 'greeting';
        }
        if (preg_match('/(شكرا|تسلم|تمام كده|كفايه)/u', $t) && ! $criteria && ! $adjustments) {
            return 'thanks';
        }
        if (preg_match('/(ازاي احجز|طريقه الحجز|احجز ازاي|اطلب ازاي|اتواصل ازاي|ازاي اتواصل)/u', $t)) {
            return 'booking_help';
        }
        $housing = (bool) preg_match('/(شقه|شقق|سكن|غرفه|اوضه|سرير|استوديو|ستوديو|ايجار|ساكن|اسكن|مفروش|شباب|بنات)/u', $t);
        // خدمة صريحة من غير طلب سكن
        if ($keywords && ! $housing && ! isset($criteria['budget'])) {
            return 'services';
        }
        if (preg_match('/(خدمات|خدمه)/u', $t) && ! $housing) {
            return 'services';
        }
        if ($housing || $criteria || $adjustments) {
            return 'housing';
        }

        return 'off_topic';
    }

    /** أكبر مبلغ معقول في الجملة، أو null لو مفيش سعر */
    private function parseBudget(string $t): ?int
    {
        $tokens = array_values(array_filter(explode(' ', $t), fn ($x) => $x !== ''));
        $best = null;

        for ($i = 0; $i < count($tokens); $i++) {
            $token = $this->stripPrefix($tokens[$i]);
            $value = null;
            $next = isset($tokens[$i + 1]) ? $this->stripPrefix($tokens[$i + 1]) : null;

            if (is_numeric($token)) {
                $n = (float) $token;
                if (in_array($next, ['الف', 'الاف'], true) && $n < 100) {
                    $value = (int) round($n * 1000);
                    $i++;
                } elseif ($n >= 100) {
                    $value = (int) round($n);
                }
            } elseif ($token === 'الفين') {
                $value = 2000;
            } elseif ($token === 'الف') {
                $value = 1000;
            } elseif (isset(self::SMALL[$token]) && in_array($next, ['الف', 'الاف'], true)) {
                $value = self::SMALL[$token] * 1000;
                $i++;
            } elseif (isset(self::HUNDREDS[$token])) {
                $value = self::HUNDREDS[$token];
            }

            if ($value === null) {
                continue;
            }

            // «وخمسمية» أو «ونص» أو «و خمسين» بعد المبلغ
            $j = $i + 1;
            if (isset($tokens[$j]) && $tokens[$j] === 'و') {
                $j++;
            }
            if (isset($tokens[$j])) {
                $tail = $tokens[$j];
                $joined = str_starts_with($tail, 'و') && mb_strlen($tail) > 1;
                if ($joined || $j > $i + 1) {
                    $word = $joined ? mb_substr($tail, 1) : $tail;
                    if ($word === 'نص' && $value >= 1000) {
                        $value += 500;
                    } elseif (isset(self::HUNDREDS[$word])) {
                        $value += self::HUNDREDS[$word];
                    } elseif (isset(self::TENS[$word])) {
                        $value += self::TENS[$word];
                    } elseif (is_numeric($word) && (int) $word < 1000) {
                        $value += (int) $word;
                    }
                }
            }

            if ($value >= 100 && $value <= 200000) {
                $best = max($best ?? 0, $value);
            }
        }

        return $best;
    }

    private function stripPrefix(string $token): string
    {
        // بالفين / ب2000 / لالف
        if (mb_strlen($token) > 1 && in_array(mb_substr($token, 0, 1), ['ب', 'ل'], true)) {
            $rest = mb_substr($token, 1);
            if (is_numeric($rest) || $rest === 'الف' || $rest === 'الفين'
                || isset(self::HUNDREDS[$rest]) || isset(self::SMALL[$rest])) {
                return $rest;
            }
        }

        return $token;
    }

    private function matchLocation(string $t, array $knownLocations): ?string
    {
        $candidates = [];
        foreach ($knownLocations as $location) {
            $location = trim((string) $location);
            if ($location === '') {
                continue;
            }
            $candidates[] = $location;
            foreach (preg_split('/[-–—،,|]/u', $location) as $part) {
                $part = trim($part);
                if (mb_strlen($part) >= 3) {
                    $candidates[] = $part;
                }
            }
        }
        $candidates = array_values(array_unique($candidates));
        // الأطول الأول، عشان «شرق النيل» تكسب «النيل»
        usort($candidates, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));

        foreach ($candidates as $candidate) {
            $needle = self::normalize($candidate);
            // بني سويف لوحدها هي المدينة كلها، مش فلتر مفيد
            if ($needle === '' || $needle === 'بني سويف' || $needle === 'بنسويف') {
                continue;
            }
            if (str_contains($t, $needle)) {
                return $candidate;
            }
        }

        return null;
    }
}
