<?php

use App\Models\Student;
use App\Models\Person;
use App\Models\UserAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function passwordFlowStudent(UserAccount $account, string $lastName = 'Student'): Student
{
    $person = Person::query()->create([
        'first_name' => 'Student',
        'middle_name' => null,
        'last_name' => $lastName,
        'contact_number' => '09123456789',
        'description' => 'Example student',
    ]);

    $account->update(['person_id' => $person->id]);

    return Student::query()->create(['person_id' => $person->id]);
}

test('root route displays login page', function () {
    $this->get(route('login'))->assertOk();
});

test('student login redirects to update password page', function () {
    UserAccount::query()->create([
        'username' => 'student_one',
        'email' => 'student_one@example.test',
        'password' => Hash::make('password123'),
        'role' => 'student',
        'is_active' => true,
        'is_password_changed' => false,
    ]);

    $this->post(route('login.authenticate'), [
        'username' => 'student_one',
        'password' => 'password123',
    ])->assertRedirect(route('password.update.page'));
});

test('student login goes to dashboard after password change', function () {
    $account = UserAccount::query()->create([
        'username' => 'student_changed',
        'email' => 'student_changed@example.test',
        'password' => Hash::make('password123'),
        'role' => 'student',
        'is_active' => true,
        'is_password_changed' => true,
    ]);

    passwordFlowStudent($account, 'Changed');

    $this->post(route('login.authenticate'), [
        'username' => 'student_changed',
        'password' => 'password123',
    ])->assertRedirect(route('student.dashboard'));
});

test('password update page requires student session', function () {
    $this->get(route('password.update.page'))->assertRedirect(route('login'));
});

test('password update page allows changed student access', function () {
    $account = UserAccount::query()->create([
        'username' => 'student_four',
        'email' => 'student_four@example.test',
        'password' => Hash::make('password123'),
        'role' => 'student',
        'is_active' => true,
        'is_password_changed' => true,
    ]);

    passwordFlowStudent($account, 'Four');

    $this
        ->withSession(['user_id' => $account->id])
        ->get(route('password.update.page'))
        ->assertOk();
});

test('student dashboard requires password change', function () {
    $account = UserAccount::query()->create([
        'username' => 'student_five',
        'email' => 'student_five@example.test',
        'password' => Hash::make('password123'),
        'role' => 'student',
        'is_active' => true,
        'is_password_changed' => false,
    ]);

    passwordFlowStudent($account, 'Five');

    $this
        ->withSession(['user_id' => $account->id])
        ->get(route('student.dashboard'))
        ->assertRedirect(route('password.update.page'));
});

test('student password update redirects to student dashboard', function () {
    $account = UserAccount::query()->create([
        'username' => 'student_two',
        'email' => 'student_two@example.test',
        'password' => Hash::make('password123'),
        'role' => 'student',
        'is_active' => true,
        'is_password_changed' => false,
    ]);

    passwordFlowStudent($account, 'Two');

    $response = $this
        ->withSession(['user_id' => $account->id])
        ->put(route('password.update'), [
            'current_password' => 'password123',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('student.dashboard'));

    $this->assertTrue(Hash::check('new-password-123', $account->refresh()->password));
    $this->assertTrue($account->refresh()->is_password_changed);
});

test('correct current password is required for password update', function () {
    $account = UserAccount::query()->create([
        'username' => 'student_three',
        'email' => 'student_three@example.test',
        'password' => Hash::make('password123'),
        'role' => 'student',
        'is_active' => true,
        'is_password_changed' => false,
    ]);

    $originalHash = $account->password;

    $response = $this
        ->withSession(['user_id' => $account->id])
        ->from(route('password.update.page'))
        ->put(route('password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

    $response
        ->assertSessionHasErrors('current_password')
        ->assertRedirect(route('password.update.page'));

    expect($account->refresh()->password)->toBe($originalHash);
});
