<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SalaryAssignment extends Model { protected $fillable=['staff_type','staff_id','basic_salary','allowances','deductions','effective_from','effective_to','assigned_by'];
public function assigner(){ return $this->belongsTo(User::class,'assigned_by'); } }
