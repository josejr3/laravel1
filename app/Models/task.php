<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use  App\Models\User; 
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class task extends Model
{
    protected $fillable = [
        'title',
        'user_id',
        'text'
    ];

    public function user(): BelongsTo
        {
            return $this->belongsTo(User::class);
        }
    public function SahredWhit(): BelongsToMany
        {
            return $this->BelongsToMany(User::class, 'task_user')->wherePivot('permission');
        }
}
