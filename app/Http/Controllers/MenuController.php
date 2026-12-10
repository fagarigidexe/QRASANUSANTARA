<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Show beranda with menus
     */
    public function beranda()
    {
        $featured = Menu::active()->featured()->take(3)->get();
        $menus = Menu::active()->get();
        return view('beranda', compact('featured', 'menus'));
    }

    /**
     * Display a listing of menus
     */
    public function index()
    {
        $menus = Menu::latest()->paginate(15);
        $stats = [
            'total' => Menu::count(),
            'active' => Menu::active()->count(),
            'featured' => Menu::featured()->count(),
        ];
        return view('admin.menu.index', compact('menus', 'stats'));
    }

    /**
     * Show the form for creating a new menu
     */
    public function create()
    {
        return view('admin.menu.create');
    }

    /**
     * Store a newly created menu in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:menus',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|in:makanan,minuman,dessert',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        Menu::create($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified menu
     */
    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    /**
     * Update the specified menu in database
     */
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:menus,name,' . $menu->id,
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|in:makanan,minuman,dessert',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($menu->image && Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        $menu->update($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil diperbarui!');
    }

    /**
     * Remove the specified menu from database
     */
    public function destroy(Menu $menu)
    {
        if ($menu->image && Storage::disk('public')->exists($menu->image)) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil dihapus!');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Menu $menu)
    {
        $menu->update(['is_featured' => !$menu->is_featured]);

        return back()->with('success', 'Status featured berhasil diubah!');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(Menu $menu)
    {
        $menu->update(['is_active' => !$menu->is_active]);

        return back()->with('success', 'Status aktif berhasil diubah!');
    }
}
