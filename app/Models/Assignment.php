<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;
    protected $primaryKey = 'assignment_id';
    protected $fillable =[
        'assignment_name',
        'description',
        'due_date',
        'proj_id',
        'coord_id',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'proj_id');
    }
    public function submittedTasks()
    {
        return $this->hasMany(submitted_task::class, 'assignment_id');
    }
}
