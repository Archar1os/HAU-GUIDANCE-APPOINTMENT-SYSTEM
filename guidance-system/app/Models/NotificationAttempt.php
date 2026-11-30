<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NotificationAttempt extends Model
{
    protected $fillable = ['notification_id','status','error_code','provider_response','attempted_at'];
    protected $casts = ['attempted_at' => 'datetime'];
    public function notification() { return $this->belongsTo(Notification::class); }
}