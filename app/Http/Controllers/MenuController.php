<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::all()->groupBy('category');
        return view('user.menu', compact('menus'));

    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Menu::distinct()->pluck('category')->sort();
        return view('admin.menu.edit', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'status' => 'required|in:available,unavailable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = date('YmdHis') . "_" . $request->file('image')->getClientOriginalName();
            Storage::disk('public')->putFileAs('menu', $request->file('image'), $imagePath);
            $validated['image'] = $imagePath;
        }

        Menu::create($validated);

        return redirect()->route('menu.index')
            ->with('success', 'Menu item created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource (Admin).
     */
    public function edit(Menu $menu)
    {
        $categories = Menu::distinct()->pluck('category')->sort();
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    /**
     * Update the specified resource in storage (Admin).
     */
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'status' => 'required|in:available,unavailable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Delete old image if new one uploaded
        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete('menu/' . $menu->image);
            }
            $imagePath = date('YmdHis') . "_" . $request->file('image')->getClientOriginalName();
            Storage::disk('public')->putFileAs('menu', $request->file('image'), $imagePath);
            $validated['image'] = $imagePath;
        }

        $menu->update($validated);

        return redirect()->route('admin')
            ->with('success', 'Menu item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        // Delete associated image if exists
        if ($menu->image) {
            Storage::disk('public')->delete('menu/' . $menu->image);
        }

        $menu->delete();

        return redirect()->route('admin')
            ->with('success', 'Menu item deleted successfully!');
    }
}
