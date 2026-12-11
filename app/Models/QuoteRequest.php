<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QuoteRequest extends Model
{
    use HasFactory;
    protected $fillable = ['request_number', 'user_id', 'location', 'plot_size', 'building_type', 'floors', 'budget', 'quality_grade', 'notes', 'status', 'quoted_amount', 'project_id'];
    protected $casts = ['budget' => 'decimal:2', 'quoted_amount' => 'decimal:2'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function siteVisit(): HasOne { return $this->hasOne(SiteVisit::class); }
}
