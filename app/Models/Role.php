<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['project_id', 'key'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
