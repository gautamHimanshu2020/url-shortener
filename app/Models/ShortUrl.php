<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'company_id', 'long_url', 'short_code', 'hits'])]
class ShortUrl extends Model
{
    use HasFactory;

    // Relationships 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // Accessor 
    public function getShortLinkAttribute(): string
    {
        return url('/r/' . $this->short_code);
    }
}