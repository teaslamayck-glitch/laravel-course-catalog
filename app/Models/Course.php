<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    use HasFactory;

    /**
     * The attributes that are allowed to be mass assigned.
     */
    protected $fillable = [
        'code',
        'title',
        'description',
        'credits',
        'instructor_id',
    ];

    /**
     * A course belongs to (is taught by) one instructor.
     *
     * Laravel assumes the foreign key on the courses table is
     * "instructor_id", which matches our migration.
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }
}
