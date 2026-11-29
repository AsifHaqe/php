<?php
namespace App\Http\Controllers;
use App\Models\{Appointment,Doctor,Employee,Payroll,SalaryAssignment,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ModuleThreeController extends Controller
{
    private function staffList(){
        $doctors=Doctor::with('user')->orderBy('name')->get()->map(fn($d)=>['type'=>'doctor','id'=>$d->id,'name'=>$d->name,'email'=>$d->email ?? optional($d->user)->email,'title'=>$d->speciality,'active'=>$d->is_active,'record'=>$d]);
        $employees=Employee::with('user')->orderBy('id','desc')->get()->map(fn($e)=>['type'=>'employee','id'=>$e->id,'name'=>$e->user->name,'email'=>$e->user->email,'title'=>$e->job_title,'active'=>$e->is_active,'record'=>$e]);
        return $doctors->concat($employees);
    }
    public function staff(){ $staff=$this->staffList(); return view('admin.module3.staff',compact('staff')); }
    public function createEmployee(){ return view('admin.module3.employee-create'); }
    public function storeEmployee(Request $r){
        $v=$r->validate(['name'=>'required|string|max:255','email'=>'required|email|unique:users,email','phone'=>'nullable|string|max:30','password'=>'required|string|min:8','job_title'=>'required|string|max:120','department'=>'nullable|string|max:120','hire_date'=>'nullable|date']);
        $u=User::create(['name'=>$v['name'],'email'=>$v['email'],'phone'=>$v['phone']??null,'password'=>Hash::make($v['password']),'usertype'=>'3','is_active'=>true]);
        Employee::create(['user_id'=>$u->id,'job_title'=>$v['job_title'],'department'=>$v['department']??null,'hire_date'=>$v['hire_date']??null]);
        return redirect()->route('m3.staff')->with('message','Employee account created.');
    }
    public function createDoctorAccount(Request $r, Doctor $doctor){
        abort_if($doctor->user_id, 409, 'This doctor already has a login account.');
        $v=$r->validate(['email'=>'required|email|unique:users,email','password'=>'required|string|min:8']);
        $u=User::create(['name'=>$doctor->name,'email'=>$v['email'],'phone'=>$doctor->phone,'password'=>Hash::make($v['password']),'usertype'=>'2','is_active'=>$doctor->is_active]);
        $doctor->update(['user_id'=>$u->id,'email'=>$v['email']]);
        return back()->with('message','Doctor login account created. Share the credentials securely with the doctor.');
    }
    public function updateStaff(Request $r,string $type,int $id){
        $r->validate(['name'=>'required|string|max:255','email'=>['nullable','email',Rule::unique('users','email')->ignore($type==='doctor'?optional(Doctor::find($id)?->user)->id:optional(Employee::find($id)?->user)->id)],'phone'=>'nullable|string|max:30','title'=>'nullable|string|max:120','department'=>'nullable|string|max:120','approval_status'=>'nullable|in:pending,approved']);
        if($type==='doctor'){ $d=Doctor::findOrFail($id); $d->name=$r->name; $d->phone=$r->phone??$d->phone; $d->speciality=$r->title??$d->speciality; $d->approval_status=$r->approval_status??$d->approval_status; $d->email=$r->email??$d->email; $d->save(); if($d->user){$d->user->update(['name'=>$r->name,'email'=>$r->email??$d->user->email,'phone'=>$r->phone]);} }
        elseif($type==='employee'){ $e=Employee::with('user')->findOrFail($id); $e->user->update(['name'=>$r->name,'email'=>$r->email??$e->user->email,'phone'=>$r->phone]); $e->update(['job_title'=>$r->title??$e->job_title,'department'=>$r->department??$e->department]); }
        else abort(404);
        return back()->with('message','Staff details updated.');
    }
    public function toggleStaff(string $type,int $id){
        if($type==='doctor'){ $d=Doctor::findOrFail($id); $d->is_active=!$d->is_active; $d->save(); if($d->user)$d->user->update(['is_active'=>$d->is_active]); }
        elseif($type==='employee'){ $e=Employee::with('user')->findOrFail($id); $e->is_active=!$e->is_active; $e->save(); $e->user->update(['is_active'=>$e->is_active]); } else abort(404);
        return back()->with('message','Account status changed.');
    }
    public function salaries(){ $staff=$this->staffList(); $assignments=SalaryAssignment::with('assigner')->latest()->get(); return view('admin.module3.salaries',compact('staff','assignments')); }
    public function assignSalary(Request $r){
        $v=$r->validate(['staff_type'=>'required|in:doctor,employee','staff_id'=>'required|integer','basic_salary'=>'required|numeric|min:0','allowances'=>'nullable|numeric|min:0','deductions'=>'nullable|numeric|min:0','effective_from'=>'required|date']);
        $exists=$v['staff_type']==='doctor'?Doctor::whereKey($v['staff_id'])->exists():Employee::whereKey($v['staff_id'])->exists(); abort_unless($exists,404);
        SalaryAssignment::where('staff_type',$v['staff_type'])->where('staff_id',$v['staff_id'])->whereNull('effective_to')->update(['effective_to'=>now()->toDateString()]);
        SalaryAssignment::create($v+['allowances'=>$v['allowances']??0,'deductions'=>$v['deductions']??0,'assigned_by'=>$r->user()->id]);
        return back()->with('message','Salary structure assigned; previous assignment retained as history.');
    }
    public function payroll(){ $staff=$this->staffList(); $payrolls=Payroll::with('processor')->latest()->get(); return view('admin.module3.payroll',compact('staff','payrolls')); }
    public function createPayroll(Request $r){
        $v=$r->validate(['staff_type'=>'required|in:doctor,employee','staff_id'=>'required|integer','month'=>'required|integer|between:1,12','year'=>'required|integer|min:2020|max:2100']);
        $exists=$v['staff_type']==='doctor'?Doctor::whereKey($v['staff_id'])->exists():Employee::whereKey($v['staff_id'])->exists(); abort_unless($exists,404);
        $salary=SalaryAssignment::where('staff_type',$v['staff_type'])->where('staff_id',$v['staff_id'])->whereDate('effective_from','<=',sprintf('%04d-%02d-28',$v['year'],$v['month']))->where(fn($q)=>$q->whereNull('effective_to')->orWhereDate('effective_to','>=',sprintf('%04d-%02d-01',$v['year'],$v['month'])))->latest('effective_from')->first();
        if(!$salary)return back()->withErrors(['staff_id'=>'No active salary structure exists for this staff member.']);
        if (Payroll::where('staff_type',$v['staff_type'])->where('staff_id',$v['staff_id'])->where('month',$v['month'])->where('year',$v['year'])->exists()) { return back()->withErrors(['staff_id'=>'Payroll already exists for this staff member and month.']); }
        $net=$salary->basic_salary+$salary->allowances-$salary->deductions;
        Payroll::create($v+['basic_salary'=>$salary->basic_salary,'allowances'=>$salary->allowances,'deductions'=>$salary->deductions,'net_salary'=>$net,'processed_by'=>$r->user()->id]);
        return back()->with('message','Payroll record generated.');
    }
    public function markPaid(Payroll $payroll){ $payroll->update(['status'=>'paid','paid_on'=>now()->toDateString()]); return back()->with('message','Payroll marked as paid.'); }
    public function doctorSchedule(Request $r){
        abort_unless((string)$r->user()->usertype === '2' && $r->user()->is_active, 403, 'Active doctor account required.');
        $doctor=Doctor::where('user_id',$r->user()->id)->where('is_active',true)->where('approval_status','approved')->firstOrFail();
        $date=$r->query('date',now()->toDateString());
        $appointments=Appointment::where('doctor',$doctor->name)->whereDate('date',$date)->orderBy('created_at')->get();
        return view('doctor.schedule',compact('doctor','appointments','date'));
    }
    public function consultation(Request $r,Appointment $appointment){
        abort_unless((string)$r->user()->usertype === '2' && $r->user()->is_active, 403, 'Active doctor account required.');
        $doctor=Doctor::where('user_id',$r->user()->id)->where('is_active',true)->where('approval_status','approved')->firstOrFail(); abort_unless($appointment->doctor===$doctor->name,403);
        $v=$r->validate(['consultation_notes'=>'required|string|min:3']); $appointment->update(['consultation_notes'=>$v['consultation_notes'],'status'=>'completed','completed_at'=>now()]);
        return back()->with('message','Consultation history saved.');
    }
}
