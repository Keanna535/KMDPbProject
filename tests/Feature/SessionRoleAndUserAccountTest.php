<?php

use App\Exports\UserAccountsExport;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Person;
use App\Models\Course;
use App\Models\UserAccount;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

uses(RefreshDatabase::class);

function accountForRole(string $role): UserAccount
{
    return UserAccount::query()->create([
        'username' => $role.'_user',
        'email' => $role.'@example.test',
        'password' => Hash::make('password123'),
        'role' => $role,
        'is_active' => true,
        'is_password_changed' => true,
    ]);
}

function studentRecord(array $overrides = []): Student
{
    $person = Person::query()->create([
        'first_name' => $overrides['first_name'] ?? 'Student',
        'middle_name' => $overrides['middle_name'] ?? null,
        'last_name' => $overrides['last_name'] ?? 'Record',
        'contact_number' => $overrides['contact_number'] ?? '09123456789',
        'description' => $overrides['description'] ?? 'Student record',
    ]);
    unset($overrides['first_name'], $overrides['middle_name'], $overrides['last_name'], $overrides['contact_number'], $overrides['description']);

    return Student::query()->create(array_merge([
        'person_id' => $person->id,
    ], $overrides));
}

function teacherRecord(array $overrides = []): Teacher
{
    $person = Person::query()->create([
        'first_name' => $overrides['first_name'] ?? 'Teacher',
        'middle_name' => $overrides['middle_name'] ?? null,
        'last_name' => $overrides['last_name'] ?? 'Record',
        'contact_number' => $overrides['contact_number'] ?? '09123456789',
        'description' => $overrides['description'] ?? 'Teacher record',
    ]);
    unset($overrides['first_name'], $overrides['middle_name'], $overrides['last_name'], $overrides['contact_number'], $overrides['description']);

    return Teacher::query()->create(array_merge([
        'person_id' => $person->id,
    ], $overrides));
}

test('unauthenticated users are redirected from guarded routes', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('student.dashboard'))->assertRedirect(route('login'));
    $this->get(route('teacher.dashboard'))->assertRedirect(route('login'));
});

test('role middleware allows and blocks expected dashboards', function () {
    $admin = accountForRole('admin');
    $student = accountForRole('student');
    $teacher = accountForRole('teacher');

    $this->withSession(['user_id' => $admin->id])->get(route('dashboard'))->assertOk();
    $this->withSession(['user_id' => $student->id])->get(route('dashboard'))->assertForbidden();
    $this->withSession(['user_id' => $teacher->id])->get(route('dashboard'))->assertForbidden();
    $this->withSession(['user_id' => $student->id])->get(route('teacher.dashboard'))->assertForbidden();
});

test('login redirects each role to the correct dashboard', function () {
    $admin = accountForRole('admin');
    $student = accountForRole('student');
    $teacher = accountForRole('teacher');

    $studentRecord = studentRecord();
    $teacherRecord = teacherRecord();
    $student->update(['person_id' => $studentRecord->person_id]);
    $teacher->update(['person_id' => $teacherRecord->person_id]);

    $this->post(route('login.authenticate'), [
        'username' => $admin->username,
        'password' => 'password123',
    ])->assertRedirect(route('dashboard'));

    $this->post(route('login.authenticate'), [
        'username' => $student->username,
        'password' => 'password123',
    ])->assertRedirect(route('student.dashboard'));

    $this->post(route('login.authenticate'), [
        'username' => $teacher->username,
        'password' => 'password123',
    ])->assertRedirect(route('teacher.dashboard'));
});

test('database seeder creates the first admin account', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = UserAccount::query()->where('username', 'sysadmin')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->role)->toBe('admin')
        ->and($admin->is_active)->toBeTrue()
        ->and(Hash::check('admin12345', $admin->password))->toBeTrue();
});

test('admin can create student and teacher accounts as json', function () {
    $admin = accountForRole('admin');

    $this->withSession(['user_id' => $admin->id])
        ->postJson(route('accounts.store'), [
            'username' => 'student_json',
            'email' => 'student_json@example.test',
            'password' => 'password123',
            'role' => 'student',
            'is_active' => 1,
        ])
        ->assertCreated()
        ->assertJsonPath('account.role', 'student');

    $this->withSession(['user_id' => $admin->id])
        ->postJson(route('accounts.store'), [
            'username' => 'teacher_json',
            'email' => 'teacher_json@example.test',
            'password' => 'password123',
            'role' => 'teacher',
            'is_active' => 1,
        ])
        ->assertCreated()
        ->assertJsonPath('account.role', 'teacher');
});

