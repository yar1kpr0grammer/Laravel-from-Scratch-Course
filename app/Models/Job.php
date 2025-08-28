<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job_listins'; // Название табицы
    protected $fillable = ['title', 'description']; // Названия полей
}
