<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class driver extends Model
{
    protected $fillable = ['driver_id', 'name', 'age', 'gender', 'phone_number', 'address', 'email' ];
    protected $primaryKey = 'driver_id';
    protected $keyType = 'string';
    public $incrementing = false;

    public function corridor() : BelongsTo {
        return $this->belongsTo(corridor::class);
    }

}
