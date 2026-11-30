<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'student_user_id', 
    'counselor_user_id', 
    'consultation_type', 
    'scheduled_at', 
    'status', 
    'teams_meeting_url', 
    'reason_for_consultation', 
    'is_urgent',
    'concern_type' // <-- NEWLY ADDED
])]
class Appointment extends Model
{
    use HasFactory;

    public function student() {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function counselor() {
        return $this->belongsTo(User::class, 'counselor_user_id');
    }

    public function caseRecord() {
        return $this->hasOne(CaseRecord::class);
    }
}