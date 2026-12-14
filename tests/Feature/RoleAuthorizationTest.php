<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_student_dashboard(): void
    {
        $response = $this->get('/student/dashboard');
        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_admin_dashboard_receives_403(): void
    {
        $student = User::create([
            'name' => 'Student User',
            'email' => 'student@mhs.uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'nim' => '2111102431055',
        ]);

        $response = $this->actingAs($student)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Ringkasan');
    }

    public function test_student_can_update_profile_phone_and_academic_details(): void
    {
        $student = User::create([
            'name' => 'Student User',
            'email' => 'profile-student@mhs.uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'nim' => '2111102431056',
            'phone_number' => '081234567899',
            'faculty' => 'FTIK',
            'study_program' => 'Sistem Informasi',
        ]);

        $response = $this->actingAs($student)->put(route('student.profile.update'), [
            'name' => $student->name,
            'phone_number' => '081234567800',
            'faculty' => 'Fakultas Syariah',
            'study_program' => 'Hukum Keluarga Islam',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'phone_number' => '081234567800',
            'faculty' => 'Fakultas Syariah',
            'study_program' => 'Hukum Keluarga Islam',
        ]);
    }
}
