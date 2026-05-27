@php
    $role = $sessionUser->role ?? null;
@endphp

<nav class="kmp-nav-shell">
    <div class="kmp-container">
        <ul class="kmp-nav">
            @if ($role === 'admin')
                <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Dashboard</a></li>
                <li><a href="{{ route('accounts.index') }}" class="{{ request()->routeIs('accounts.*') ? 'is-active' : '' }}">Accounts</a></li>
                <li><a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.*') ? 'is-active' : '' }}">Teachers</a></li>
                <li><a href="{{ route('studentMgmtHome') }}" class="{{ request()->routeIs('studentMgmtHome') ? 'is-active' : '' }}">Student Hub</a></li>
                <li><a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'is-active' : '' }}">Students</a></li>
                <li><a href="{{ route('degrees.index') }}" class="{{ request()->routeIs('degrees.*') ? 'is-active' : '' }}">Degrees</a></li>
                <li><a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'is-active' : '' }}">Courses</a></li>
            @elseif ($role === 'teacher')
                <li><a href="{{ route('teacher.dashboard') }}" class="{{ request()->routeIs('teacher.dashboard') ? 'is-active' : '' }}">Dashboard</a></li>
                <li><a href="{{ route('studentMgmtHome') }}" class="{{ request()->routeIs('studentMgmtHome') ? 'is-active' : '' }}">Student Hub</a></li>
                <li><a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'is-active' : '' }}">Students</a></li>
                <li><a href="{{ route('degrees.index') }}" class="{{ request()->routeIs('degrees.*') ? 'is-active' : '' }}">Degrees</a></li>
                <li><a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'is-active' : '' }}">Courses</a></li>
            @elseif ($role === 'student')
                <li><a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'is-active' : '' }}">Dashboard</a></li>
            @else
                <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'is-active' : '' }}">Login</a></li>
            @endif

            <li><a href="{{ route('mission') }}" class="{{ request()->routeIs('mission') ? 'is-active' : '' }}">Mission</a></li>
            <li><a href="{{ route('vision') }}" class="{{ request()->routeIs('vision') ? 'is-active' : '' }}">Vision</a></li>
            <li><a href="{{ route('EOMSPolicy') }}" class="{{ request()->routeIs('EOMSPolicy') ? 'is-active' : '' }}">EOMS</a></li>

            @if (session()->has('user_id'))
                <li><a href="{{ route('password.update.page') }}" class="{{ request()->routeIs('password.update.page') ? 'is-active' : '' }}">Password</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="background:none;border:none;padding:0;color:inherit;font:inherit;cursor:pointer;">Logout</button>
                    </form>
                </li>
            @endif
        </ul>
    </div>
</nav>
