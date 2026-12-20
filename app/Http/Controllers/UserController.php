<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('Dashboard.users.usersditals', compact('users'));
    }

    public function create()
    {
        return view('Dashboard.users.createuser');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,user,owner',
            'phone' => 'required|numeric|digits_between:10,15',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show(string $id)
    {
        $users = User::findOrFail($id);
        return view('Dashboard.users.show', compact('users'));
    }

    public function edit(string $id)
    {
        $data['route'] = 'users';
        $user = User::findOrFail($id);
        return view('Dashboard.users.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,user,owner',
            'phone' => 'required|numeric|digits_between:10,15',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->phone = $request->phone;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // الأدمن ما يمسحش نفسه ولا آخر أدمن ويقفل اللوحة على الكل
        if ($user->id === auth()->id()) {
            return back()->with('error', 'مش هينفع تمسح حسابك وإنت داخل بيه.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'ده آخر أدمن في المشروع، اعمل أدمن تاني الأول.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User has been successfully deleted');
    }
}