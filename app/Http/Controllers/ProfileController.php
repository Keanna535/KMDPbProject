<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $profiles = Profile::with('user')->latest()->paginate(10);

        return view('profiles.profiles', compact('profiles'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();

        return view('profiles.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['bail', 'required', 'exists:users,id', 'unique:profiles,user_id'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ], [
            'user_id.required' => 'User is required.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        Profile::create($validated);

        return redirect()->route('profiles.index')->with('success', 'Profile created successfully.');
    }

    public function show(string $id): View
    {
        $profile = Profile::with('user')->findOrFail($id);

        return view('profiles.show', compact('profile'));
    }

    public function edit(string $id): View
    {
        $profile = Profile::findOrFail($id);
        $users = User::orderBy('name')->get();

        return view('profiles.edit', compact('profile', 'users'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $profile = Profile::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'user_id' => ['bail', 'required', 'exists:users,id', Rule::unique('profiles', 'user_id')->ignore($profile->id)],
            'bio' => ['nullable', 'string', 'max:1000'],
        ], [
            'user_id.required' => 'User is required.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        $profile->update($validated);

        return redirect()->route('profiles.show', $profile->id)->with('success', 'Profile updated successfully.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $profile = Profile::findOrFail($id);
        $profile->delete();

        return redirect()->route('profiles.index')->with('success', 'Profile deleted successfully.');
    }
}
