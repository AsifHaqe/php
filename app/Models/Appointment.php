<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Appointment extends Model { protected $fillable=['name','email','phone','doctor','date','message','status','user_id','consultation_notes','completed_at']; protected $casts=['completed_at'=>'datetime']; }
