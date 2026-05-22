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

public function store(Request $request): JsonResponse
{
    $data = $request->validate([
        'name' => ['required', 'string'],
        'price' => ['required', 'integer'],
        'description' => ['nullable', 'string'],
        'status' => ['nullable', 'boolean']
    ]);
    $service = Service::create($data);
    return response()->json([
        'success' => true,
        'data' => $service
    ], 201);
 }

    public function show(int $service): JsonResponse
{
    $service = Service::find($service);

    if (!$service) {
        return response()->json([
            'success' => false,
            'message' => 'Service not found'
        ], 404);

    }
    return response()->json([
        'success' => true,
        'data' => $service
    ]);
 }

 public function update(Request $request, int $service): JsonResponse
{
    $service = Service::find($service);

    if (!$service) {
        return response()->json([
            'success' => false,
            'message' => 'Service not found'
        ], 404);
    }
    $service->update($request->all());

    return response()->json([
        'success' => true,
        'data' => $service
    ]);
 }

 public function destroy(int $service): JsonResponse
{
    $service = Service::find($service);

    if (!$service) {
        return response()->json([
            'success' => false,
            'message' => 'Service not found'
        ], 404);
    }
    $service->delete();
    return response()->json([
        'success' => true,
        'message' => 'Service deleted'
    ]);
 }

 public function activate(int $service): JsonResponse
{
    $service = Service::find($service);
    $service->update([
        'status' => true
    ]);
    return response()->json([
        'success' => true,
        'data' => $service
    ]);
 }
 public function deactivate(int $service): JsonResponse
{
    $service = Service::find($service);
    $service->update([
        'status' => false
    ]);
    return response()->json([
        'success' => true,
        'data' => $service
    ]);
 }

}
