<?php

namespace App\Http\Controllers\StudentMgmt;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Degree;
use App\Models\Person;
use App\Models\Student;
use App\Models\UserAccount;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $students = Student::with(['person', 'degree', 'userAccount'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('person', function ($query) use ($search): void {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('contact_number', 'like', "%{$search}%");
                })
                    ->orWhereHas('userAccount', function ($query) use ($search): void {
                        $query->where('email', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    })
                    ->orWhereHas('degree', function ($query) use ($search): void {
                        $query->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('student_mgmt.students', compact('students', 'search'));
    }

    public function create(): View
    {
        $degrees = Degree::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();
        $availableAccounts = $this->availableStudentAccounts();

        return view('student_mgmt.create', compact('degrees', 'courses', 'availableAccounts'));
    }

    public function displayHome(): View
    {
        $studentCount = Student::count();
        $degreeCount = Degree::count();
        $recentStudents = Student::with(['person', 'degree', 'userAccount'])->latest()->take(5)->get();

        return view('student_mgmt.home', compact('studentCount', 'degreeCount', 'recentStudents'));
    }

    public function displayStudents(): RedirectResponse
    {
        return redirect()->route('students.index');
    }

    public function displayAbout(): View
    {
        return view('student_mgmt.about');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $linkAccountId = (int) $request->input('user_account_id', 0);
        $usingLinkedAccount = $linkAccountId > 0;

        $rules = [
            'fname' => 'bail|required|string|min:2',
            'mname' => 'nullable|string',
            'lname' => 'bail|required|string|min:2',
            'contactno' => ['required', 'string', 'max:50', 'regex:/^[0-9+\-\s()]+$/'],
            'is_active' => ['nullable', 'boolean'],
            'description' => 'nullable|string|max:500',
            'degree_id' => 'nullable|exists:degrees,id',
            'course_ids' => 'nullable|array',
            'course_ids.*' => 'integer|exists:courses,id',
        ];

        $messages = [
            'fname.required' => 'First name is required.',
            'fname.min' => 'First name must be at least 2 characters.',
            'lname.required' => 'Last name is required.',
            'lname.min' => 'Last name must be at least 2 characters.',
            'contactno.required' => 'Contact number is required.',
            'contactno.regex' => 'Contact number may only contain numbers, spaces, +, -, and parentheses.',
        ];

        if ($usingLinkedAccount) {
            $rules['user_account_id'] = ['required', 'integer', 'exists:user_accounts,id'];
            $messages['user_account_id.required'] = 'Please select a user account to link.';
        } else {
            $rules['username'] = ['bail', 'required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', 'unique:user_accounts,username'];
            $rules['email'] = ['bail', 'required', 'email', 'max:255', 'unique:user_accounts,email'];
            $rules['password'] = ['required', 'string', 'min:8'];

            $messages['username.required'] = 'Username is required.';
            $messages['username.unique'] = 'Username is already in use.';
            $messages['email.required'] = 'Email is required.';
            $messages['email.unique'] = 'Email is already in use.';
            $messages['password.required'] = 'Password is required.';
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $linkedAccount = null;
        if ($usingLinkedAccount) {
            $linkedAccount = UserAccount::query()
                ->where('id', $linkAccountId)
                ->where('role', 'student')
                ->whereDoesntHave('student')
                ->first();

            if (! $linkedAccount) {
                $errors = ['user_account_id' => ['Selected account is not available for linking.']];

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Validation failed.',
                        'errors' => $errors,
                    ], 422);
                }

                return back()->withErrors($errors)->withInput();
            }
        }

        $validated = $validator->validated();
        $courseIds = $validated['course_ids'] ?? [];
        $linkAccountId = (int) ($validated['user_account_id'] ?? 0);

        unset($validated['course_ids'], $validated['user_account_id']);

        $message = "Student added successfully.";
        Log::info($message);

        $student = DB::transaction(function () use ($validated, $courseIds, $linkAccountId, $linkedAccount): Student {
            $personData = $this->personData($validated);
            $person = $linkedAccount?->person ?? Person::create($personData);
            $person->update($personData);

            if ($linkAccountId > 0 && $linkedAccount) {
                $linkedAccount->update(['person_id' => $person->id]);
            } else {
                UserAccount::create([
                    'person_id' => $person->id,
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'student',
                    'is_active' => (bool) ($validated['is_active'] ?? false),
                    'is_password_changed' => false,
                ]);
            }

            $student = Student::create([
                'person_id' => $person->id,
                'degree_id' => $validated['degree_id'] ?? null,
            ]);

            $student->courses()->sync($courseIds);

            return $student;
        });

        $student->load(['person', 'degree', 'userAccount']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'student' => [
                    'id' => $student->id,
                    'full_name' => $student->full_name,
                    'email' => $student->userAccount?->email,
                    'contactno' => $student->contactno,
                    'degree' => $student->degree?->name,
                ],
            ]);
        }

        return redirect()->route('students.index')->with('success', $message);
    }

    public function show(string $id): View
    {
        $student = Student::with(['person', 'degree', 'courses', 'userAccount'])->findOrFail($id);

        return view('student_mgmt.show', compact('student'));
    }

    public function edit(string $id): View
    {
        $student = Student::with(['person', 'courses', 'userAccount'])->findOrFail($id);
        $degrees = Degree::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();
        $availableAccounts = $this->availableStudentAccounts();

        return view('student_mgmt.edit', compact('student', 'degrees', 'courses', 'availableAccounts'));
    }

    public function update(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $student = Student::with(['person', 'userAccount'])->findOrFail($id);
        $account = $student->userAccount;

        $linkAccountId = (int) $request->input('user_account_id', 0);
        $usingLinkedAccount = ! $account && $linkAccountId > 0;

        $usernameRule = Rule::unique('user_accounts', 'username');
        $emailRule = Rule::unique('user_accounts', 'email');

        if ($account) {
            $usernameRule = $usernameRule->ignore($account->id);
            $emailRule = $emailRule->ignore($account->id);
        }

        $passwordRule = $account ? ['nullable', 'string', 'min:8'] : ['required', 'string', 'min:8'];

        $rules = [
            'fname' => 'bail|required|string|min:2',
            'mname' => 'nullable|string',
            'lname' => 'bail|required|string|min:2',
            'contactno' => ['required', 'string', 'max:50', 'regex:/^[0-9+\-\s()]+$/'],
            'is_active' => ['nullable', 'boolean'],
            'description' => 'nullable|string|max:500',
            'degree_id' => 'nullable|exists:degrees,id',
            'course_ids' => 'nullable|array',
            'course_ids.*' => 'integer|exists:courses,id',
        ];

        $messages = [
            'fname.required' => 'First name is required.',
            'fname.min' => 'First name must be at least 2 characters.',
            'lname.required' => 'Last name is required.',
            'lname.min' => 'Last name must be at least 2 characters.',
            'contactno.required' => 'Contact number is required.',
            'contactno.regex' => 'Contact number may only contain numbers, spaces, +, -, and parentheses.',
        ];

        if ($usingLinkedAccount) {
            $rules['user_account_id'] = ['required', 'integer', 'exists:user_accounts,id'];
            $messages['user_account_id.required'] = 'Please select a user account to link.';
        } else {
            $rules['username'] = ['bail', 'required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', $usernameRule];
            $rules['email'] = ['bail', 'required', 'email', 'max:255', $emailRule];
            $rules['password'] = $passwordRule;

            $messages['username.required'] = 'Username is required.';
            $messages['username.unique'] = 'Username is already in use.';
            $messages['email.required'] = 'Email is required.';
            $messages['email.unique'] = 'Email is already in use.';
            $messages['password.required'] = 'Password is required when account does not yet exist.';
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $linkedAccount = null;
        if ($usingLinkedAccount) {
            $linkedAccount = UserAccount::query()
                ->where('id', $linkAccountId)
                ->where('role', 'student')
                ->whereDoesntHave('student')
                ->first();

            if (! $linkedAccount) {
                $errors = ['user_account_id' => ['Selected account is not available for linking.']];

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Validation failed.',
                        'errors' => $errors,
                    ], 422);
                }

                return back()->withErrors($errors)->withInput();
            }
        }

        $validated = $validator->validated();
        $courseIds = $validated['course_ids'] ?? [];
        $linkAccountId = (int) ($validated['user_account_id'] ?? 0);

        unset($validated['course_ids'], $validated['user_account_id']);

        $message = "Student updated successfully.";
        Log::info($message);

        DB::transaction(function () use ($student, $account, $validated, $courseIds, $linkAccountId, $linkedAccount, $usingLinkedAccount): void {
            $person = $student->person;
            $person->update($this->personData($validated));

            if ($usingLinkedAccount && $linkedAccount) {
                $linkedAccount->update(['person_id' => $person->id]);
            } else {
                $accountData = [
                    'person_id' => $person->id,
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'role' => 'student',
                    'is_active' => (bool) ($validated['is_active'] ?? false),
                    'is_password_changed' => $account?->is_password_changed ?? false,
                ];

                if (! empty($validated['password'])) {
                    $accountData['password'] = Hash::make($validated['password']);
                    $accountData['is_password_changed'] = false;
                }

                if ($account) {
                    $account->update($accountData);
                } else {
                    UserAccount::create($accountData);
                }
            }

            $student->update(['degree_id' => $validated['degree_id'] ?? null]);

            $student->courses()->sync($courseIds);
        });

        $student->load(['person', 'degree', 'userAccount']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'student' => [
                    'id' => $student->id,
                    'full_name' => $student->full_name,
                    'email' => $student->userAccount?->email,
                    'contactno' => $student->contactno,
                    'degree' => $student->degree?->name,
                ],
            ]);
        }

        return redirect()->route('students.show', $student->id)->with('success', $message);
    }

    public function destroy(string $id): RedirectResponse
    {
        $student = Student::with(['person', 'userAccount'])->findOrFail($id);

        DB::transaction(function () use ($student): void {
            $account = $student->userAccount;
            $person = $student->person;

            $student->courses()->detach();
            $student->delete();

            if ($account) {
                $account->delete();
            }

            $person?->delete();
        });

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    private function availableStudentAccounts()
    {
        return UserAccount::query()
            ->where('role', 'student')
            ->whereDoesntHave('student')
            ->orderBy('username')
            ->get();
    }

    private function personData(array $validated): array
    {
        return [
            'first_name' => $validated['fname'],
            'middle_name' => $validated['mname'] ?? null,
            'last_name' => $validated['lname'],
            'contact_number' => $validated['contactno'],
            'description' => $validated['description'] ?? null,
        ];
    }
}
