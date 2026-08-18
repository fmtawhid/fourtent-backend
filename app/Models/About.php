<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'subtitle1',
        'title1',
        'description1',
        'image_one',
        'subtitle2',
        'title2',
        'description2',
        'counter1',
        'counter2',
        'counter3',
        'counter4',
        'status',
    ];

    public function values()
    {
        return $this->hasMany(AboutValue::class)->orderBy('sort_order');
    }
}
