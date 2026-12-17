<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('properties')->latest()->paginate(15);

        return view('admin.records.index', [
            'records' => $categories,
            'title' => 'Kategori Properti',
            'resource' => 'kategori',
            'createRoute' => route('admin.kategori.create'),
        ]);
    }

    public function create()
    {
        return view('admin.records.form', [
            'record' => new Category(),
            'title' => 'Tambah Kategori',
            'action' => route('admin.kategori.store'),
            'backRoute' => route('admin.kategori.index'),
            'fields' => [
                'name' => ['label' => 'Nama Kategori', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'required' => false],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:500',
        ]);

        Category::create($data);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Category $category)
    {
        return redirect()->route('admin.kategori.index');
    }

    public function edit(Category $category)
    {
        return view('admin.records.form', [
            'record' => $category,
            'title' => 'Edit Kategori',
            'action' => route('admin.kategori.update', $category),
            'backRoute' => route('admin.kategori.index'),
            'fields' => [
                'name' => ['label' => 'Nama Kategori', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'required' => false],
            ],
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
        ]);

        $category->update($data);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->properties()->exists()) {
            return back()->withErrors(['kategori' => 'Kategori tidak dapat dihapus karena masih digunakan oleh properti.']);
        }

        $category->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
