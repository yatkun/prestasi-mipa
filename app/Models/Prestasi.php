<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Prestasi extends Model
{
    protected $guarded = [];

    public function scopeFilterTingkat($query, $tingkat)
    {
        // Jika "All", jangan filter apa pun
        if ($tingkat === 'All' || $tingkat === '' || $tingkat === null) {
            return $query;
        }

        return $query->where('tingkat', $tingkat);
    }
}
