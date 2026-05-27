@php
    $account = $account ?? null;
    $selectedRole = old('role', $account->role ?? 'student');
    $linkedStudentId = old('link_target_id', $account?->student?->id);
    $linkedTeacherId = old('link_target_id', $account?->teacher?->id);
@endphp

<div class="kmp-field">
    <label for="username">Username</label>
    <input class="kmp-input" type="text" id="username" name="username" value="{{ old('username', $account->username ?? '') }}" required autocomplete="off">
    <small class="kmp-error" data-error-for="username"></small>
</div>

<div class="kmp-field">
    <label for="email">Email</label>
    <input class="kmp-input" type="email" id="email" name="email" value="{{ old('email', $account->email ?? '') }}" required autocomplete="off">
    <small class="kmp-error" data-error-for="email"></small>
</div>

<div class="kmp-field">
    <label for="password">Password</label>
    <input class="kmp-input" type="password" id="password" name="password" {{ $account ? '' : 'required' }} autocomplete="new-password">
    <p class="kmp-muted account-help-text" id="password-help">{{ $account ? 'Leave blank to keep the current password.' : 'Minimum 8 characters.' }}</p>
    <small class="kmp-error" data-error-for="password"></small>
</div>

<div class="kmp-field">
    <label for="role">Role</label>
    <select class="kmp-select" id="role" name="role" required>
        <option value="student" @selected($selectedRole === 'student')>Student</option>
        <option value="teacher" @selected($selectedRole === 'teacher')>Teacher</option>
        <option value="admin" @selected($selectedRole === 'admin')>Admin</option>
    </select>
    <small class="kmp-error" data-error-for="role"></small>
</div>

<div class="kmp-field account-active-field">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1" @checked((string) old('is_active', $account ? (int) $account->is_active : 1) === '1')>
    <label for="is_active">Account is active</label>
    <small class="kmp-error" data-error-for="is_active"></small>
</div>

<div class="kmp-field" id="student-link-field">
    <label for="student_link_target_id">Link Student</label>
    <select class="kmp-select link-target-select" id="student_link_target_id" data-role="student">
        <option value="">No linked student</option>
        @foreach ($students as $student)
            <option value="{{ $student->id }}" @selected((string) $linkedStudentId === (string) $student->id)>
                {{ $student->full_name }}
            </option>
        @endforeach
    </select>
</div>

<div class="kmp-field" id="teacher-link-field">
    <label for="teacher_link_target_id">Link Teacher</label>
    <select class="kmp-select link-target-select" id="teacher_link_target_id" data-role="teacher">
        <option value="">No linked teacher</option>
        @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}" @selected((string) $linkedTeacherId === (string) $teacher->id)>
                {{ $teacher->full_name }}
            </option>
        @endforeach
    </select>
</div>

<input type="hidden" id="link_target_id" name="link_target_id" value="{{ $selectedRole === 'teacher' ? $linkedTeacherId : $linkedStudentId }}">
<small class="kmp-error kmp-span-2" data-error-for="link_target_id"></small>
