<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    // dashboard admin
    public function index()
    {
        return view('admin-panel.dashboard-admin');
    }

    // show pengaturan page
    public function pengaturan()
    {
        $admin = auth()->user(); // get logged-in admin
        return view('admin-panel.pengaturan-admin', compact('admin'));
    }

    // update admin profile
    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $admin->name  = $request->name;
        $admin->email = $request->email;
        $admin->save();

        return redirect()->route('pengaturan.admin')
            ->with('success', 'Profile updated successfully!');
    }

    // show create admin form
    public function create()
    {
        return view('admin-panel.create-admin');
    }

    // store new admin
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('admin.index')->with('success', 'Admin created!');
    }

    // show edit admin form
    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('admin-panel.edit-admin', compact('admin'));
    }

    // delete admin
    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.index')->with('success', 'Admin deleted!');
    }
}
