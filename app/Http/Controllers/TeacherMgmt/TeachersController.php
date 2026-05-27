<?php

namespace App\Http\Controllers\TeacherMgmt;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\Teacher;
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

class TeachersController extends Controller
{
    public function dashboard(Request $request): View|RedirectResponse
    {
        $account = $request->attributes->get('sessionUser');

        if (! $account instanceof UserAccount) {
            return redirect()->route('login');
        }

        $teacher = Teacher::with(['person', 'userAccount'])
            ->where('person_id', $account->person_id)
            ->first();

        return view('teacher.dashboard', compact('teacher', 'account'));
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $teachers = Teacher::with(['person', 'userAccount'])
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
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('teacher_mgmt.teachers', compact('teachers', 'search'));
    }

    public function create(): View
    {
        $availableAccounts = $this->availableTeacherAccounts();

        return view('teacher_mgmt.create', compact('availableAccounts'));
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
                ->where('role', 'teacher')
                ->whereDoesntHave('teacher')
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
        $linkAccountId = (int) ($validated['user_account_id'] ?? 0);
        unset($validated['user_account_id']);

        $message = 'Teacher added successfully.';
        Log::info($message);

        $teacher = DB::transaction(function () use ($validated, $linkAccountId, $linkedAccount): Teacher {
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
                    'role' => 'teacher',
                    'is_active' => (bool) ($validated['is_active'] ?? false),
                    'is_password_changed' => false,
                ]);
            }

            return Teacher::create(['person_id' => $person->id]);
        });

        $teacher->load(['person', 'userAccount']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'teacher' => [
                    'id' => $teacher->id,
                    'full_name' => $teacher->full_name,
                    'email' => $teacher->userAccount?->email,
                    'contactno' => $teacher->contactno,
                ],
            ]);
        }

        return redirect()->route('teachers.index')->with('success', $message);
    }

    public function show(string $id): View
    {
        $teacher = Teacher::with(['person', 'userAccount'])->findOrFail($id);

        return view('teacher_mgmt.show', compact('teacher'));
    }

    public function edit(string $id): View
    {
        $teacher = Teacher::with(['person', 'userAccount'])->findOrFail($id);
        $availableAccounts = $this->availableTeacherAccounts();

        return view('teacher_mgmt.edit', compact('teacher', 'availableAccounts'));
    }

    public function update(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $teacher = Teacher::with(['person', 'userAccount'])->findOrFail($id);
        $account = $teacher->userAccount;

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
                ->where('role', 'teacher')
                ->whereDoesntHave('teacher')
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
        $linkAccountId = (int) ($validated['user_account_id'] ?? 0);
        unset($validated['user_account_id']);

        $message = 'Teacher updated successfully.';
        Log::info($message);

        DB::transaction(function () use ($teacher, $account, $validated, $linkAccountId, $linkedAccount, $usingLinkedAccount): void {
            $person = $teacher->person;
            $person->update($this->personData($validated));

            if ($usingLinkedAccount && $linkedAccount) {
                $linkedAccount->update(['person_id' => $person->id]);
            } else {
                $accountData = [
                    'person_id' => $person->id,
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'role' => 'teacher',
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
        });

        $teacher->load(['person', 'userAccount']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'teacher' => [
                    'id' => $teacher->id,
                    'full_name' => $teacher->full_name,
                    'email' => $teacher->userAccount?->email,
                    'contactno' => $teacher->contactno,
                ],
            ]);
        }

        return redirect()->route('teachers.show', $teacher->id)->with('success', $message);
    }

    public function destroy(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $teacher = Teacher::with(['person', 'userAccount'])->findOrFail($id);

        DB::transaction(function () use ($teacher): void {
            $account = $teacher->userAccount;
            $person = $teacher->person;

            $teacher->delete();

            if ($account) {
                $account->delete();
            }

            $person?->delete();
        });

        $message = 'Teacher deleted successfully.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('teachers.index')->with('success', $message);
    }

    private function availableTeacherAccounts()
    {
        return UserAccount::query()
            ->where('role', 'teacher')
            ->whereDoesntHave('teacher')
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
