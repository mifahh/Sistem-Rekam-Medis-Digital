<?php

namespace App\Http\Controllers\DataManagement;

use App\Http\Controllers\Controller;
use App\Models\Pemilik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class AnimalOwnerController extends Controller
{
    /**
     * newly created owner in storage.
     */
    public function create(Request $request)
    {

        try {
            $messages = [
                'required' => ':attribute wajib diisi',
                'max' => ':attribute tidak boleh lebih dari :max karakter',
                'unique' => ':attribute sudah terdaftar dalam sistem',
                'string' => ':attribute harus berupa teks',
                'regex' => ':attribute tidak valid',
            ];

            $validated = $request->validate([
                'nama_lengkap' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
                'nomor_telepon' => 'required|string|max:20|unique:pemilik,nomor_telepon|regex:/^08[0-9]{8,11}$/',
                'alamat' => 'required|string|max:255',
            ], $messages);
            $owner = Pemilik::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data pemilik berhasil ditambahkan',
                'owner' => $owner,
                'owner_id' => $owner->id,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getData()
    {
        return Pemilik::all();
    }

    public function update(Request $request): RedirectResponse
    {

        return back();
    }

    public function destroy(Request $request): RedirectResponse
    {

        return redirect('/');
    }

}
