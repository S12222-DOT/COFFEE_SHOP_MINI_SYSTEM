<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');              // Primary key
            $table->string('name');                // User name
            $table->string('email')->unique();     // Email
            $table->timestamp('email_verified_at')->nullable(); // Email verification
            $table->string('password');            // Password
            $table->tinyInteger('role')->default(0); // Role
            $table->rememberToken();               // Remember token
            $table->timestamps();                  // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
