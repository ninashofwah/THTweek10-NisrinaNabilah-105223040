<?php

namespace App\Http\Controllers;

use App\Models\Restoran;
use Illuminate\Http\Request;

class RestoranController extends Controller
{
    // GET /api/restorans
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Restoran::all()
        ]);
    }

    // GET /api/restorans/{id} (beserta menu)
    public function show($id)
    {
        $restoran = Restoran::with('menus')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $restoran
        ]);
    }

    // POST /api/restorans
    public function store(Request $request)
    {
        $restoran = Restoran::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $restoran
        ], 201);
    }

    // PUT /api/restorans/{id}
    public function update(Request $request, $id)
    {
        $restoran = Restoran::findOrFail($id);
        $restoran->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $restoran
        ]);
    }

    // DELETE /api/restorans/{id}
    public function destroy($id)
    {
        $restoran = Restoran::findOrFail($id);
        $restoran->delete();

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil dihapus'
        ]);
    }
}
