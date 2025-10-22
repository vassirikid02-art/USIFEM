<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usine extends Model
{
    use HasFactory;

    /**
     * Get the region that owns the phone.
     */   
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function statut()
    {
        return $this->belongsTo(Statut::class);
    }
}