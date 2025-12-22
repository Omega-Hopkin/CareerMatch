<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['STUDENT', 'RECRUITER', 'ADMIN'])
                    ->default('STUDENT')
                    ->after('email_verified_at');

            $table->string('company_name')
                    ->nullable()
                    ->after('role');

            $table->text('company_description')
                    ->nullable()
                    ->after('company_name');
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'company_name', 'company_description']);
        });
    }
};