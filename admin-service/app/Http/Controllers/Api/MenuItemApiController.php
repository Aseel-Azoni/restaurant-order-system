<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemApiController extends Controller
{
    public function index(Request $request)
    {
        $items = MenuItem::with('category')
            ->when($request->boolean('available'), fn ($q) => $q->where('is_available', true))
            ->when($request->category_id, fn ($q, $c) => $q->where('category_id', $c))
            ->orderBy('id')
            ->get()
            ->map(fn ($item) => [
                'id'           => $item->id,
                'name_en'      => $item->name_en,
                'name_ar'      => $item->name_ar,
                'price'        => (float) $item->price,
                'is_available' => $item->is_available,
                'category'     => [
                    'id'      => $item->category->id,
                    'name_en' => $item->category->name_en,
                    'name_ar' => $item->category->name_ar,
                ],
            ]);

        return response()->json(['data' => $items]);
    }

    public function show(MenuItem $menuItem)
    {
        return response()->json([
            'data' => $menuItem->load('category'),
        ]);
    }
}