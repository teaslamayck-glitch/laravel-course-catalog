<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instructor extends Model
{
    use HasFactory;

    /**
     * The attributes that are allowed to be mass assigned.
     */
    protected $fillable = [
        'name',
        'email',
        'department',
    ];

    /**
     * An instructor teaches many courses.
     *
     * Laravel assumes the foreign key on the courses table is
     * "instructor_id" (the model name + "_id"), which matches our migration.
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}
