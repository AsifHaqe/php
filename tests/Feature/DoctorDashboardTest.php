<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Database\Seeders\DoctorAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_only_sees_appointments_for_their_profile_name(): void
    {
        $doctor = User::factory()->create([
            'name' => 'Dr. Ada',
            'usertype' => '2',
        ]);

        $this->createAppointment('Patient One', 'Dr. Ada');
        $this->createAppointment('Patient Two', 'Dr. Other');

        $this->actingAs($doctor)
            ->get(route('doctor.dashboard'))
            ->assertOk()
            ->assertSee('View only')
            ->assertSee('Your appointments')
            ->assertSee('Patient One')
            ->assertDontSee('Patient Two');
    }

    public function test_patients_cannot_open_the_doctor_dashboard(): void
    {
        $patient = User::factory()->create(['usertype' => '0']);

        $this->actingAs($patient)
            ->get(route('doctor.dashboard'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_patient_appointment_is_shown_to_the_selected_doctor(): void
    {
        $doctor = User::factory()->create([
            'name' => 'Dr. Ada',
            'usertype' => '2',
        ]);
        $this->createDoctorProfile('Dr. Ada');

        $this->post('/appointment', [
            'name' => 'Riley Patient',
            'email' => 'riley@example.com',
            'phone' => '555-0100',
            'doctor' => 'Dr. Ada',
            'date' => '2026-12-01',
            'message' => 'Consultation',
        ])->assertRedirect();

        $this->actingAs($doctor)
            ->get(route('doctor.dashboard'))
            ->assertOk()
            ->assertSee('Riley Patient')
            ->assertSee('Consultation');
    }

    public function test_doctor_account_seeder_creates_the_requested_login(): void
    {
        config([
            'doctor.name' => 'Dr. Ada',
            'doctor.password' => 'private-demo-password',
        ]);

        $this->createDoctorProfile('Dr. Ada');
        $this->seed(DoctorAccountSeeder::class);

        $doctor = User::where('email', 'doctor@gmail.com')->firstOrFail();
        $this->assertSame('2', (string) $doctor->usertype);

        $this->post('/login', [
            'email' => 'doctor@gmail.com',
            'password' => 'private-demo-password',
        ])->assertRedirect('/dashboard');

        $this->get(route('dashboard'))
            ->assertRedirect(route('doctor.dashboard'));
    }

    private function createAppointment(string $patient, string $doctor): void
    {
        $appointment = new Appointment;
        $appointment->name = $patient;
        $appointment->email = strtolower(str_replace(' ', '.', $patient)).'@example.com';
        $appointment->doctor = $doctor;
        $appointment->date = '2026-12-01';
        $appointment->status = 'In progress';
        $appointment->save();
    }

    private function createDoctorProfile(string $name): void
    {
        $doctor = new Doctor;
        $doctor->name = $name;
        $doctor->phone = '555-0100';
        $doctor->speciality = 'General';
        $doctor->room_number = '101';
        $doctor->save();
    }
}
