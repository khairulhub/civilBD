<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;
    protected $fillable = ['project_code', 'name', 'client_id', 'building_type', 'area', 'floors', 'quality_grade', 'location', 'total_estimate', 'total_paid', 'progress', 'start_date', 'expected_end', 'actual_end', 'status', 'cover_image', 'civil_representative_id'];
    protected $casts = ['start_date' => 'date', 'expected_end' => 'date', 'actual_end' => 'date', 'area' => 'decimal:2', 'total_estimate' => 'decimal:2', 'total_paid' => 'decimal:2', 'progress' => 'decimal:2'];

    public function client(): BelongsTo { return $this->belongsTo(User::class, 'client_id'); }
    public function civilRepresentative(): BelongsTo {
        return $this->belongsTo(CivilRepresentative::class, 'civil_representative_id');
    }
    public function stages(): HasMany { return $this->hasMany(ProjectStage::class); }
    public function orders(): HasMany { return $this->hasMany(Order::class); }
    public function quoteRequests(): HasMany { return $this->hasMany(QuoteRequest::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function materialLogs(): HasMany { return $this->hasMany(MaterialLog::class); }
    public function messages(): HasMany { return $this->hasMany(Message::class); }
    public function engineerReports(): HasMany { return $this->hasMany(EngineerReport::class); }
}
