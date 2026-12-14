<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experiment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'title',
        'introduction',
        'materials',
        'procedure',
        'result',
        'explanation',
        'image_e',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}