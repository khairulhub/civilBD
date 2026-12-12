<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CivilRepresentative extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialization',
        'is_available'
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function chatMessages(): HasMany {
        return $this->hasMany(ChatMessage::class, 'civil_representative_id');
    }

    public function scopeAvailable($query) {
        return $query->where('is_available', true);
    }
}