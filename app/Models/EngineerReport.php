<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EngineerReport extends Model
{
    use HasFactory;
    protected $fillable = ['project_id', 'engineer_id', 'stage_id', 'title', 'content', 'progress', 'media'];
    protected $casts = ['progress' => 'decimal:2', 'media' => 'array'];
protected $attributes = [
    'media' => '[]',
];
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function engineer(): BelongsTo { return $this->belongsTo(User::class, 'engineer_id'); }
    public function stage(): BelongsTo { return $this->belongsTo(ProjectStage::class, 'stage_id'); }
}
