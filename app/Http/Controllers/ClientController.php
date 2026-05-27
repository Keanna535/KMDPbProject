<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function displayGreetings(): View
    {
        $client = [
            'name' => 'Keanna Michaela Perida',
            'sex' => 'Female',
            'address' => 'Pangasinan, Philippines',
            'grade' => 95,
        ];

        $students = [
            ['name' => 'Keanna Michaela Perida', 'sex' => 'Female', 'address' => 'Pangasinan', 'grade' => 95.0, 'age' => 20],
            ['name' => 'Alexia Cayabyab', 'sex' => 'Female', 'address' => 'Calasiao', 'grade' => 88.0, 'age' => 19],
            ['name' => 'Adrian Cabic', 'sex' => 'Male', 'address' => 'San Carlos', 'grade' => 74.0, 'age' => 21],
        ];

        $grade = 95;

        return view('client.greetings', compact('client', 'students', 'grade'));
    }

    public function index(): View
    {
        $clients = Client::latest()->take(10)->get();

        return view('client.dashboard', compact('clients'));
    }

    public function create(): View
    {
        return view('client.profile');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'min:2'],
            'sex' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'grade' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        Client::create($data);

        return redirect()->route('clients.index')->with('success', 'Client record saved successfully.');
    }

    public function show(string $id): View
    {
        $client = Client::findOrFail($id);

        return view('client.profile', compact('client'));
    }

    public function edit(string $id): View
    {
        $client = Client::findOrFail($id);

        return view('client.profile', compact('client'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $client = Client::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'min:2'],
            'sex' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'grade' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $client->update($data);

        return redirect()->route('clients.index')->with('success', 'Client record updated successfully.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client record removed successfully.');
    }
}
