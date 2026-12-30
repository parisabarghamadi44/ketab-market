<?php

namespace App\Models\Concerns;

use Morilog\Jalali\Jalalian;

trait HasJalaliDates
{
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if (
            in_array($key, [
                'created_at',
                'updated_at',
                'deleted_at',
                'paid_at',
            ]) && $value
        ) {
            return Jalalian::fromDateTime($value);
        }

        return $value;
    }
}