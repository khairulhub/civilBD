<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_code',
        'quote_request_id',
        'client_name',
        'client_phone',
        'client_email',
        'location',
        'plot_size',
        'building_type',
        'scheduled_date',
        'engineer_id',
        'vehicle_type',
        'vehicle_fare',
        'fare_paid_by',
        'status',
        'checklist',
        'measurements',
        'soil_condition',
        'road_access',
        'utilities',
        'boundary_notes',
        'report',
        'media',
        'completed_at',
        'created_by'
    ];

    // Default JSON values
    protected $attributes = [
        'checklist' => '{}',
        'media' => '[]',
    ];

    protected $casts = [
        'scheduled_date' => 'datetime',
        'completed_at' => 'datetime',
        'checklist' => 'array',
        'media' => 'array',
        'vehicle_fare' => 'decimal:2',
    ];

    public function quoteRequest(): BelongsTo
    {
        return $this->belongsTo(QuoteRequest::class);
    }

    public function engineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
