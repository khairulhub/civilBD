<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['order_number', 'user_id', 'subtotal', 'delivery_charge', 'total', 'status', 'delivery_address', 'delivery_note', 'vehicle_type', 'payment_method', 'payment_status', 'project_id'];
    protected $casts = ['subtotal' => 'decimal:2', 'delivery_charge' => 'decimal:2', 'total' => 'decimal:2'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function payment(): HasOne { return $this->hasOne(Payment::class); }
}
