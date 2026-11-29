<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AppointmentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_cancel_only_their_own_appointment(): void
    {
        $patient = User::factory()->create();
        $otherPatient = User::factory()->create();
        $ownAppointment = $this->createAppointment($patient->id);
        $otherAppointment = $this->createAppointment($otherPatient->id);

        $this->actingAs($patient)
            ->delete(route('cancel-appointment', $ownAppointment->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('appointments', ['id' => $ownAppointment->id]);

        $this->actingAs($patient)
            ->delete(route('cancel-appointment', $otherAppointment->id))
            ->assertForbidden();

        $this->assertDatabaseHas('appointments', ['id' => $otherAppointment->id]);
    }

    public function test_doctor_cannot_cancel_an_appointment(): void
    {
        $doctor = User::factory()->create(['usertype' => '2']);
        $appointment = $this->createAppointment($doctor->id);

        $this->actingAs($doctor)
            ->delete(route('cancel-appointment', $appointment->id))
            ->assertForbidden();
    }

    public function test_guest_cannot_cancel_an_appointment(): void
    {
        $appointment = $this->createAppointment(null);

        $this->delete(route('cancel-appointment', $appointment->id))
            ->assertRedirect(route('login'));
    }

    public function test_admin_changes_appointment_status_with_post_not_get(): void
    {
        $admin = User::factory()->create(['usertype' => '1']);
        $appointment = $this->createAppointment(null);

        $this->actingAs($admin)
            ->get(route('approved', $appointment->id))
            ->assertStatus(405);

        $this->actingAs($admin)
            ->get(route('canceled', $appointment->id))
            ->assertStatus(405);

        $this->actingAs($admin)
            ->post(route('approved', $appointment->id))
            ->assertRedirect();

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->post(route('canceled', $appointment->id))
            ->assertRedirect();

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'canceled',
        ]);
    }

    public function test_doctor_deletion_requires_admin_and_delete_method(): void
    {
        $admin = User::factory()->create(['usertype' => '1']);
        $doctor = $this->createDoctor();

        $this->actingAs($admin)
            ->get(route('delete_doctor', $doctor->id))
            ->assertStatus(405);

        $this->actingAs($admin)
            ->delete(route('delete_doctor', $doctor->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('doctors', ['id' => $doctor->id]);
    }

    public function test_admin_cannot_upload_a_non_image_as_a_doctor_photo(): void
    {
        $admin = User::factory()->create(['usertype' => '1']);

        $this->actingAs($admin)
            ->post('/upload_doctor', [
                'doctor_name' => 'Dr. Example',
                'phone' => '555-0100',
                'speciality' => 'General',
                'room_number' => '101',
                'doctor_image' => UploadedFile::fake()->create('payload.php', 10, 'application/x-php'),
            ])
            ->assertSessionHasErrors('doctor_image');

        $this->assertDatabaseCount('doctors', 0);
    }

    private function createAppointment(?int $userId): Appointment
    {
        $appointment = new Appointment;
        $appointment->name = 'Test Patient';
        $appointment->email = 'patient@example.com';
        $appointment->doctor = 'Dr. Ada';
        $appointment->date = '2026-12-01';
        $appointment->status = 'In progress';
        $appointment->user_id = $userId;
        $appointment->save();

        return $appointment;
    }

    private function createDoctor(): Doctor
    {
        $doctor = new Doctor;
        $doctor->name = 'Dr. Ada';
        $doctor->phone = '555-0100';
        $doctor->speciality = 'General';
        $doctor->room_number = '101';
        $doctor->save();

        return $doctor;
    }
}
