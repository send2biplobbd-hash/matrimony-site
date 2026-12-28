<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('profile_code')->nullable()->unique();
            $table->string('name');
            $table->string('gender', 10);
            $table->date('date_of_birth');
            $table->string('marital_status', 20)->default('unmarried');
            $table->string('religion', 30);
            $table->string('education_level', 40);
            $table->string('education', 160);
            $table->string('occupation', 120);
            $table->unsignedInteger('monthly_income')->nullable();
            $table->unsignedSmallInteger('height_cm');
            $table->string('district', 60);
            $table->string('division', 60);
            $table->text('about')->nullable();
            $table->text('family_details')->nullable();
            $table->string('father_occupation', 120)->nullable();
            $table->string('mother_occupation', 120)->nullable();
            $table->unsignedTinyInteger('siblings')->nullable();
            $table->unsignedTinyInteger('partner_age_min')->nullable();
            $table->unsignedTinyInteger('partner_age_max')->nullable();
            $table->string('partner_education', 160)->nullable();
            $table->text('partner_expectations')->nullable();
            $table->string('phone', 20)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_verified')->default(true);
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();

            $table->index(['gender', 'district']);
            $table->index(['religion', 'marital_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
