<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Femme extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prenoms',
        'usine_id',
        'date_naissance',
        'contact',
        'fonction',
        'situation_matrimoniale',
    ];

    public function usine()
    {
        return $this->belongsTo(Usine::class);
    }
}
