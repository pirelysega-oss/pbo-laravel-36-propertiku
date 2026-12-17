<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        $agents = User::withCount('properties')->latest()->paginate(15);

        return view('admin.agents.index', compact('agents'));
    }

    public function create()
    {
        return view('admin.simple-form', [
            'title' => 'Tambah Agen / Pengguna',
            'action' => route('admin.agen.store'),
            'backRoute' => route('admin.agen.index'),
            'record' => new User(),
            'fields' => ['name', 'email', 'phone'],
            'showRole' => true,
            'showPassword' => true,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:admin,user',
            'password' => 'nullable|string|min:6',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'password' => $data['password'] ?: 'password',
        ]);

        return redirect()->route('admin.agen.index')->with('success', 'Data agen/pengguna berhasil ditambahkan.');
    }

    public function show(User $agent)
    {
        return redirect()->route('admin.agen.index');
    }

    public function edit(User $agent)
    {
        return view('admin.simple-form', [
            'title' => 'Edit Agen / Pengguna',
            'action' => route('admin.agen.update', $agent),
            'backRoute' => route('admin.agen.index'),
            'method' => 'PUT',
            'record' => $agent,
            'fields' => ['name', 'email', 'phone'],
            'showRole' => true,
            'showPassword' => true,
        ]);
    }

    public function update(Request $request, User $agent)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,' . $agent->id,
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:admin,user',
            'password' => 'nullable|string|min:6',
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
        ];

        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $agent->update($payload);

        return redirect()->route('admin.agen.index')->with('success', 'Data agen/pengguna berhasil diperbarui.');
    }

    public function destroy(User $agent)
    {
        abort_if($agent->id === auth()->id(), 403, 'Anda tidak dapat menghapus akun sendiri.');

        $agent->delete();

        return redirect()->route('admin.agen.index')->with('success', 'Data agen/pengguna berhasil dihapus.');
    }
}
