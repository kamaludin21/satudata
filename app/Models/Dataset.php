<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Dataset extends Model
{
    protected $fillable = [
        'skpd_id',
        'title',
        'description',
        'slug',
        'sources',
        'metadata',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'sources' => 'array',
        'metadata' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function skpd(): BelongsTo
    {
        return $this->belongsTo(Skpd::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function getDownloadableSourcesAttribute(): array
    {
        return collect($this->sources)
            ->where('is_downloadable', true)
            ->values()
            ->toArray();
    }

    public function getApiSourcesAttribute(): array
    {
        return collect($this->sources)
            ->where('category', 'api')
            ->values()
            ->toArray();
    }

    public function getDocumentSourcesAttribute(): array
    {
        return collect($this->sources)
            ->where('category', 'document')
            ->values()
            ->toArray();
    }

    public function getDatasetSourcesAttribute(): array
    {
        return collect($this->sources)
            ->where('category', 'dataset')
            ->values()
            ->toArray();
    }
}
