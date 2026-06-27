<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('volunteer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('unique_id', 30)->nullable()->unique();

            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 30)->nullable();
            $table->string('nationality', 50)->default('Bangladeshi');

            $table->string('alternative_phone', 20)->nullable();
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('division', 100)->nullable();
            $table->string('district', 100)->nullable()->index();
            $table->string('upazila', 100)->nullable();
            $table->string('postal_code', 20)->nullable();

            $table->string('institution')->nullable();
            $table->string('department')->nullable();
            $table->string('education_level')->nullable();
            $table->string('occupation')->nullable();
            $table->string('organization')->nullable();

            $table->longText('skills')->nullable();
            $table->longText('previous_volunteer_experience')->nullable();
            $table->string('preferred_program')->nullable();
            $table->string('preferred_working_district')->nullable();
            $table->string('preferred_working_upazila')->nullable();
            $table->string('availability')->nullable();
            $table->longText('areas_of_interest')->nullable();
            $table->longText('motivation')->nullable();

            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();
            $table->string('emergency_contact_relationship')->nullable();

            $table->string('profile_photo')->nullable();
            $table->string('identification_document')->nullable();
            $table->string('cv_document')->nullable();

            $table->string('application_status', 40)
                ->default('draft')
                ->index();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('reviewer_remarks')->nullable();

            $table->boolean('information_confirmed')->default(false);
            $table->boolean('code_of_conduct_accepted')->default(false);
            $table->boolean('safeguarding_accepted')->default(false);
            $table->boolean('privacy_policy_accepted')->default(false);
            $table->boolean('communication_consent')->default(false);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteer_profiles');
    }
};