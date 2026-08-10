<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    use HasFactory;

    protected $table = 'class_rooms';
    
    protected $fillable = ['name', 'level', 'is_active'];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}