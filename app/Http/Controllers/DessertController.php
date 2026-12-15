<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DessertController extends Controller
{
    public function index()
    {
        $desserts = Dessert::latest()->get();

        return view('admin.desserts.index', compact('desserts'));
    }

    public function create()
    {
        return view('admin.desserts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_dessert' => 'required|string|max:255',
            'komposisi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string|max:100',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('desserts', 'public');

        Dessert::create($validated);

        return redirect()->route('desserts.index')
            ->with('success', 'Dessert berhasil ditambahkan.');
    }

    public function show(Dessert $dessert)
    {
        return view('dessert-detail', compact('dessert'));
    }

    public function edit(Dessert $dessert)
    {
        return view('admin.desserts.edit', compact('dessert'));
    }

    public function update(Request $request, Dessert $dessert)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_dessert' => 'required|string|max:255',
            'komposisi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string|max:100',
        ]);

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($dessert->gambar);

            $validated['gambar'] = $request->file('gambar')
                ->store('desserts', 'public');
        }

        $dessert->update($validated);

        return redirect()->route('desserts.index')
            ->with('success', 'Dessert berhasil diperbarui.');
    }

    public function destroy(Dessert $dessert)
    {
        Storage::disk('public')->delete($dessert->gambar);

        $dessert->delete();

        return redirect()->route('desserts.index')
            ->with('success', 'Dessert berhasil dihapus.');
    }
}
