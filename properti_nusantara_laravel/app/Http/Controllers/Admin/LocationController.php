<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::withCount('properties')->latest()->paginate(15);

        return view('admin.records.index', [
            'records' => $locations,
            'title' => 'Lokasi Properti',
            'resource' => 'lokasi',
            'createRoute' => route('admin.lokasi.create'),
        ]);
    }

    public function create()
    {
        return view('admin.records.form', [
            'record' => new Location(),
            'title' => 'Tambah Lokasi',
            'action' => route('admin.lokasi.store'),
            'backRoute' => route('admin.lokasi.index'),
            'fields' => [
                'city' => ['label' => 'Kota / Kabupaten', 'type' => 'text', 'required' => true],
                'province' => ['label' => 'Provinsi', 'type' => 'text', 'required' => true],
                'address' => ['label' => 'Alamat / Area', 'type' => 'textarea', 'required' => false],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'address' => 'nullable|string|max:500',
        ]);

        Location::create($data);

        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function show(Location $location)
    {
        return redirect()->route('admin.lokasi.index');
    }

    public function edit(Location $location)
    {
        return view('admin.records.form', [
            'record' => $location,
            'title' => 'Edit Lokasi',
            'action' => route('admin.lokasi.update', $location),
            'backRoute' => route('admin.lokasi.index'),
            'fields' => [
                'city' => ['label' => 'Kota / Kabupaten', 'type' => 'text', 'required' => true],
                'province' => ['label' => 'Provinsi', 'type' => 'text', 'required' => true],
                'address' => ['label' => 'Alamat / Area', 'type' => 'textarea', 'required' => false],
            ],
        ]);
    }

    public function update(Request $request, Location $location)
    {
        $data = $request->validate([
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'address' => 'nullable|string|max:500',
        ]);

        $location->update($data);

        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location)
    {
        if ($location->properties()->exists()) {
            return back()->withErrors(['lokasi' => 'Lokasi tidak dapat dihapus karena masih digunakan oleh properti.']);
        }

        $location->delete();

        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi berhasil dihapus.');
    }
}
