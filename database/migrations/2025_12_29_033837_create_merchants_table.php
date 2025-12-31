<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchants', function (Blueprint $table) {
            $table->id();                          // BIGINT auto increment
            $table->string('name');               // nama merchant
            $table->string('email')->unique();    // email login
            $table->string('password_hash');      // password hash (bukan default users)
            $table->timestamps();                 // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchants');
    }
};
