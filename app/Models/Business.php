<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Business extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'social_links' => 'array',
        'opening_hours' => 'array',
        'raw_inputs' => 'array',
        'extracted_data' => 'array',
        'facts_manifest' => 'array',
        'conflicts' => 'array',
        'has_unresolved_conflicts' => 'boolean',
        'is_disambiguated' => 'boolean',
    ];

    public function website(): HasOne
    {
        return $this->hasOne(Website::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(UploadedMedia::class);
    }

    public function disambiguationCandidates(): HasMany
    {
        return $this->hasMany(DisambiguationCandidate::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(GenerationAuditLog::class);
    }
}
