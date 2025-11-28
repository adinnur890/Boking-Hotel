<?php
namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $query = Guest::query();
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%")
                ->orWhere('phone', 'like', "%{$request->search}%");
        }
        $guests = $query->orderBy('name')->paginate(10);
        return view('admin.guests.index', compact('guests'));
    }

    public function create()
    {
        return view('admin.guests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email',
            'phone' => 'required|string|max:20',
            'identity_number' => 'required|string|max:50',
            'loyalty_points' => 'integer|min:0',
        ]);
        Guest::create($validated);
        return redirect()->route('admin.guests.index')->with('success', 'Guest added successfully!');
    }

    public function show($id)
    {
        $guest = Guest::findOrFail($id);
        return view('admin.guests.show', compact('guest'));
    }

    public function edit($id)
    {
        $guest = Guest::findOrFail($id);
        return view('admin.guests.edit', compact('guest'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email,'.$id,
            'phone' => 'required|string|max:20',
            'identity_number' => 'required|string|max:50',
            'loyalty_points' => 'integer|min:0',
        ]);
        $guest = Guest::findOrFail($id);
        $guest->update($validated);
        return redirect()->route('admin.guests.index')->with('success', 'Guest updated successfully!');
    }

    public function destroy($id)
    {
        $guest = Guest::findOrFail($id);
        $guest->delete();
        return redirect()->route('admin.guests.index')->with('success', 'Guest deleted successfully!');
    }
}
