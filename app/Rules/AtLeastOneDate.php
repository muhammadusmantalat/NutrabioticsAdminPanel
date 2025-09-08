<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class AtLeastOneDate implements Rule
{
     public function passes($attribute, $value)
    {
        // Check if at least one start_date and one expiry_date are not null
        return !empty(array_filter($value, function($date) {
            return !is_null($date);
        }));
    }

    public function message()
    {
        return 'The :attribute field is required.';
    }
}
