<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name_c',
        'description',
        'image_c',
        'color_c'
    ];

    public function experiments()
    {
        return $this->belongsToMany(Experiment::class);
    }
}