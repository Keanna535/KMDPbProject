@php
    $account = $student->userAccount ?? null;
    $selectedCourses = old('course_ids', isset($student) ? $student->courses->pluck('id')->all() : []);
    $isActive = (string) old('is_active', isset($account) ? (int) $account->is_active : 1);
    $requiresPassword = ! isset($account);
@endphp

<div class="kmp-form-grid">
    <div class="kmp-field">
        <label for="fname">First Name</label>
        <input class="kmp-input" type="text" id="fname" name="fname" value="{{ old('fname', $student->fname ?? '') }}" required>
        @error('fname')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="mname">Middle Name</label>
        <input class="kmp-input" type="text" id="mname" name="mname" value="{{ old('mname', $student->mname ?? '') }}">
        @error('mname')
            <small class="kmp-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="lname">Last Name</label>
        <input class="kmp-input" type="text" id="lname" name="lname" value="{{ old('lname', $student->lname ?? '') }}" required>
        @error('lname')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="contactno">Contact Number</label>
        <input class="kmp-input" type="text" id="contactno" name="contactno" value="{{ old('contactno', $student->contactno ?? '') }}" required>
        @error('contactno')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="username">Username</label>
        <input class="kmp-input" type="text" id="username" name="username" value="{{ old('username', $account->username ?? '') }}" required>
        @error('username')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="email">Account Email</label>
        <input class="kmp-input" type="email" id="email" name="email" value="{{ old('email', $account->email ?? '') }}" required>
        @error('email')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="password">Password</label>
        <input class="kmp-input" type="password" id="password" name="password" {{ $requiresPassword ? 'required' : '' }}>
        @if (! $requiresPassword)
            <p class="kmp-muted" style="margin: 0.35rem 0 0; font-size: 0.84rem;">Leave blank to keep the current password.</p>
        @endif
        @error('password')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="role">Role</label>
        <input class="kmp-input" type="text" id="role" name="role" value="{{ old('role', $account->role ?? 'student') }}" required>
        @error('role')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field" style="display: flex; align-items: center; gap: 0.6rem;">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1" @checked($isActive === '1')>
        <label for="is_active" style="margin: 0;">Account is active</label>
        @error('is_active')
            <p style="color:red; margin: 0;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="degree_id">Degree</label>
        <select class="kmp-select" id="degree_id" name="degree_id">
            <option value="">Select degree</option>
            @foreach ($degrees as $degree)
                <option value="{{ $degree->id }}" @selected((string) old('degree_id', $student->degree_id ?? '') === (string) $degree->id)>
                    {{ $degree->name }}
                </option>
            @endforeach
        </select>
        @error('degree_id')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field kmp-span-2">
        <label id="course_ids_label">Courses</label>
        @if ($courses->isNotEmpty())
            <div class="kmp-checkbox-grid" role="group" aria-labelledby="course_ids_label">
                @foreach ($courses as $course)
                    <label class="kmp-checkbox">
                        <input type="checkbox" name="course_ids[]" value="{{ $course->id }}" @checked(in_array($course->id, $selectedCourses))>
                        <span>{{ $course->name }}</span>
                    </label>
                @endforeach
            </div>
        @else
            <p class="kmp-muted">No courses available yet.</p>
        @endif
        @error('course_ids')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        @error('course_ids.*')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field kmp-span-2">
        <label for="description">Description</label>
        <textarea class="kmp-textarea" id="description" name="description" placeholder="Add a quick note about this student">{{ old('description', $student->description ?? '') }}</textarea>
        @error('description')
            <small class="kmp-error">{{ $message }}</small>
        @enderror
    </div>
</div>
