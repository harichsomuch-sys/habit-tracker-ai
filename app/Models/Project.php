<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    protected $fillable = ['user_id', 'title', 'description', 'daily_target', 'progress'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function tasks()
{
    return $this->hasMany(Task::class);
}
}