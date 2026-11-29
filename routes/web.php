<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

//login route
Route::get('login', function () {
    return view('auth.login');
})->name('login');

//register route
Route::get('register', function () {
    return view('auth.register');
})->name('register');
//Doctor
Route::get('/add_doctor_view', [AdminController::class, 'addview']);
//doctor post route
Route::post('/upload_doctor', [AdminController::class, 'upload']);

//Appointment route
Route::post('/appointment', [HomeController::class, 'appointment']);
//my-appointment
Route::get('/my-appointment', [HomeController::class, 'myAppointment'])->name('my-appointment');

//Approve appointment
Route::get('/approved/{id}', [AdminController::class, 'approveAppointment'])->name('approved');

//Canceled appointment
Route::get('/canceled/{id}', [AdminController::class, 'cancelAppointment'])->name('canceled');
//Delete Doctor
Route::get('/delete_doctor/{id}', [AdminController::class, 'deleteDoctor'])->name('delete_doctor');

//Show appointment for admin
Route::get('/show_appointment', [AdminController::class, 'showAppointment'])->name('show_appointment');

//show doctors for admin
Route::get('/show_doctors', [AdminController::class, 'showDoctors'])->name('show_doctors');

//Show update doctor for admin
Route::get('/update_doctor/{id}', [AdminController::class, 'updateDoctor'])->name('update_doctor'); 

//Edit doctor for admin
Route::post('/edit_doctor/{id}', [AdminController::class, 'editDoctor'])->name('edit_doctor');

//cancel appointment
Route::get('/cancel-appointment/{id}', [HomeController::class, 'cancelAppointment'])->name('cancel-appointment');

Route::get('home', [HomeController::class, 'index']);
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'redirect'])->name('dashboard');
});


// Module 3: Employee and Doctor Management 
Route::middleware(['auth', 'admin'])->prefix('admin/module3')->name('m3.')->group(function () {
    Route::get('/staff', [\App\Http\Controllers\ModuleThreeController::class, 'staff'])->name('staff');
    Route::get('/employees/create', [\App\Http\Controllers\ModuleThreeController::class, 'createEmployee'])->name('employee.create');
    Route::post('/employees', [\App\Http\Controllers\ModuleThreeController::class, 'storeEmployee'])->name('employee.store');
    Route::post('/doctors/{doctor}/account', [\App\Http\Controllers\ModuleThreeController::class, 'createDoctorAccount'])->name('doctor.account');
    Route::put('/staff/{type}/{id}', [\App\Http\Controllers\ModuleThreeController::class, 'updateStaff'])->name('staff.update');
    Route::post('/staff/{type}/{id}/toggle', [\App\Http\Controllers\ModuleThreeController::class, 'toggleStaff'])->name('staff.toggle');
    Route::get('/salaries', [\App\Http\Controllers\ModuleThreeController::class, 'salaries'])->name('salaries');
    Route::post('/salaries', [\App\Http\Controllers\ModuleThreeController::class, 'assignSalary'])->name('salary.assign');
    Route::get('/payroll', [\App\Http\Controllers\ModuleThreeController::class, 'payroll'])->name('payroll');
    Route::post('/payroll', [\App\Http\Controllers\ModuleThreeController::class, 'createPayroll'])->name('payroll.create');
    Route::post('/payroll/{payroll}/paid', [\App\Http\Controllers\ModuleThreeController::class, 'markPaid'])->name('payroll.paid');
});
Route::middleware(['auth'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/schedule', [\App\Http\Controllers\ModuleThreeController::class, 'doctorSchedule'])->name('schedule');
    Route::post('/appointments/{appointment}/consultation', [\App\Http\Controllers\ModuleThreeController::class, 'consultation'])->name('consultation');
});

Route::get('/debug-laravel', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'base_url' => $request->getBaseUrl(),
        'path_info' => $request->getPathInfo(),
        'request_uri' => $request->getRequestUri(),
        'script_name' => $request->server('SCRIPT_NAME'),
        'php_self' => $request->server('PHP_SELF'),
        'request_uri_server' => $request->server('REQUEST_URI'),
    ]);
});

Route::get('/admin/debug-laravel', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'base_url' => $request->getBaseUrl(),
        'path_info' => $request->getPathInfo(),
        'request_uri' => $request->getRequestUri(),
        'script_name' => $request->server('SCRIPT_NAME'),
        'php_self' => $request->server('PHP_SELF'),
    ]);
});
