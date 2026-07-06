<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['project_id', 'title', 'points', 'is_completed'];

    // TAMBAHKAN INI SAJA (Jangan ubah yang lain)
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}