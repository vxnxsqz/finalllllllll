<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Artwork extends Model
{
    use SoftDeletes;
    
    public function exhibition() {
        return $this->belongsTo(Exhibition::class);
    }
    public function artist() {
        return $this->belongsTo(Artist::class);
    }
}
