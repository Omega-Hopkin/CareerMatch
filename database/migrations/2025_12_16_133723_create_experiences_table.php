<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->contrained('student_profiles')->onDelete('cascade');
            $table->string('title');
            $table->string('company');
            $table->enum('type', ['STAGE', 'EMPLOI', 'PROJET', 'BENEVOLAT']);
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->string('location')->nullable();
            $table->timestamps();

            $table->index('profile_id');
            $table->index('type');  
        });
    }

    public function down(): void{
        Schema::dropIfExists('experiences');
    }
};
