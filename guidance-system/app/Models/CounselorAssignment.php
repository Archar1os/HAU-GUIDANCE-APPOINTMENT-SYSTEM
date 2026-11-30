<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CounselorAssignment extends Model
{
    protected $fillable = ['counselor_user_id','department','effective_from','effective_to','changed_by_user_id','change_type','reason'];
    protected $casts = ['effective_from' => 'datetime', 'effective_to' => 'datetime'];
    public function counselor() { return $this->belongsTo(User::class, 'counselor_user_id'); }
    public function changedBy() { return $this->belongsTo(User::class, 'changed_by_user_id'); }
}