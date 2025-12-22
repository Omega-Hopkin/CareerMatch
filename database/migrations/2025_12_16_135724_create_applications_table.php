<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('jobs')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->enum('status', ['PENDING', 'REVIEWED', 'ACCEPTED', 'REJECTED', 'WITHDRAWN'])->default('PENDING');
            $table->string('cv_snapshot_url')->nullable();
            $table->text('cover_letter')->nullable();
            $table->text('recruiter_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('applied_at')->useCurrent();
            $table->timestamps();

            //contraintes d'unicité: étudiant peut postuler une seule fois à une offre
            $table->unique(['job_id', 'student_id']);

            $table->index('student_id');
            $table->index('status');
        });
    }

    public function down(): void {
        Schema::dropIfExists('applications');
    }
};
