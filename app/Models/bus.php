<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class bus extends Model
{
    protected $fillable = ['plate_number', 'brand', 'type', 'fuel'];

    public function corridor() : BelongsTo {
        return $this->belongsTo(corridor::class);
    }
}
