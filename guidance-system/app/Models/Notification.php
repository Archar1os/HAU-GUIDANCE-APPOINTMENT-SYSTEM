<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['recipient_user_id','channel','event_type','subject','body','related_model_type','related_model_id','status'];
    public function recipient() { return $this->belongsTo(User::class, 'recipient_user_id'); }
    public function attempts() { return $this->hasMany(NotificationAttempt::class); }
}