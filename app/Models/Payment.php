<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = ['payment_no', 'user_id', 'project_id', 'order_id', 'amount', 'type', 'method', 'status', 'due_date', 'paid_date', 'notes', 'attachment'];
    protected $casts = ['amount' => 'decimal:2', 'due_date' => 'date', 'paid_date' => 'date'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
}
