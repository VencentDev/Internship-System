<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class submitted_task extends Model
{
    use HasFactory;

    protected $fillable = ['trainee_id', 'file_path,','assignment_id'];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class, 'assignment_id');
    }
    public function trainee()
    {
    return $this->belongsTo(User::class, 'trainee_id');
    }
}
