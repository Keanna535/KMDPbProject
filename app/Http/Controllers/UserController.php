<?php

namespace App\Http\Controllers;

use App\Exports\UserAccountsExport;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\UserAccount;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UserController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        $accounts = $this->accountQuery($search)
            ->paginate(10)
            ->withQueryString();
        $students = $this->availableStudents();
        $teachers = $this->availableTeachers();

        if ($request->expectsJson()) {
            return response()->json([
                'rows_html' => view('users.partials.account-table-rows', compact('accounts'))->render(),
                'pagination_html' => $accounts->links()->toHtml(),
                'total' => $accounts->total(),
                'query' => $search,
            ]);
        }

        return view('users.users', compact('accounts', 'students', 'teachers', 'search'));
    }

    public function exportPdf(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $accounts = $this->accountQuery($search)->get();

        $pdf = Pdf::loadView('users.exports.accounts-pdf', [
            'accounts' => $accounts,
            'generatedAt' => now(),
            'search' => $search,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('user-accounts.pdf');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $search = trim((string) $request->query('q', ''));
        $accounts = $this->accountQuery($search)->get();

        return Excel::download(new UserAccountsExport($accounts), 'user-accounts.xlsx');
    }

    public function create(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->formPayload());
        }

        return redirect()->route('accounts.index');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return $this->validationFailure($request, $validator);
        }

        $validated = $validator->validated();
        $linkError = $this->validateLinkTarget($validated['role'], (int) ($validated['link_target_id'] ?? 0));

        if ($linkError) {
            return $this->linkFailure($request, $linkError);
        }

        $account = DB::transaction(function () use ($validated): UserAccount {
            $account = UserAccount::create([
                'person_id' => null,
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'is_active' => (bool) ($validated['is_active'] ?? false),
                'is_password_changed' => false,
            ]);

            $this->syncLink($account, (int) ($validated['link_target_id'] ?? 0));

            return $account->load(['person', 'student.person', 'student.degree', 'teacher.person']);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User account created successfully.',
                'account' => $this->accountPayload($account),
                'row_html' => view('users.partials.account-row', ['account' => $account])->render(),
            ], 201);
        }

        return redirect()->route('accounts.index')->with('success', 'User account created successfully.');
    }

    public function show(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $account = UserAccount::with(['person', 'student.person', 'student.degree', 'teacher.person'])->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json([
                'account' => $this->accountPayload($account),
                'html' => view('users.partials.account-detail', compact('account'))->render(),
            ]);
        }

        return redirect()->route('accounts.index');
    }

    public function edit(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $account = UserAccount::with(['person', 'student.person', 'teacher.person'])->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json($this->formPayload($account));
        }

        return redirect()->route('accounts.index');
    }

    public function update(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $account = UserAccount::with(['person', 'student.person', 'teacher.person'])->findOrFail($id);
        $validator = Validator::make($request->all(), $this->rules($account), $this->messages());

        if ($validator->fails()) {
            return $this->validationFailure($request, $validator);
        }

        $validated = $validator->validated();
        $linkError = $this->validateLinkTarget($validated['role'], (int) ($validated['link_target_id'] ?? 0), $account);

        if ($linkError) {
            return $this->linkFailure($request, $linkError);
        }

        DB::transaction(function () use ($account, $validated): void {
            $payload = [
                'username' => $validated['username'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'is_active' => (bool) ($validated['is_active'] ?? false),
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = Hash::make($validated['password']);
                $payload['is_password_changed'] = false;
            }

            $account->update($payload);
            $this->syncLink($account, (int) ($validated['link_target_id'] ?? 0));
        });

        $account->load(['person', 'student.person', 'student.degree', 'teacher.person']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User account updated successfully.',
                'account' => $this->accountPayload($account),
                'row_html' => view('users.partials.account-row', ['account' => $account])->render(),
                'detail_html' => view('users.partials.account-detail', ['account' => $account])->render(),
            ]);
        }

        return redirect()->route('accounts.show', $account->id)->with('success', 'User account updated successfully.');
    }

    public function destroy(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $account = UserAccount::with(['student', 'teacher'])->findOrFail($id);
        $profileImagePath = $account->profile_image_path;

        DB::transaction(function () use ($account): void {
            $account->delete();
        });

        $this->deleteProfileImage($profileImagePath);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'User account deleted successfully.']);
        }

        return redirect()->route('accounts.index')->with('success', 'User account deleted successfully.');
    }

    public function storeImage(Request $request, UserAccount $account): RedirectResponse|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'image.required' => 'Please choose an image to upload.',
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'The image must be a JPG, PNG, or WebP file.',
            'image.max' => 'The image must not be larger than 2 MB.',
        ]);

        if ($validator->fails()) {
            return $this->validationFailure($request, $validator);
        }

        try {
            $upload = $request->file('image');

            try {
                $relativePath = $this->storeProcessedProfileImage($account, $upload);
            } catch (\Throwable $throwable) {
                $relativePath = $this->storeOriginalProfileImage($upload);
            }

            $oldPath = $account->profile_image_path;
            $account->update(['profile_image_path' => $relativePath]);
            $this->deleteProfileImage($oldPath);

            $account->refresh()->load(['person', 'student.person', 'student.degree', 'teacher.person']);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Profile image uploaded successfully.',
                    'account' => $this->accountPayload($account),
                    'row_html' => view('users.partials.account-row', ['account' => $account])->render(),
                    'detail_html' => view('users.partials.account-detail', ['account' => $account])->render(),
                ]);
            }

            return redirect()->route('accounts.index')->with('success', 'Profile image uploaded successfully.');
        } catch (\Throwable $throwable) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unable to process the uploaded image. Please try another file.',
                ], 422);
            }

            return back()->withErrors(['image' => 'Unable to process the uploaded image. Please try another file.']);
        }
    }

    private function rules(?UserAccount $account = null): array
    {
        $usernameRule = Rule::unique('user_accounts', 'username');
        $emailRule = Rule::unique('user_accounts', 'email');

        if ($account) {
            $usernameRule = $usernameRule->ignore($account->id);
            $emailRule = $emailRule->ignore($account->id);
        }

        return [
            'username' => ['bail', 'required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', $usernameRule],
            'email' => ['bail', 'required', 'email', 'max:255', $emailRule],
            'password' => [$account ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'student', 'teacher'])],
            'is_active' => ['nullable', 'boolean'],
            'link_target_id' => ['nullable', 'integer'],
        ];
    }

    private function messages(): array
    {
        return [
            'username.required' => 'Username is required.',
            'username.unique' => 'Username is already in use.',
            'email.required' => 'Email is required.',
            'email.unique' => 'Email is already in use.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'role.in' => 'Role must be admin, student, or teacher.',
        ];
    }

    private function validateLinkTarget(string $role, int $linkTargetId, ?UserAccount $account = null): ?array
    {
        if ($linkTargetId <= 0) {
            return null;
        }

        if ($role === 'student') {
            $student = Student::query()->find($linkTargetId);

            if (! $student || UserAccount::query()
                ->where('person_id', $student->person_id)
                ->when($account, fn ($query) => $query->whereKeyNot($account->id))
                ->exists()) {
                return ['link_target_id' => ['Selected student is not available for linking.']];
            }

            return null;
        }

        if ($role === 'teacher') {
            $teacher = Teacher::query()->find($linkTargetId);

            if (! $teacher || UserAccount::query()
                ->where('person_id', $teacher->person_id)
                ->when($account, fn ($query) => $query->whereKeyNot($account->id))
                ->exists()) {
                return ['link_target_id' => ['Selected teacher is not available for linking.']];
            }

            return null;
        }

        return ['link_target_id' => ['Only student and teacher accounts can be linked.']];
    }

    private function syncLink(UserAccount $account, int $linkTargetId): void
    {
        if ($linkTargetId <= 0) {
            $account->update(['person_id' => null]);
            return;
        }

        if ($account->role === 'student') {
            $student = Student::query()->findOrFail($linkTargetId);
            $account->update(['person_id' => $student->person_id]);
        }

        if ($account->role === 'teacher') {
            $teacher = Teacher::query()->findOrFail($linkTargetId);
            $account->update(['person_id' => $teacher->person_id]);
        }
    }

    private function availableStudents(?UserAccount $account = null)
    {
        return Student::query()
            ->with('person')
            ->where(function ($query) use ($account): void {
                $query->whereDoesntHave('userAccount');

                if ($account?->person_id) {
                    $query->orWhere('person_id', $account->person_id);
                }
            })
            ->join('people', 'students.person_id', '=', 'people.id')
            ->orderBy('people.last_name')
            ->orderBy('people.first_name')
            ->select('students.*')
            ->get();
    }

    private function availableTeachers(?UserAccount $account = null)
    {
        return Teacher::query()
            ->with('person')
            ->where(function ($query) use ($account): void {
                $query->whereDoesntHave('userAccount');

                if ($account?->person_id) {
                    $query->orWhere('person_id', $account->person_id);
                }
            })
            ->join('people', 'teachers.person_id', '=', 'people.id')
            ->orderBy('people.last_name')
            ->orderBy('people.first_name')
            ->select('teachers.*')
            ->get();
    }

    private function validationFailure(Request $request, $validator): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        return back()->withErrors($validator)->withInput();
    }

    private function linkFailure(Request $request, array $errors): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $errors,
            ], 422);
        }

        return back()->withErrors($errors)->withInput();
    }

    private function formPayload(?UserAccount $account = null): array
    {
        $students = $this->availableStudents($account);
        $teachers = $this->availableTeachers($account);

        return [
            'account' => $account ? $this->accountPayload($account) : null,
            'fields_html' => view('users.partials.account-form-fields', compact('account', 'students', 'teachers'))->render(),
            'action_url' => $account ? route('accounts.update', $account->id) : route('accounts.store'),
        ];
    }

    private function accountPayload(UserAccount $account): array
    {
        return [
            'id' => $account->id,
            'username' => $account->username,
            'email' => $account->email,
            'role' => $account->role,
            'is_active' => $account->is_active,
            'student_id' => $account->student?->id,
            'teacher_id' => $account->teacher?->id,
            'linked_name' => $account->student?->full_name ?? $account->teacher?->full_name,
            'profile_image_url' => $account->profileImageUrl(),
        ];
    }

    private function accountQuery(string $search): Builder
    {
        return UserAccount::with(['person', 'student.person', 'student.degree', 'teacher.person'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%")
                        ->orWhereHas('person', function ($query) use ($search): void {
                            $query->where('first_name', 'like', "%{$search}%")
                                ->orWhere('middle_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest();
    }

    private function deleteProfileImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function storeProcessedProfileImage(UserAccount $account, UploadedFile $upload): string
    {
        [$extension, $format] = $this->profileImageOutputFormat();
        $relativePath = 'account-images/account-'.$account->id.'-'.Str::uuid().'.'.$extension;
        $image = Image::decode($upload)->cover(300, 300);

        Storage::disk('public')->put(
            $relativePath,
            (string) $image->encodeUsingFormat($format, quality: 82)
        );

        return $relativePath;
    }

    private function storeOriginalProfileImage(UploadedFile $upload): string
    {
        $path = $upload->store('account-images', 'public');

        if (! $path) {
            throw new \RuntimeException('Unable to store uploaded image.');
        }

        return $path;
    }

    private function profileImageOutputFormat(): array
    {
        if (function_exists('imagejpeg')) {
            return ['jpg', Format::JPEG];
        }

        if (function_exists('imagewebp')) {
            return ['webp', Format::WEBP];
        }

        return ['png', Format::PNG];
    }
}
