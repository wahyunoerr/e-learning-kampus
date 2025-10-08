<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materies extends Model
{
    use SoftDeletes;

    protected $fillable = ['course_id', 'title', 'file_path'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
