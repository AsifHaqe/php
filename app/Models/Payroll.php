<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payroll extends Model { protected $fillable=['staff_type','staff_id','month','year','basic_salary','allowances','deductions','net_salary','paid_on','status','processed_by']; public function processor(){ return $this->belongsTo(User::class,'processed_by'); } }
