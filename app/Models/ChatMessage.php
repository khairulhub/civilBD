<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'user_id',
        'civil_representative_id',
        'message',
        'role'
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function project(): BelongsTo {
        return $this->belongsTo(Project::class);
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function civilRepresentative(): BelongsTo {
        return $this->belongsTo(CivilRepresentative::class);
    }
}