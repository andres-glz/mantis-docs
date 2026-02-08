<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mantis extends Model
{
    /** @use HasFactory<\Database\Factories\MantisFactory> */
    use HasFactory;

    protected $fillable = [
        'url',
        'title',
        'sprint',
        'tipo',
    ];

    public function features()
    {
        return $this->hasMany(Feature::class);
    }
}
