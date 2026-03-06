<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class corridor extends Model
{
    protected $fillable = ['corridor_code', 'driver_id', 'bus_id', 'duly_date', 'start_time', 'finish_time', 'duly_time_in_minute'];

    public function bus() : HasMany {
        return $this->hasMany(bus::class);
    }

    public function driver() : HasMany {
        return $this->hasMany(driver::class);
    }
}
