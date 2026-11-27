<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Sport extends Model {
 protected $fillable=['name','description','fee','quota','event_date'];
 protected function casts(): array { return ['event_date'=>'date','fee'=>'integer']; }
 public function registrations(){ return $this->hasMany(Registration::class); }
}
