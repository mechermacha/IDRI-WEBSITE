<?php

namespace App\Models\Concerns;

/**
 * Reads a bilingual column pair such as title_en / title_sw.
 * Falls back to English when the Kiswahili text is empty.
 */
trait Translatable
{
    public function tr(string $field): mixed
    {
        $value = $this->{$field . '_' . app()->getLocale()} ?? null;

        if (is_array($value) ? count($value) > 0 : filled($value)) {
            return $value;
        }

        return $this->{$field . '_en'} ?? null;
    }
}
