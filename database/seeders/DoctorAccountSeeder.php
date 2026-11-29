<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class DoctorAccountSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('doctor.name');
        $password = config('doctor.password');

        if (! is_string($name) || trim($name) === '') {
            throw new InvalidArgumentException('Set DOCTOR_NAME in .env to the doctor profile name.');
        }

        if (! is_string($password) || strlen($password) < 8) {
            throw new InvalidArgumentException('Set DOCTOR_PASSWORD in .env to a password of at least 8 characters.');
        }

        if (! Doctor::where('name', trim($name))->exists()) {
            throw new InvalidArgumentException('Add a doctor profile whose name matches DOCTOR_NAME before seeding.');
        }

        $doctor = User::firstOrNew(['email' => 'doctor@gmail.com']);
        $doctor->name = trim($name);
        $doctor->usertype = '2';
        $doctor->password = Hash::make($password);
        $doctor->email_verified_at = now();
        $doctor->save();
    }
}
