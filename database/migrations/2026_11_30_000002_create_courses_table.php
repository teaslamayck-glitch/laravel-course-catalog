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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();                                   // auto-incrementing primary key (bigint)
            $table->string('code')->unique();               // course code, e.g. "SE317" (must be unique)
            $table->string('title');                        // course full title
            $table->text('description')->nullable();        // long course description (optional)
            $table->unsignedTinyInteger('credits')->default(3); // credit hours (0-255, defaults to 3)
            $table->foreignId('instructor_id')              // foreign key column: instructor_id (unsigned bigint)
                ->constrained()                             // references instructors.id and creates the FK constraint
                ->cascadeOnDelete();                        // deleting an instructor deletes their courses
            $table->timestamps();                           // created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
