<?php

namespace App\Models;

use App\Models\Concerns\HasPublicId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class VolunteerProfile extends Model
{
    use HasFactory;
    use HasPublicId;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'unique_id',
        'father_name',
        'mother_name',
        'date_of_birth',
        'gender',
        'nationality',
        'alternative_phone',
        'present_address',
        'permanent_address',
        'division',
        'district',
        'upazila',
        'postal_code',
        'institution',
        'department',
        'education_level',
        'occupation',
        'organization',
        'skills',
        'previous_volunteer_experience',
        'preferred_program',
        'preferred_working_district',
        'preferred_working_upazila',
        'availability',
        'areas_of_interest',
        'motivation',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'profile_photo',
        'identification_document',
        'cv_document',
        'application_status',
        'submitted_at',
        'approved_at',
        'approved_by',
        'reviewer_remarks',
        'information_confirmed',
        'code_of_conduct_accepted',
        'safeguarding_accepted',
        'privacy_policy_accepted',
        'communication_consent',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'information_confirmed' => 'boolean',
            'code_of_conduct_accepted' => 'boolean',
            'safeguarding_accepted' => 'boolean',
            'privacy_policy_accepted' => 'boolean',
            'communication_consent' => 'boolean',
        ];
    }

    protected function publicIdPrefix(): string
    {
        return 'PIVR';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}