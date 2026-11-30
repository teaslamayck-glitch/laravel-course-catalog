<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();                                   // auto-incrementing primary key (bigint)
            $table->string('name');                         // instructor full name (required)
            $table->string('email')->unique();               // instructor email (must be unique)
            $table->string('department')->nullable();        // optional department name
            $table->timestamps();                            // created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};
