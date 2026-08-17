<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_id',
        'name',
        'slug',
        'image',
        'keywords',
        'description',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($portfolio) {
            if (empty($portfolio->slug)) {
                $portfolio->slug = Str::slug($portfolio->name);
            }
        });

        static::updating(function ($portfolio) {
            if ($portfolio->isDirty('name') && empty($portfolio->slug)) {
                $portfolio->slug = Str::slug($portfolio->name);
            }
        });
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    /**
     * Get the services for the portfolio.
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'service_portfolio');
    }
}
