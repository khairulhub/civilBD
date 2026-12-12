<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialLog extends Model
{
    use HasFactory;
    protected $fillable = ['project_id', 'product_id', 'quantity', 'unit', 'unit_cost', 'total_cost', 'type', 'notes', 'media'];

    
    protected $attributes = [
    'media' => '[]',
];



    protected $casts = ['quantity' => 'decimal:2', 'unit_cost' => 'decimal:2', 'total_cost' => 'decimal:2', 'media' => 'array'];
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
}
