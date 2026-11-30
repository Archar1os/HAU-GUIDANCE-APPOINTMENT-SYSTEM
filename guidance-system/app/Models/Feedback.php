<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $fillable = ['appointment_id','student_user_id','rating','comments','submitted_at'];
    protected $casts = ['submitted_at' => 'datetime'];
    public function appointment() { return $this->belongsTo(Appointment::class); }
    public function student() { return $this->belongsTo(User::class, 'student_user_id'); }
}