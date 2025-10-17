<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $primaryKey = 'proj_id';
    protected $fillable =[
        'proj_name',
        'image',
        'coord_id'
    ];
    public function coordinator()
    {
    return $this->belongsTo(User::class, 'coord_id');
    }


    public function assignments()
    {
    return $this->hasMany(Assignment::class, 'proj_id');
    }

    public function trainees()
{
    return $this->belongsToMany(User::class, 'project_user', 'proj_id', 'user_id');
}
}