test('admin can search accounts as json for ajax table refreshes', function () {
    $admin = accountForRole('admin');
    accountForRole('teacher')->update([
        'username' => 'modal_teacher',
        'email' => 'modal_teacher@example.test',
    ]);
    accountForRole('student')->update([
        'username' => 'outside_search',
        'email' => 'outside_search@example.test',
    ]);

    $response = $this->withSession(['user_id' => $admin->id])
        ->getJson(route('accounts.index', ['q' => 'modal']))
        ->assertOk()
        ->assertJsonStructure(['rows_html', 'pagination_html', 'total', 'query'])
        ->assertJsonPath('total', 1)
        ->assertJsonPath('query', 'modal');

    expect($response->json('rows_html'))->toContain('modal_teacher')
        ->not->toContain('outside_search');
});

test('account create edit and show browser pages redirect to modal index', function () {
    $admin = accountForRole('admin');
    $account = accountForRole('teacher');

    $this->withSession(['user_id' => $admin->id])
        ->get(route('accounts.create'))
        ->assertRedirect(route('accounts.index'));

    $this->withSession(['user_id' => $admin->id])
        ->get(route('accounts.edit', $account->id))
        ->assertRedirect(route('accounts.index'));

    $this->withSession(['user_id' => $admin->id])
        ->get(route('accounts.show', $account->id))
        ->assertRedirect(route('accounts.index'));
});

test('account create and edit endpoints return modal field html as json', function () {
    $admin = accountForRole('admin');
    $account = accountForRole('teacher');

    $createResponse = $this->withSession(['user_id' => $admin->id])
        ->getJson(route('accounts.create'))
        ->assertOk()
        ->assertJsonStructure(['account', 'fields_html', 'action_url'])
        ->assertJsonPath('account', null);

    expect($createResponse->json('fields_html'))->toContain('id="username"')
        ->toContain('Minimum 8 characters.');

    $editResponse = $this->withSession(['user_id' => $admin->id])
        ->getJson(route('accounts.edit', $account->id))
        ->assertOk()
        ->assertJsonStructure(['account', 'fields_html', 'action_url'])
        ->assertJsonPath('account.id', $account->id);

    expect($editResponse->json('fields_html'))->toContain($account->username)
        ->toContain('Leave blank to keep the current password.');
});

test('admin can link accounts to matching unlinked records', function () {
    $admin = accountForRole('admin');
    $student = studentRecord();
    $teacher = teacherRecord();

    $studentResponse = $this->withSession(['user_id' => $admin->id])
        ->postJson(route('accounts.store'), [
            'username' => 'linked_student',
            'email' => 'linked_student@example.test',
            'password' => 'password123',
            'role' => 'student',
            'is_active' => 1,
            'link_target_id' => $student->id,
        ])
        ->assertCreated();

    expect(UserAccount::query()->find($studentResponse->json('account.id'))->person_id)->toBe($student->person_id);

    $teacherResponse = $this->withSession(['user_id' => $admin->id])
        ->postJson(route('accounts.store'), [
            'username' => 'linked_teacher',
            'email' => 'linked_teacher@example.test',
            'password' => 'password123',
            'role' => 'teacher',
            'is_active' => 1,
            'link_target_id' => $teacher->id,
        ])
        ->assertCreated();

    expect(UserAccount::query()->find($teacherResponse->json('account.id'))->person_id)->toBe($teacher->person_id);
});

test('student teacher person and account relationships are normalized', function () {
    $student = studentRecord(['first_name' => 'Norma', 'last_name' => 'Student']);
    $account = accountForRole('student');
    $account->update(['person_id' => $student->person_id]);

    $teacher = teacherRecord(['first_name' => 'Norman', 'last_name' => 'Teacher']);
    $teacherAccount = accountForRole('teacher');
    $teacherAccount->update(['person_id' => $teacher->person_id]);

    expect($student->refresh()->person->full_name)->toBe('Norma Student')
        ->and($student->userAccount->id)->toBe($account->id)
        ->and($account->refresh()->student->id)->toBe($student->id)
        ->and($teacher->refresh()->person->full_name)->toBe('Norman Teacher')
        ->and($teacher->userAccount->id)->toBe($teacherAccount->id)
        ->and($teacherAccount->refresh()->teacher->id)->toBe($teacher->id);
});

test('student course assignments are unique and removed with the student', function () {
    $student = studentRecord();
    $course = Course::query()->create([
        'name' => 'Normalization 101',
        'description' => 'Relational design basics',
    ]);

    $student->courses()->sync([$course->id, $course->id]);

    expect($student->courses()->count())->toBe(1);

    $student->delete();

    $this->assertDatabaseMissing('course_student', [
        'student_id' => $student->id,
        'course_id' => $course->id,
    ]);
});

