<?php

use App\Models\Catatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\UserController;

Route::apiResource('user', UserController::class);

// GET all catatan + filter user_id
Route::get('/catatan', function (Request $request) {
    $query = Catatan::query();

    // tambah filter user_id
    if ($request->has('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    return response()->json($query->get());
});

// POST create catatan
Route::post('/catatan', function (Request $request) {
    $data = $request->validate([
        'judul'   => 'required',
        'isi'     => 'required',
        'user_id' => 'required|exists:users,id'
    ]);

    $catatan = Catatan::create($data);

    return response()->json($catatan, 201);
});

// GET by id
Route::get('/catatan/{id}', function ($id) {
    return response()->json(Catatan::findOrFail($id));
});

// PUT update catatan
Route::put('/catatan/{id}', function (Request $request, $id) {
    $catatan = Catatan::find($id);

    if (!$catatan) {
        return response()->json(['message' => 'Catatan tidak ditemukan'], 404);
    }

    $catatan->update($request->only(['judul', 'isi']));

    return response()->json($catatan);
});

// DELETE catatan
Route::delete('/catatan/{id}', function ($id) {
    $catatan = Catatan::find($id);

    if (!$catatan) {
        return response()->json(['message' => 'Catatan tidak ditemukan'], 404);
    }

    $catatan->delete();

    return response()->json(['message' => 'Catatan berhasil dihapus']);
});

