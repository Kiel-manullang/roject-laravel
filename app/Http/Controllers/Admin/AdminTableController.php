<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class AdminTableController extends Controller
{
    public function index()
    {
        $tables = Table::withCount('orders')->orderBy('table_number')->get();
        return view('admin.tables.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|unique:tables,table_number',
            'capacity'     => 'required|integer|min:1|max:20',
            'notes'        => 'nullable|string|max:200',
        ]);

        $table = Table::create([
            'table_number' => strtoupper($request->table_number),
            'capacity'     => $request->capacity,
            'qr_code'      => 'qr-' . strtolower($request->table_number) . '-' . time() . '.png',
            'status'       => 'available',
            'notes'        => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Meja berhasil ditambahkan!',
            'table'   => $table,
        ]);
    }

    public function update(Request $request, $id)
    {
        $table = Table::findOrFail($id);

        $request->validate([
            'capacity' => 'required|integer|min:1|max:20',
            'status'   => 'required|in:available,occupied,reserved',
            'notes'    => 'nullable|string|max:200',
        ]);

        $table->update([
            'capacity' => $request->capacity,
            'status'   => $request->status,
            'notes'    => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Meja berhasil diperbarui!'
        ]);
    }

    public function destroy($id)
    {
        $table = Table::findOrFail($id);

        if ($table->orders()->whereIn('status', ['pending', 'confirmed', 'preparing'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Meja tidak bisa dihapus karena ada pesanan aktif!'
            ], 400);
        }

        $table->delete();

        return response()->json([
            'success' => true,
            'message' => 'Meja berhasil dihapus!'
        ]);
    }
}