<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;


class AdminController extends Controller
{
    public function addview()
    {
        return view('admin.add_doctor');
    }

    public function upload(Request $request)
    {
        $validated = $request->validate([
            'doctor_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'speciality' => ['required', 'string', 'max:255'],
            'room_number' => ['required', 'string', 'max:50'],
            'doctor_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $doctor = new Doctor;
        $doctor->name = $validated['doctor_name'];
        $doctor->phone = $validated['phone'];
        $doctor->speciality = $validated['speciality'];
        $doctor->room_number = $validated['room_number'];
        $doctor->doctor_image = $this->storeDoctorImage($request->file('doctor_image'));

        $doctor->save();

        return redirect()->back()->with('message', 'Doctor added successfully');
    }

    public function showAppointment()
    {
        $data = Appointment::all();
        return view('admin.show_appointment', compact('data'));
    }

    public function approveAppointment($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'approved';
        $appointment->save();

        return redirect()->back();
    }

    public function cancelAppointment($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'canceled';
        $appointment->save();

        return redirect()->back();
    }

    public function showDoctors()
    {
        return view('admin.show_doctors', ['doctors' => Doctor::all()]);
    }

    public function deleteDoctor($id)
    {
        Doctor::findOrFail($id)->delete();

        return redirect()->back()->with('message', 'Doctor deleted successfully');
    }

    public function updateDoctor($id)
    {
        return view('admin.update_doctor', ['doctor' => Doctor::findOrFail($id)]);
    }

    public function editDoctor(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'speciality' => ['required', 'string', 'max:255'],
            'room_number' => ['required', 'string', 'max:50'],
            'doctor_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $doctor = Doctor::findOrFail($id);
        $doctor->name = $validated['name'];
        $doctor->phone = $validated['phone'];
        $doctor->speciality = $validated['speciality'];
        $doctor->room_number = $validated['room_number'];

        if ($request->hasFile('doctor_image')) {
            $doctor->doctor_image = $this->storeDoctorImage($request->file('doctor_image'));
        }

        $doctor->save();

        return redirect()->back()->with('message', 'Doctor updated successfully');
    }

    private function storeDoctorImage(UploadedFile $image): string
    {
        $directory = public_path('doctorimage');
        File::ensureDirectoryExists($directory);

        $filename = $image->hashName();
        $image->move($directory, $filename);

        return $filename;
    }
}