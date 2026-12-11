<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'avatar', 'address', 'permissions', 'active'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['email_verified_at' => 'datetime', 'permissions' => 'array', 'active' => 'boolean', 'password' => 'hashed'];

    public function orders(): HasMany { return $this->hasMany(Order::class); }
    public function quoteRequests(): HasMany { return $this->hasMany(QuoteRequest::class); }
    public function projects(): HasMany { return $this->hasMany(Project::class, 'client_id'); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function messages(): HasMany { return $this->hasMany(Message::class, 'sender_id'); }
    public function siteVisits(): HasMany { return $this->hasMany(SiteVisit::class, 'engineer_id'); }
    public function createdSiteVisits(): HasMany { return $this->hasMany(SiteVisit::class, 'created_by'); }
    public function assignedStages(): HasMany { return $this->hasMany(ProjectStage::class, 'assigned_to'); }
    public function engineerReports(): HasMany { return $this->hasMany(EngineerReport::class, 'engineer_id'); }
    public function dealerAssignments(): HasMany { return $this->hasMany(DealerAssignment::class, 'dealer_id'); }
    public function dealerSales(): HasMany { return $this->hasMany(DealerSale::class, 'dealer_id'); }
    public function fileUploads(): HasMany { return $this->hasMany(FileUpload::class); }
    public function reviews(): HasMany { return $this->hasMany(Review::class); }
    public function activityLogs(): HasMany { return $this->hasMany(ActivityLog::class); }

    public function hasRole(string|array $roles): bool {
        if (is_array($roles)) return in_array($this->role, $roles, true);
        return $this->role === $roles;
    }
    public function isAdmin(): bool { return $this->role === 'admin'; }
}
