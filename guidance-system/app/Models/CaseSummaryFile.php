<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CaseSummaryFile extends Model
{
    protected $fillable = ['case_record_id','file_path','generated_by_user_id','recipient_email','sent_at'];
    protected $casts = ['sent_at' => 'datetime'];
    public function caseRecord() { return $this->belongsTo(CaseRecord::class); }
}