<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'task';
    protected $fillable = [
        'id',
        'project_id',
        'user_id',
        'task',
        'due_date',
        'status',
        'due_date',
        'created_at',
        'updated_at',
    ];
}
