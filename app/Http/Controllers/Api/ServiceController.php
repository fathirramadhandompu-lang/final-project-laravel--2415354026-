<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
   public function index(Request $request): JsonResponse
{
    $status = $request->query('status');

    $query = Service::query();

    if ($status !== null) {

        if (!in_array($status, ['active', 'inactive'], true)) {

            return response()->json([
                'success' => false,
                'message' => 'Validation failed'
            ], 422);

        }

        $query->where('status', $status === 'active');
    }

    $services = $query->latest()->get();

    return response()->json([
        'success' => true,
        'data' => $services
    ]);
}
}
