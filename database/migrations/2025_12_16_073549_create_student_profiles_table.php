<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('filiere');
            $table->enum('year', ['1ère', '2ème', '3ème', '4ème', '5ème', 'Master', 'Doctorat']);
            $table->text('bio')->nullable();
            $table->string('location')->nullable();
            $table->string('cv_url')->nullable();
            $table->string('phone')->nullable();
            $table->json('skills')->nullable(); // [{name, level}]
            $table->json('langues')->nullable(); // [{language, level}]
            $table->enum('preference_travail', ['SUR_SITE', 'TELETRAVAIL', 'HYBRIDE'])->default('SUR_SITE');
            $table->timestamps();

            $table->index('filiere');
            $table->index('year');
            $table->index('location');
        });
    }

    public function down(): void {
        Schema::dropIfExists('student_profiles');
    }
};