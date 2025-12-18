<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career_Apply extends Model
{
    protected $table = 'career_applied';
    protected $guarded = [];

    //one person can apply many jobs
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // For career, one person can Apply multiple jobs
    public function career()
    {
        return $this->belongsTo(Career::class);
    }
}
