<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class AcademicTitleCasting implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return mixed
     */
    public function get($model, string $key, $value, array $attributes)
    {
        $first = "";
        $second = $attributes['title'];
        if (in_array($attributes['academic_thai'], ['ผศ.', 'รศ.', 'ศ.'])) {
            $first = $attributes['academic_thai'];
        }

        if ($attributes['graduate_name_thai'] == 'ปริญญาเอก') {
            $second = "ดร.";
        } elseif ($attributes['position'] == 'อาจารย์' && !in_array($attributes['academic_thai'], ['ผศ.', 'รศ.', 'ศ.'])) {
            $second = "อาจารย์";
        }

        return $first . $second;
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return mixed
     */
    public function set($model, string $key, $value, array $attributes)
    {
        return $value;
    }
}
