<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Doctor extends Model { protected $fillable=['name','phone','speciality','room_number','doctor_image','user_id','email','approval_status','is_active']; public function user(){ return $this->belongsTo(User::class); } }
