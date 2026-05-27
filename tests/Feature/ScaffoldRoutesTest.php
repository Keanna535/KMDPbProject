<?php

use App\Models\Degree;
use App\Models\Student;
use App\Models\UserAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('public scaffold pages are reachable', function () {
    $paths = [
        '/',
        '/about',
        '/profile',
        '/greetings',
        '/mission',
        '/vision',
        '/EOMSPolicy',
    ];

    foreach ($paths as $path) {
        $this->get($path)->assertOk();
    }
});

test('degree crud works with admin auth', function () {
    $admin = UserAccount::create([
        'username' => 'admin_degree',
        'email' => 'admin_degree@example.test',
        'password' => Hash::make('password123'),
        'role' => 'admin',
        'is_active' => true,
    ]);

    $this->withSession(['user_id' => $admin->id])
        ->post(route('degrees.store'), ['name' => 'BS Multimedia Arts'])
        ->assertRedirect(route('degrees.index'));

    $degree = Degree::where('name', 'BS Multimedia Arts')->firstOrFail();

    $this->withSession(['user_id' => $admin->id])
        ->put(route('degrees.update', $degree->id), ['name' => 'BS Multimedia Design'])
        ->assertRedirect(route('degrees.show', $degree->id));

    $this->withSession(['user_id' => $admin->id])
        ->delete(route('degrees.destroy', $degree->id))
        ->assertRedirect(route('degrees.index'));

    expect(Degree::where('name', 'BS Multimedia Design')->exists())->toBeFalse();
});

test('student crud works with degree linkage', function () {
    $admin = UserAccount::create([
        'username' => 'admin_student',
        'email' => 'admin_student@example.test',
        'password' => Hash::make('password123'),
        'role' => 'admin',
        'is_active' => true,
    ]);
    $degree = Degree::create(['name' => 'BS Information Technology']);

    $this->withSession(['user_id' => $admin->id])
        ->post(route('students.store'), [
        'fname' => 'Keanna',
        'mname' => 'Michaela',
        'lname' => 'Perida',
        'contactno' => '+63 981 088 7893',
        'username' => 'keanna.perida',
        'email' => 'keanna@student.local',
        'password' => 'password123',
        'role' => 'student',
        'is_active' => 1,
        'description' => 'Scaffold test student',
        'degree_id' => $degree->id,
    ])->assertRedirect(route('students.index'));

    $student = Student::whereHas('userAccount', function ($query) {
        $query->where('email', 'keanna@student.local');
    })->firstOrFail();

    $this->withSession(['user_id' => $admin->id])
        ->put(route('students.update', $student->id), [
        'fname' => 'Keanna',
        'mname' => 'Michaela',
        'lname' => 'Perida',
        'contactno' => '+63 981 088 7893',
        'username' => 'keanna.perida.updated',
        'email' => 'keanna.upd@student.local',
        'password' => 'password12345',
        'role' => 'student',
        'is_active' => 1,
        'description' => 'Updated student data',
        'degree_id' => $degree->id,
    ])->assertRedirect(route('students.show', $student->id));

    $student->refresh()->load('userAccount');
    expect($student->userAccount)->not->toBeNull();
    expect($student->userAccount->email)->toBe('keanna.upd@student.local');

    $this->withSession(['user_id' => $admin->id])
        ->delete(route('students.destroy', $student->id))
        ->assertRedirect(route('students.index'));

    expect(Student::where('id', $student->id)->exists())->toBeFalse();
});
