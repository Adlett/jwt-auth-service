<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'key',
        'name',
        'client_id',
        'client_secret',
        'is_active',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'project_users');
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }
}
