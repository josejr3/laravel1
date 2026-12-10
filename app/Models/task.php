<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use  App\Models\User; 
use Illuminate\Database\Eloquent\SoftDeletes;
class task extends Model
{
    protected $fillable = [
        'title',
        'user_id',
        'text'
    ];

    public function user(): BelongsTo
        {
            return $this->belongsTo(User::class, 'user_id', 'id');
        }
}
