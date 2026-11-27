<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Registration extends Model {
 protected $fillable=['user_id','sport_id','status','fee'];
 public function user(){ return $this->belongsTo(User::class); }
 public function sport(){ return $this->belongsTo(Sport::class); }
 public function payment(){ return $this->hasOne(Payment::class); }
}
