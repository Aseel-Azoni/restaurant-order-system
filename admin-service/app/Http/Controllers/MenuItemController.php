<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuItemRequest;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $items = MenuItem::with('category')
            ->when($request->search, function ($q, $s) {
                $q->where(function ($q) use ($s) {
                    $q->where('name_en', 'like', "%$s%")
                      ->orWhere('name_ar', 'like', "%$s%");
                });
            })
            ->when($request->category_id, fn ($q, $c) => $q->where('category_id', $c))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name_en')->get();

        return view('menu_items.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name_en')->get();

        return view('menu_items.create', compact('categories'));
    }

    public function store(MenuItemRequest $request)
    {
        MenuItem::create($request->validated());

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item created successfully.');
    }

    public function edit(MenuItem $menu_item)
    {
        $categories = Category::orderBy('name_en')->get();

        return view('menu_items.edit', compact('menu_item', 'categories'));
    }

    public function update(MenuItemRequest $request, MenuItem $menu_item)
    {
        $menu_item->update($request->validated());

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menu_item)
    {
        $menu_item->delete();

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}