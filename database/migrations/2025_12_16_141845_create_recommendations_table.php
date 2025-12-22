<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('job_id')->constrained('jobs')->onDelete('cascade');
            $table->decimal('score', 5, 2)->default(0); // 0 - 100
            $table->json('matching_skills')->nullable(); // [{skill_id, skill_name, weight}]
            $table->text('explanation')->nullable();
            $table->boolean('is_viewed')->default(false);
            $table->boolean('is_dissmissed')->default(false);
            $table->timestamp('generated_at')->useCurrent();
            $table->timestamps();

            $table->index('user_id');
            $table->index('job_id');
            $table->index('score');
            $table->index(['user_id', 'is_dissmissed']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('recommendations');
    }
};
