<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class EgyptianPhone implements ValidationRule
{
    /**
     * موبايل مصري: 010/011/012/015 وبعده 8 أرقام،
     * بصيغة 01xxxxxxxxx أو +20 أو 0020.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $phone = preg_replace('/[\s\-]/', '', (string) $value);

        if (!preg_match('/^(?:\+20|0020|0)1[0125]\d{8}$/', $phone)) {
            $fail('رقم التليفون لازم يكون موبايل مصري صحيح، مثال 01012345678 أو +201012345678.');
        }
    }
}
