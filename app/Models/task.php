<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use  App\Models\User; 

class task extends Model
{
    protected $fillable = [
        'user_id',
        'text'
    ];

    public function task():BelongsTo {
        return $this->belongsTo(User::class, 'user_id','id');
    }
}
