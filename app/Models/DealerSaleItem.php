<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DealerSaleItem extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = ['sale_id', 'product_id', 'quantity', 'unit_price', 'dealer_cost', 'total'];
    protected $casts = ['quantity' => 'decimal:2', 'unit_price' => 'decimal:2', 'dealer_cost' => 'decimal:2', 'total' => 'decimal:2'];
    public function sale(): BelongsTo { return $this->belongsTo(DealerSale::class, 'sale_id'); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
}
