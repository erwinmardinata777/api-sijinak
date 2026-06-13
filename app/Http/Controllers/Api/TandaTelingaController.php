<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\TandaTelinga;
use App\Models\Api\Ternak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TandaTelingaController extends Controller
{
    // GET /api/tanda-telinga
    public function index()
    {
        $data = TandaTelinga::join('tbl_ternak', 'tbl_ternak.regternak_id', '=', 'tbl_tanda_telinga.regternak_id')
            ->select([
                'tbl_tanda_telinga.id',
                'tbl_tanda_telinga.regternak_id',
                'tbl_tanda_telinga.id_kiri_1',  'tbl_tanda_telinga.nm_kiri_1',
                'tbl_tanda_telinga.id_kiri_2',  'tbl_tanda_telinga.nm_kiri_2',
                'tbl_tanda_telinga.id_kiri_3',  'tbl_tanda_telinga.nm_kiri_3',
                'tbl_tanda_telinga.id_kanan_1', 'tbl_tanda_telinga.nm_kanan_1',
                'tbl_tanda_telinga.id_kanan_2', 'tbl_tanda_telinga.nm_kanan_2',
                'tbl_tanda_telinga.id_kanan_3', 'tbl_tanda_telinga.nm_kanan_3',
                'tbl_ternak.jenis_ternak_id',
                'tbl_ternak.kelamin',
                'tbl_tanda_telinga.datetime',
                'tbl_tanda_telinga.user_akses',
            ])
            ->paginate(10);

        return $data->isNotEmpty()
            ? response()->json(['msg' => 'Data retrieved', 'total' => $data->total(), 'data' => $data], 200)
            : response()->json(['msg' => 'Data not found', 'data' => null], 404);
    }

    // GET /api/tanda-telinga/{regternak_id}
    // Detail tanda telinga untuk 1 ekor ternak
    public function show(string $regternak_id)
    {
        $ternak = Ternak::where('regternak_id', $regternak_id)->first();
        if (!$ternak) {
            return response()->json(['msg' => 'Ternak tidak ditemukan'], 404);
        }

        $data = TandaTelinga::where('regternak_id', $regternak_id)->first();

        return $data
            ? response()->json([
                'msg'    => 'Data retrieved',
                'ternak' => $ternak->only(['regternak_id', 'rfid_hewan', 'jenis_ternak_id', 'kelamin']),
                'data'   => $data,
            ], 200)
            : response()->json(['msg' => 'Belum ada data tanda telinga untuk ternak ini', 'data' => null], 404);
    }

    // POST /api/tanda-telinga — simpan (auth SHA1)
    // Tiap ternak hanya boleh 1 record tanda telinga (unik per regternak_id)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'regternak_id' => 'required|string|max:30|exists:tbl_ternak,regternak_id|unique:tbl_tanda_telinga,regternak_id',
            // Telinga Kiri
            'id_kiri_1'   => 'nullable|string|max:6',
            'nm_kiri_1'   => 'nullable|string|max:100',
            'id_kiri_2'   => 'nullable|string|max:6',
            'nm_kiri_2'   => 'nullable|string|max:100',
            'id_kiri_3'   => 'nullable|string|max:6',
            'nm_kiri_3'   => 'nullable|string|max:100',
            // Telinga Kanan
            'id_kanan_1'  => 'nullable|string|max:6',
            'nm_kanan_1'  => 'nullable|string|max:100',
            'id_kanan_2'  => 'nullable|string|max:6',
            'nm_kanan_2'  => 'nullable|string|max:100',
            'id_kanan_3'  => 'nullable|string|max:6',
            'nm_kanan_3'  => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['msg' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        $authUser = $request->input('_auth_user');

        $tanda = TandaTelinga::create(array_merge(
            $validator->validated(),
            [
                'ip'         => $request->ip(),
                'host'       => $request->ip(),
                'datetime'   => now()->format('Y-m-d H:i:s'),
                'user_akses' => $authUser->user_id ?? 'api',
            ]
        ));

        return response()->json(['msg' => 'Tanda telinga berhasil disimpan', 'data' => $tanda], 201);
    }

    // PUT /api/tanda-telinga/{regternak_id} — update (auth SHA1)
    // Update by regternak_id agar lebih intuitif bagi client
    public function update(Request $request, string $regternak_id)
    {
        $tanda = TandaTelinga::where('regternak_id', $regternak_id)->first();

        if (!$tanda) {
            return response()->json(['msg' => 'Data tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'id_kiri_1'  => 'sometimes|nullable|string|max:6',
            'nm_kiri_1'  => 'sometimes|nullable|string|max:100',
            'id_kiri_2'  => 'sometimes|nullable|string|max:6',
            'nm_kiri_2'  => 'sometimes|nullable|string|max:100',
            'id_kiri_3'  => 'sometimes|nullable|string|max:6',
            'nm_kiri_3'  => 'sometimes|nullable|string|max:100',
            'id_kanan_1' => 'sometimes|nullable|string|max:6',
            'nm_kanan_1' => 'sometimes|nullable|string|max:100',
            'id_kanan_2' => 'sometimes|nullable|string|max:6',
            'nm_kanan_2' => 'sometimes|nullable|string|max:100',
            'id_kanan_3' => 'sometimes|nullable|string|max:6',
            'nm_kanan_3' => 'sometimes|nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['msg' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        $authUser = $request->input('_auth_user');

        $tanda->update(array_merge(
            $validator->validated(),
            [
                'ip'         => $request->ip(),
                'host'       => $request->ip(),
                'datetime'   => now()->format('Y-m-d H:i:s'),
                'user_akses' => $authUser->user_id ?? 'api',
            ]
        ));

        return response()->json(['msg' => 'Data berhasil diupdate', 'data' => $tanda], 200);
    }

    // DELETE /api/tanda-telinga/{regternak_id} — hapus (auth SHA1)
    public function destroy(string $regternak_id)
    {
        $tanda = TandaTelinga::where('regternak_id', $regternak_id)->first();

        if (!$tanda) {
            return response()->json(['msg' => 'Data tidak ditemukan'], 404);
        }

        $tanda->delete();

        return response()->json(['msg' => 'Data berhasil dihapus'], 200);
    }

    // GET /api/tanda-telinga/search/{keyword}
    public function search(string $keyword)
    {
        $data = TandaTelinga::where('regternak_id', 'LIKE', "%{$keyword}%")
            ->orWhere('nm_kiri_1',  'LIKE', "%{$keyword}%")
            ->orWhere('nm_kanan_1', 'LIKE', "%{$keyword}%")
            ->limit(20)
            ->get();

        return response()->json(['msg' => 'Data retrieved', 'data' => $data], 200);
    }
}