<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exhibition extends Model
{
    public function artworks() {
        return $this->hasMany(Artwork::class);
    }
}
