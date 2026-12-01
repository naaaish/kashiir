<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('nama')->get();

        return view('owner.menu', compact('menus'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:100', 'unique:menus,nama'],
            'kategori' => ['required', Rule::in(['nasi', 'lauk', 'minuman'])],
            'harga'    => ['required', 'integer', 'min:0'],
            'gambar'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tersedia' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        }

        Menu::create($data);

        return redirect()->route('owner.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:100', Rule::unique('menus', 'nama')->ignore($menu->id)],
            'kategori' => ['required', Rule::in(['nasi', 'lauk', 'minuman'])],
            'harga'    => ['required', 'integer', 'min:0'],
            'gambar'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tersedia' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        } else {
            unset($data['gambar']);
        }

        $menu->update($data);

        return redirect()->route('owner.menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

}