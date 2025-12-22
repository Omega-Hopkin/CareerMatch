<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('job_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recruiter_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('moderated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('moderated_at')->nullable();

            $table->string('title');
            $table->text('description');
            $table->enum('type', ['STAGE', 'CDI', 'CDD', 'FREELANCE', 'ALTERNANCE']);
            $table->string('contract_duration')->nullable();
            $table->string('location');
            $table->boolean('remote_possible')->default(false);
            $table->string('experience_required')->nullable();
            $table->string('education_level')->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('status', ['DRAFT', 'PUBLISHED', 'CLOSED', 'ARCHIVED'])->default('DRAFT');
            $table->integer('applications_count')->default(0);
            $table->integer('views_count')->default(0);
            $table->json('required_skills')->nullable(); // [string]
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index('recruiter_id');
            $table->index('type');
            $table->index('status');
            $table->index('is_active');
            $table->index('expires_at');
        });
    }

    public function down(): void {
        Schema::dropIfExists('jobs_offers');
    }
};
