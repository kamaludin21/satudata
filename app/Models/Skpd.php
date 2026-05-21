<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skpd extends Model
{
    protected $fillable = [
        'code',
        'name',
        'slug',
        'alias',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function datasets():HasMany
    {
        return $this->hasMany(Dataset::class);
    }

    // make helper for count all datasets related to this skpd
    public function getDatasetsCountAttribute()
    {
        return $this->datasets()->count();
    }
}
