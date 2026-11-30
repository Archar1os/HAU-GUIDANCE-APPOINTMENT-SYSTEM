<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'appointment_id', 'student_user_id', 'counselor_user_id', 'session_notes', 'case_status'
])]
class CaseRecord extends Model
{
    use HasFactory;

    public function appointment() {
        return $this->belongsTo(Appointment::class);
    }
    
    public function student() {
        return $this->belongsTo(User::class, 'student_user_id');
    }
}