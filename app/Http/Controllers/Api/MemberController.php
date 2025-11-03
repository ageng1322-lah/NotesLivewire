<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
   // CREATE - Tambah Data
    public function  store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:members',
            'telepon' => 'nullable|string|max:20'
        ]);

        $member = Member::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data member berhasil ditambahkan',
            'data' => $member
        ], 201);
    }

    // READ - Tampilkan Semua Data
    public function index()
    {
        $members = Member::all();
        return response()->json([
        'success' => true,
        'data' => MemberResource::collection($members)
      ]);
    }

    // READ - Tampilkan Data Berdasarkan ID
    public function show($id)
    {
        $member = Member::find($id);

    if (!$member) {
        return response()->json([
            'success' => false,
            'message' => 'Member tidak ditemukan'
        ], 404);
    }

    return new MemberResource($member);
    }

    // UPDATE - Ubah Data
    public function update(Request $request, $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $id,
            'telepon' => 'nullable|string|max:20'
        ]);

        $member->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data member berhasil diperbarui',
            'data' => $member
        ]);
    }

    // DELETE - Hapus Data
    public function destroy($id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak ditemukan'
            ], 404);
        }

        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data member berhasil dihapus'
        ]);
    }
}
