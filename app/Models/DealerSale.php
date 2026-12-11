<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DealerSale extends Model
{
    use HasFactory;
    protected $fillable = ['sale_no', 'dealer_id', 'customer_name', 'customer_phone', 'subtotal', 'dealer_cost', 'commission', 'total', 'status', 'payment_method', 'notes'];
    protected $casts = ['subtotal' => 'decimal:2', 'dealer_cost' => 'decimal:2', 'commission' => 'decimal:2', 'total' => 'decimal:2'];
    public function dealer(): BelongsTo { return $this->belongsTo(User::class, 'dealer_id'); }
    public function items(): HasMany { return $this->hasMany(DealerSaleItem::class, 'sale_id'); }
}
