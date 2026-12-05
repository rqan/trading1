<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValueSnapshot extends Model
{
    protected $guarded = [];

    protected $casts = [
        'recorded_on' => 'date',
    ];

    public function casting()
    {
        return $this->belongsTo(Casting::class);
    }
}
