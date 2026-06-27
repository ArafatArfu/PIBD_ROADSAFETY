<?php

namespace App\Models;

use App\Models\Concerns\HasPublicId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Participant extends Model
{
    use HasFactory;
    use HasPublicId;
    use SoftDeletes;

    protected $fillable = [
        'unique_id',
        'full_name',
        'mobile',
        'email',
        'gender',
        'date_of_birth',
        'address',
        'division',
        'district',
        'upazila',
        'institution',
        'occupation',
        'profile_photo',
        'remarks',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    protected function publicIdPrefix(): string
    {
        return 'PIPT';
    }
}