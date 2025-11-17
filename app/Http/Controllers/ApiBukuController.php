<?php

namespace App\Http\Controllers;

use App\Models\buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApiBukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = buku::orderby('judul', 'asc')->get();
        return response()->json([
            'status' => true,
            'message' => 'data ditemukan',
            'data' => $data
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $databuku = new Buku;
        // aturan sebelum dimasukkan data
        $rules = [
            'judul' => 'required',
            'pengarang' => 'required',
            'tanggal_publikasi' => 'required|date'
        ];


        // validasi data
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'gagal memasukkan datas',
                'data' => $validator->errors()
            ]);
        }
        // memasukkan data jika tervalidasi
        $databuku->judul = $request->judul;
        $databuku->pengarang = $request->pengarang;
        $databuku->tanggal_publikasi = $request->tanggal_publikasi;
        $post  = $databuku->save();
        return response()->json([
            'status' => true,
            'message' => 'data telah ditambahkan'
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = buku::find($id);
        if ($data) {
            return response()->json([
                'status' => true,
                'message' => 'data ditemukan',
                'data' => $data
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'data tidak ditemukan'
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $databuku = buku::find($id);
        if (empty($databuku)) {
            return response()->json([
                'status' => false,
                'message' => 'data nya ga ada brow'
            ], 404);
        }

        // aturan sebelum dimasukkan data
        $rules = [
            'judul' => 'required',
            'pengarang' => 'required',
            'tanggal_publikasi' => 'required|date'
        ];


        // validasi data
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'gagal mengupdate datas',
                'data' => $validator->errors()
            ]);
        }
        // memasukkan data jika tervalidasi
        $databuku->judul = $request->judul;
        $databuku->pengarang = $request->pengarang;
        $databuku->tanggal_publikasi = $request->tanggal_publikasi;
        $post  = $databuku->save();
        return response()->json([
            'status' => true,
            'message' => 'data telah di update'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = buku::find($id);
        if (empty($data)) {
            return response()->json([
                'status' => false,
                'message' => 'data nya ga ada brow'
            ]);
        }
        $data->delete();
        return response()->json([
            'status' => true,
            'message' => 'data telah di hapus'
        ], 200);
    }
}
