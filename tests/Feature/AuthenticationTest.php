<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang Kembali');
    }

    public function test_register_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Registrasi Mahasiswa UINSI');
        $response->assertSee('Nomor Telepon');
    }

    public function test_student_can_register_with_nim_and_academic_data(): void
    {
        $response = $this->post('/register', [
            'name' => 'Muhammad Bintang',
            'email' => 'bintang@mhs.uinsi.ac.id',
            'nim' => '2111102431099',
            'faculty' => 'Fakultas Tarbiyah dan Ilmu Keguruan (FTIK)',
            'study_program' => 'Pendidikan Agama Islam',
            'phone_number' => '081234567899',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'bintang@mhs.uinsi.ac.id',
            'nim' => '2111102431099',
            'role' => 'student',
        ]);
    }

    public function test_registration_requires_unique_nim(): void
    {
        User::create([
            'name' => 'Existing Student',
            'email' => 'existing@mhs.uinsi.ac.id',
            'nim' => '2111102431001',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
        ]);

        $response = $this->post('/register', [
            'name' => 'New Student',
            'email' => 'new@mhs.uinsi.ac.id',
            'nim' => '2111102431001', // Duplicate NIM
            'faculty' => 'FTIK',
            'study_program' => 'PAI',
            'phone_number' => '081234567888',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertSessionHasErrors('nim');
    }

    public function test_student_can_login_and_is_redirected_to_student_dashboard(): void
    {
        $student = User::create([
            'name' => 'Mahasiswa Test',
            'email' => 'test@mhs.uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'nim' => '2111102431088',
        ]);

        $response = $this->post('/login', [
            'email' => 'test@mhs.uinsi.ac.id',
            'password' => 'Password123!',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@uinsi.ac.id',
            'password' => 'Password123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::create([
            'name' => 'Mahasiswa Test',
            'email' => 'test@mhs.uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
        ]);

        $response = $this->post('/login', [
            'email' => 'test@mhs.uinsi.ac.id',
            'password' => 'WrongPassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = User::create([
            'name' => 'Mahasiswa Test',
            'email' => 'test@mhs.uinsi.ac.id',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
        ]);

        $this->actingAs($user);
        $response = $this->post('/logout');

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
