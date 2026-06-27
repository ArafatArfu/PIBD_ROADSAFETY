<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    /**
     * Accounts that are allowed to access the administration panel.
     */
    public const ADMIN_ACCOUNT_TYPES = [
        'super_admin',
        'admin',
        'program_manager',
        'course_manager',
        'certificate_manager',
        'content_manager',
        'reviewer',
        'report_viewer',
    ];

    protected $fillable = [
        'name',
        'phone',
        'email',
        'phone_verified_at',
        'email_verified_at',
        'account_type',
        'status',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'phone_verified_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function volunteerProfile(): HasOne
    {
        return $this->hasOne(VolunteerProfile::class);
    }

    public function approvedVolunteerProfiles(): HasMany
    {
        return $this->hasMany(
            VolunteerProfile::class,
            'approved_by'
        );
    }

    public function isAdmin(): bool
    {
        return in_array(
            $this->account_type,
            self::ADMIN_ACCOUNT_TYPES,
            true
        );
    }

    public function isSuperAdmin(): bool
    {
        return $this->account_type === 'super_admin';
    }

    public function isVolunteer(): bool
    {
        return $this->account_type === 'volunteer';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function accountTypeLabel(): string
    {
        return ucwords(
            str_replace('_', ' ', $this->account_type)
        );
    }
}