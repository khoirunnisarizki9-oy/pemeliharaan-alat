<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceLog;
use Illuminate\Http\Request;

class MaintenanceLogController extends Controller
{
    public function index(Request $request)
    {
        $maintenanceLogs = MaintenanceLog::orderBy('created_at', 'desc')->get();

        // Jika API (Postman)
        if ($request->expectsJson()) {
            return response()->json($maintenanceLogs);
        }

        // Jika Web (Blade)
        return view('maintenance.index', compact('maintenanceLogs'));
    }

    public function create()
    {
        return view('maintenance.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_alat' => 'required',
            'nomor_seri' => 'required',
            'jenis_pemeliharaan' => 'required',
            'tanggal_perawatan' => 'required|date',
            'komponen_diperiksa' => 'required',
            'tindakan_perbaikan' => 'required',
            'suku_cadang' => 'nullable',
            'status_alat' => 'required',
            'hasil_pengujian' => 'required',
            'pelaksana' => 'required',
            'paraf' => 'required'
        ]);

        $log = MaintenanceLog::create($data);

        // Jika API (Postman)
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data berhasil disimpan',
                'data' => $log
            ], 201);
        }

        // Jika Web (Blade)
        return redirect()->route('maintenance.index')
            ->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        $data = MaintenanceLog::findOrFail($id);
        return view('maintenance.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = MaintenanceLog::findOrFail($id);

        $validated = $request->validate([
            'nama_alat' => 'required',
            'nomor_seri' => 'required',
            'jenis_pemeliharaan' => 'required',
            'tanggal_perawatan' => 'required|date',
            'komponen_diperiksa' => 'required',
            'tindakan_perbaikan' => 'required',
            'suku_cadang' => 'nullable',
            'status_alat' => 'required',
            'hasil_pengujian' => 'required',
            'pelaksana' => 'required',
            'paraf' => 'required'
        ]);

        $data->update($validated);

        // Jika API
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data berhasil diperbarui',
                'data' => $data
            ]);
        }

        return redirect()->route('maintenance.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Request $request, $id)
    {
        $data = MaintenanceLog::findOrFail($id);
        $data->delete();

        // Jika API
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data berhasil dihapus'
            ]);
        }

        return redirect()->route('maintenance.index')
            ->with('success', 'Data berhasil dihapus');
    }
}