<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    protected $fillable = ['case_record_id','student_user_id','counselor_user_id','scheduled_at','reason','status','completed_at','notes'];
    protected $casts = ['scheduled_at' => 'datetime', 'completed_at' => 'datetime'];
    public function caseRecord() { return $this->belongsTo(CaseRecord::class); }
    public function student() { return $this->belongsTo(User::class, 'student_user_id'); }
    public function counselor() { return $this->belongsTo(User::class, 'counselor_user_id'); }
}