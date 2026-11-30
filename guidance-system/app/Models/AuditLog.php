<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = ['actor_user_id','event_type','model_type','model_id','description','metadata','ip_address'];
    protected $casts = ['metadata' => 'array'];
    public function actor() { return $this->belongsTo(User::class, 'actor_user_id'); }
}