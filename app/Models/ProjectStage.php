<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectStage extends Model
{
    use HasFactory;
    protected $fillable = ['project_id', 'name', 'order', 'floor', 'status', 'progress', 'planned_cost', 'actual_cost', 'planned_start', 'planned_end', 'actual_start', 'actual_end', 'notes', 'assigned_to', 'media'];
    protected $casts = ['planned_start' => 'date', 'planned_end' => 'date', 'actual_start' => 'date', 'actual_end' => 'date', 'progress' => 'decimal:2', 'planned_cost' => 'decimal:2', 'actual_cost' => 'decimal:2', 'media' => 'array'];

    protected $attributes = [
    'media' => '[]',
];
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function assignedTo(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function reports(): HasMany { return $this->hasMany(EngineerReport::class, 'stage_id'); }
}
