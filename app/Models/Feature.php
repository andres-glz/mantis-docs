<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    /** @use HasFactory<\Database\Factories\FeatureFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'mantis_id',
    ];

    public function mantis()
    {
        return $this->belongsTo(Mantis::class);
    }
}
