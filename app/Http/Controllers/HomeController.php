<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;


class HomeController extends Controller
{
    public function redirect()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isDoctor()) {
            return redirect()->route('doctor.dashboard');
        }

        $doctors = Schema::hasTable('doctors') ? Doctor::all() : collect();

        return view('dashboard', compact('doctors'));
    }

    public function adminDashboard()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (! Auth::user()->isAdmin()) {
            return redirect()->route('dashboard');
        }

        return view('admin.home');
    }

    public function index()
    {
        $doctors = Schema::hasTable('doctors') ? Doctor::all() : collect();

        return view('dashboard', compact('doctors'));
    }

    public function doctorDashboard()
    {
        $user = Auth::user();

        if (! $user->isDoctor()) {
            return redirect()->route('dashboard');
        }

        $appointments = Appointment::query()
            ->where('doctor', $user->name)
            ->latest('date')
            ->get();

        $totalAppointments = $appointments->count();
        $pendingAppointments = $appointments->filter(
            fn (Appointment $appointment): bool => strtolower((string) $appointment->status) === 'in progress'
        )->count();
        $approvedAppointments = $appointments->filter(
            fn (Appointment $appointment): bool => strtolower((string) $appointment->status) === 'approved'
        )->count();
        $cancelledAppointments = $appointments->filter(
            fn (Appointment $appointment): bool => in_array(
                strtolower((string) $appointment->status),
                ['cancelled', 'canceled'],
                true
            )
        )->count();

        return view('doctor.dashboard', compact(
            'appointments',
            'totalAppointments',
            'pendingAppointments',
            'approvedAppointments',
            'cancelledAppointments'
        ));
    }

    //Appointment function
    public function appointment(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'doctor' => ['required', 'string', 'exists:doctors,name'],
            'date' => ['required', 'date'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $data = new Appointment;
        $data->name = $validated['name'];
        $data->email = $validated['email'];
        $data->phone = $validated['phone'];
        $data->doctor = $validated['doctor'];
        $data->date = $validated['date'];
        $data->message = $validated['message'] ?? null;
        $data->status = 'In progress';
        if (Auth::id()) {
            $data->user_id = Auth::id();
        }

        $data->save();
        return redirect()->back()->with('message', 'Appointment request submitted successfully!');
    }

    public function myappointment(){
        if (Auth::id()) {
            $userid = Auth::id();
            $appoint = Appointment::where('user_id', $userid)->get();
            return view('my_appointment', compact('appoint'));
        }else {
            return redirect()->back();
        }

        return view ('my_appointment');
    }
    public function cancelAppointment($id)
    {
        $appointment = Appointment::findOrFail($id);
        $user = Auth::user();

        abort_unless(
            ! $user->isDoctor()
                && (string) $appointment->user_id === (string) $user->getAuthIdentifier(),
            403
        );

        $appointment->delete();

        return redirect()->back()->with('message', 'Appointment cancelled successfully!');
    }
}
