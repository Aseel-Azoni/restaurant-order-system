<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MenuController extends Controller
{
    // GET /api/menu   (waiter, admin)
    // The menu belongs to the Admin Service. This endpoint reads it with the same token,
    // so the waiter page can show the available items when a new order is created.
    public function index(Request $request)
    {
        try {
            $res = Http::withToken($request->bearerToken())->acceptJson()->timeout(5)
                ->get(rtrim(config('services.admin.url'), '/') . '/api/menu-items', ['available' => 1]);
        } catch (ConnectionException $e) {
            return response()->json(['message' => 'Admin service is unavailable'], 503);
        }

        if ($res->failed()) {
            return response()->json(['message' => 'Cannot read the menu from the Admin service'], 502);
        }

        return response()->json(['data' => $res->json('data') ?? []]);
    }
}
