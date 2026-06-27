<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id', 30)->nullable()->unique();
            $table->string('full_name');
            $table->string('mobile', 20)->nullable()->index();
            $table->string('email')->nullable();
            $table->string('gender', 30)->nullable()->index();
            $table->date('date_of_birth')->nullable();

            $table->text('address')->nullable();
            $table->string('division', 100)->nullable();
            $table->string('district', 100)->nullable()->index();
            $table->string('upazila', 100)->nullable();

            $table->string('institution')->nullable();
            $table->string('occupation')->nullable();
            $table->string('profile_photo')->nullable();
            $table->text('remarks')->nullable();

            $table->string('status', 30)->default('active')->index();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};