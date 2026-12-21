<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseModule extends Model
{
    protected $fillable = ['course_id', 'title', 'topics', 'sort_order'];

    protected $casts = ['topics' => 'array'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
