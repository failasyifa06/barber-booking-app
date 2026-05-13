<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ApiServiceController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data layanan berhasil diambil',
            'data' => Service::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak',
                'data' => null,
            ], 403);
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric',
            'duration' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $service = Service::create([
            'name' => $request->name,
            'price' => $request->price,
            'duration' => $request->duration,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil dibuat',
            'data' => $service,
        ], 201);
    }

    public function show(Service $service)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail layanan berhasil diambil',
            'data' => $service,
        ]);
    }

    public function update(Request $request, Service $service)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak',
                'data' => null,
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'price' => 'sometimes|required|numeric',
            'duration' => 'sometimes|required|numeric',
            'description' => 'nullable|string',
        ]);

        $service->update($request->only([
            'name',
            'price',
            'duration',
            'description',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil diupdate',
            'data' => $service,
        ]);
    }

    public function destroy(Request $request, Service $service)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak',
                'data' => null,
            ], 403);
        }

        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil dihapus',
            'data' => null,
        ]);
    }
}