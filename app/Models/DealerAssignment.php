<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DealerAssignment extends Model
{
    use HasFactory;
    protected $fillable = ['dealer_id', 'product_id', 'dealer_price', 'commission_pct', 'active'];
    protected $casts = ['dealer_price' => 'decimal:2', 'commission_pct' => 'decimal:2', 'active' => 'boolean'];
    public function dealer(): BelongsTo { return $this->belongsTo(User::class, 'dealer_id'); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
}
