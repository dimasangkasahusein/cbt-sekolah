<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class QuestionBank extends Model
{
    protected $fillable = ['name', 'subject_id', 'class_room_id', 'description', 'is_active', 'created_by'];

    public function subject() { return $this->belongsTo(Subject::class); }
    public function classRoom() { return $this->belongsTo(ClassRoom::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function questions() { return $this->hasMany(Question::class); }
}