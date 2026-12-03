<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TableController extends Controller
{
    // GET /api/tables   (admin, waiter)   ?status=free|occupied
    public function index(Request $request)
    {
        $query = RestaurantTable::orderBy('number');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json(['data' => $query->get()]);
    }

    // GET /api/tables/{id}
    public function show(RestaurantTable $table)
    {
        return response()->json(['data' => $table]);
    }

    // POST /api/tables   (admin)
    public function store(Request $request)
    {
        $data = $request->validate([
            'number' => 'required|integer|min:1|unique:restaurant_tables,number',
            'seats'  => 'required|integer|min:1|max:50',
        ]);

        $table = RestaurantTable::create($data + ['status' => 'free']);

        return response()->json(['data' => $table], 201);
    }

    // PUT/PATCH /api/tables/{id}   (admin: everything, waiter: only the status)
    public function update(Request $request, RestaurantTable $table)
    {
        $user = $request->attributes->get('auth_user');

        if ($user['role'] === 'waiter') {
            $data = $request->validate(['status' => 'required|in:free,occupied']);
        } else {
            $data = $request->validate([
                'number' => ['sometimes', 'integer', 'min:1', Rule::unique('restaurant_tables', 'number')->ignore($table->id)],
                'seats'  => 'sometimes|integer|min:1|max:50',
                'status' => 'sometimes|in:free,occupied',
            ]);
        }

        $table->update($data);

        return response()->json(['data' => $table]);
    }

    // DELETE /api/tables/{id}   (admin)
    public function destroy(RestaurantTable $table)
    {
        if ($table->orders()->exists()) {
            return response()->json(['message' => 'This table has orders and cannot be deleted'], 409);
        }

        $table->delete();

        return response()->json(['message' => 'Table deleted successfully']);
    }
}
