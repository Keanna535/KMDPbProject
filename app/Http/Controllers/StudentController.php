<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\UserAccount;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Display the student dashboard.
     */
    public function dashboard(Request $request): View|RedirectResponse
    {
        $account = $request->attributes->get('sessionUser');

        if (! $account instanceof UserAccount) {
            return redirect()->route('login');
        }

        if (! $account->is_password_changed) {
            return redirect()->route('password.update.page')->with('user_id', $account->id);
        }

        $student = Student::with(['person', 'courses', 'degree', 'userAccount'])
            ->where('person_id', $account->person_id)
            ->first();

        return view('student.dashboard', [
            'student' => $student,
            'account' => $account,
        ]);
    }

    public function index(): string
    {
        return 'Displaying all students';
    }

    public function create(): string
    {
        return 'Showing form to create student';
    }

    public function store(Request $request): string
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email|unique:user_accounts,email',
            'age' => 'required|integer|min:0',
        ]);

        return 'Saving a new student';
    }

    public function show(string $id): string
    {
        return 'Displaying student with ID: '.$id;
    }

    public function edit(string $id): string
    {
        return 'Editing student with ID: '.$id;
    }

    public function update(Request $request, string $id): string
    {
        return 'Updating student with ID: '.$id;

        $validated = $request->validate([
            'name' => 'sometimes|required|string|min:2',
            'email' => 'sometimes|required|email|unique:user_accounts,email,'.$id,
            'age' => 'sometimes|required|integer|min:0',
        ]);
    }

    public function destroy(string $id): string
    {
        return 'Deleting student with ID: '.$id;
    }
}
