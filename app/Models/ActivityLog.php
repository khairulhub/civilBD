<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'action', 'entity', 'entity_id', 'detail'];
    protected $casts = ['entity_id' => 'integer'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public static function log(?int $userId, string $action, ?string $entity = null, ?int $entityId = null, ?string $detail = null): self {
        return static::create(['user_id' => $userId, 'action' => $action, 'entity' => $entity, 'entity_id' => $entityId, 'detail' => $detail]);
    }
}