test('invalid cross role linking is rejected', function () {
    $admin = accountForRole('admin');
    $student = studentRecord();

    $this->withSession(['user_id' => $admin->id])
        ->postJson(route('accounts.store'), [
            'username' => 'bad_teacher_link',
            'email' => 'bad_teacher_link@example.test',
            'password' => 'password123',
            'role' => 'teacher',
            'is_active' => 1,
            'link_target_id' => $student->id,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('link_target_id');
});

test('user account ajax update delete validation and forbidden responses', function () {
    $admin = accountForRole('admin');
    $student = accountForRole('student');
    $account = accountForRole('teacher');

    $this->withSession(['user_id' => $admin->id])
        ->postJson(route('accounts.store'), [
            'username' => '',
            'email' => 'invalid',
            'password' => 'short',
            'role' => 'invalid',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['username', 'email', 'password', 'role']);

    $this->withSession(['user_id' => $admin->id])
        ->putJson(route('accounts.update', $account->id), [
            'username' => 'teacher_updated',
            'email' => 'teacher_updated@example.test',
            'role' => 'teacher',
            'is_active' => 1,
        ])
        ->assertOk()
        ->assertJsonPath('account.username', 'teacher_updated');

    $this->withSession(['user_id' => $student->id])
        ->postJson(route('accounts.store'), [
            'username' => 'blocked',
            'email' => 'blocked@example.test',
            'password' => 'password123',
            'role' => 'student',
            'is_active' => 1,
        ])
        ->assertForbidden();

    $this->withSession(['user_id' => $admin->id])
        ->deleteJson(route('accounts.destroy', $account->id))
        ->assertOk()
        ->assertJsonPath('message', 'User account deleted successfully.');
});

test('admin can download account pdf export', function () {
    $admin = accountForRole('admin');
    accountForRole('teacher')->update([
        'username' => 'pdf_teacher',
        'email' => 'pdf_teacher@example.test',
    ]);

    $response = $this->withSession(['user_id' => $admin->id])
        ->get(route('accounts.export.pdf'))
        ->assertOk();

    expect($response->headers->get('content-disposition'))->toContain('user-accounts.pdf');
});

test('admin can download account excel export', function () {
    Excel::fake();

    $admin = accountForRole('admin');
    $account = accountForRole('teacher');

    $this->withSession(['user_id' => $admin->id])
        ->get(route('accounts.export.excel'))
        ->assertOk();

    Excel::assertDownloaded('user-accounts.xlsx', function (UserAccountsExport $export) use ($account) {
        return $export->collection()->contains(fn (UserAccount $exportedAccount) => $exportedAccount->id === $account->id);
    });
});

test('account exports respect search filter', function () {
    Excel::fake();

    $admin = accountForRole('admin');
    $match = accountForRole('teacher');
    $match->update([
        'username' => 'export_match',
        'email' => 'export_match@example.test',
    ]);
    $outside = accountForRole('student');
    $outside->update([
        'username' => 'export_outside',
        'email' => 'export_outside@example.test',
    ]);

    $this->withSession(['user_id' => $admin->id])
        ->get(route('accounts.export.excel', ['q' => 'match']))
        ->assertOk();

    Excel::assertDownloaded('user-accounts.xlsx', function (UserAccountsExport $export) use ($match, $outside) {
        return $export->collection()->contains(fn (UserAccount $account) => $account->id === $match->id)
            && ! $export->collection()->contains(fn (UserAccount $account) => $account->id === $outside->id);
    });
});

test('admin can upload account profile image', function () {
    Storage::fake('public');

    $admin = accountForRole('admin');
    $account = accountForRole('teacher');
    $image = UploadedFile::fake()->image('profile.png', 500, 400);

    $this->withSession(['user_id' => $admin->id])
        ->post(route('accounts.image.store', $account), ['image' => $image], ['Accept' => 'application/json'])
        ->assertOk()
        ->assertJsonPath('message', 'Profile image uploaded successfully.');

    $account->refresh();

    expect($account->profile_image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($account->profile_image_path);

    [$width, $height] = getimagesize(Storage::disk('public')->path($account->profile_image_path));
    expect($width)->toBe(300)
        ->and($height)->toBe(300);
});

test('invalid account profile image upload is rejected', function () {
    Storage::fake('public');

    $admin = accountForRole('admin');
    $account = accountForRole('teacher');
    $file = UploadedFile::fake()->create('not-image.txt', 1, 'text/plain');

    $this->withSession(['user_id' => $admin->id])
        ->post(route('accounts.image.store', $account), ['image' => $file], ['Accept' => 'application/json'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('image');
});

test('non admin users cannot export accounts or upload account images', function () {
    $student = accountForRole('student');
    $account = accountForRole('teacher');

    $this->withSession(['user_id' => $student->id])
        ->get(route('accounts.export.pdf'))
        ->assertForbidden();

    $this->withSession(['user_id' => $student->id])
        ->get(route('accounts.export.excel'))
        ->assertForbidden();

    $this->withSession(['user_id' => $student->id])
        ->postJson(route('accounts.image.store', $account))
        ->assertForbidden();
});
