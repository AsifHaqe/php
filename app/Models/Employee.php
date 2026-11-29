<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Employee extends Model { protected $fillable=['user_id','job_title','department','hire_date','is_active']; public function user(){ return $this->belongsTo(User::class); } }
