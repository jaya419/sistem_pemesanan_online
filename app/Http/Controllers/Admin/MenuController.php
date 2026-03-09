<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::latest();
        if ($request->has('kategori') && $request->kategori != 'semua') {
            $query->where('category', $request->kategori);
        }
        
        if ($request->has('ketersediaan') && $request->ketersediaan != 'semua') {
            $query->where('is_available', $request->ketersediaan == 'tersedia');
        }

        $menus = $query->paginate(12);
        $totalMenus = Menu::count();
        $menuTersedia = Menu::where('is_available', true)->count();
        $menuHabis = Menu::where('is_available', false)->count();
        $menuMakanan = Menu::where('category', 'makanan')->count();
        $menuMinuman = Menu::where('category', 'minuman')->count();

        return view('admin.menus.index', compact('menus', 'totalMenus', 'menuTersedia', 'menuHabis', 'menuMakanan', 'menuMinuman'));
    }

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:makanan,minuman',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10048',
            'is_available' => 'sometimes|boolean'
        ]);

        $validated['is_available'] = $request->has('is_available');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:makanan,minuman',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10048',
            'is_available' => 'sometimes|boolean'
        ]);

        $validated['is_available'] = $request->has('is_available');

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        
        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus!');
    }
}