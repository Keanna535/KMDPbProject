<?php

namespace App\Http\Controllers\StudentMgmt;

use App\Http\Controllers\Controller;
use App\Models\Degree;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DegreesController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $degrees = Degree::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('student_mgmt.degree.degrees', compact('degrees', 'search'));
    }

    public function create(): View
    {
        return view('student_mgmt.degree.add');
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255', 'unique:degrees,name'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        Degree::create($validated);

        return redirect()->route('degrees.index')->with('success', 'Degree created successfully.');
    }

    public function show(string $id): View
    {
        $degree = Degree::withCount('students')->findOrFail($id);

        return view('student_mgmt.degree.show', compact('degree'));
    }

    public function edit(string $id): View
    {
        $degree = Degree::findOrFail($id);

        return view('student_mgmt.degree.edit', compact('degree'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $degree = Degree::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255', Rule::unique('degrees', 'name')->ignore($degree->id)],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        $degree->update($validated);

        return redirect()->route('degrees.show', $degree->id)->with('success', 'Degree updated successfully.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $degree = Degree::findOrFail($id);
        $degree->delete();

        return redirect()->route('degrees.index')->with('success', 'Degree deleted successfully.');
    }
}
