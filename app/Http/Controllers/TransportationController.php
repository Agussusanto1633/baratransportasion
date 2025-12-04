<?php

namespace App\Http\Controllers;

use App\Models\Transportation;
use Illuminate\Http\Request;

class TransportationController extends Controller
{
    public function index(Request $request)
    {
        $query = Transportation::query();

        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        return response()->json($query->paginate($request->limit ?? 10));
    }

    public function show($id)
    {
        $transportation = Transportation::findOrFail($id);
        return response()->json($transportation);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'type' => 'required',
            'capacity' => 'required|integer',
        ]);

        $transportation = Transportation::create($validated);

        return response()->json($transportation, 201);
    }

    // Fungsi Update
    public function update(Request $request, $id)
    {
        // Cari transportasi berdasarkan ID
        $transportation = Transportation::findOrFail($id);

        // Gunakan validasi yang berbeda untuk PUT dan PATCH
        if ($request->isMethod('patch')) {
            // PATCH: field opsional, hanya update yang dikirim
            $validated = $request->validate([
                'name' => 'sometimes|required',
                'type' => 'sometimes|required',
                'capacity' => 'sometimes|required|integer',
            ]);
        } else {
            // PUT: semua field harus ada
            $validated = $request->validate([
                'name' => 'required',
                'type' => 'required',
                'capacity' => 'required|integer',
            ]);
        }

        // Pastikan ada data untuk diupdate
        if (empty($validated)) {
            return response()->json([
                'error' => 'No valid data provided for update',
                'message' => 'Please provide at least one field to update'
            ], 422);
        }

        // Lakukan update dan verifikasi berhasil
        $updated = $transportation->update($validated);

        if (!$updated) {
            return response()->json([
                'error' => 'Failed to update transportation',
                'message' => 'Database update operation failed'
            ], 500);
        }

        // Return updated data with success message
        return response()->json([
            'success' => true,
            'message' => 'Transportation updated successfully',
            'data' => $transportation->fresh()
        ]);
    }


    public function destroy($id)
    {
        $transportation = Transportation::findOrFail($id);
        $transportation->delete();

        return response()->json(null, 204);
    }
}
