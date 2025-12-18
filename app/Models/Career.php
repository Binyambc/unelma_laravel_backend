<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $table = 'careers';
    
    protected $guarded = [];

    public function applications()
    {
        return $this->hasMany(Career_Apply::class);
    }
}
