<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\TandaPusar;
use App\Models\Api\Ternak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TandaPusarController extends Controller
{
    // GET /api/tanda-pusar
    // Ambil semua data tanda pusar dengan join ke tbl_ternak dan tbl_pusar
    public function index()
    {
        $data = TandaPusar::join('tbl_ternak', 'tbl_ternak.regternak_id', '=', 'tbl_tanda_pusar.regternak_id')
            ->join('tbl_pusar', 'tbl_pusar.pusar_id', '=', 'tbl_tanda_pusar.pusar_id')
            ->select([
                'tbl_tanda_pusar.id',
                'tbl_tanda_pusar.regternak_id',
                'tbl_tanda_pusar.pusar_id',
                'tbl_tanda_pusar.pusar',
                'tbl_tanda_pusar.jml_pusar',
                'tbl_pusar.jenis_ternak_id',
                'tbl_ternak.jenis_ternak_id as ternak_jenis',
                'tbl_ternak.kelamin',
                'tbl_tanda_pusar.user_akses',
                'tbl_tanda_pusar.datetime',
            ])
            ->paginate(10);

        return $data->isNotEmpty()
            ? response()->json(['msg' => 'Data retrieved', 'total' => $data->total(), 'data' => $data], 200)
            : response()->json(['msg' => 'Data not found', 'data' => null], 404);
    }

    // GET /api/tanda-pusar/{regternak_id}
    // Detail semua tanda pusar milik 1 ekor ternak
    public function show(string $regternak_id)
    {
        // Pastikan ternak ada
        $ternak = Ternak::where('regternak_id', $regternak_id)->first();
        if (!$ternak) {
            return response()->json(['msg' => 'Ternak tidak ditemukan'], 404);
        }

        $data = TandaPusar::join('tbl_pusar', 'tbl_pusar.pusar_id', '=', 'tbl_tanda_pusar.pusar_id')
            ->where('tbl_tanda_pusar.regternak_id', $regternak_id)
            ->select([
                'tbl_tanda_pusar.id',
                'tbl_tanda_pusar.regternak_id',
                'tbl_tanda_pusar.pusar_id',
                'tbl_tanda_pusar.pusar',
                'tbl_tanda_pusar.jml_pusar',
                'tbl_pusar.foto as foto_pusar',
                'tbl_tanda_pusar.datetime',
                'tbl_tanda_pusar.user_akses',
            ])
            ->get();

        return response()->json([
            'msg'    => 'Data retrieved',
            'ternak' => $ternak->only(['regternak_id', 'rfid_hewan', 'jenis_ternak_id', 'kelamin']),
            'data'   => $data,
        ], 200);
    }

    // POST /api/tanda-pusar — simpan tanda pusar (auth SHA1)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'regternak_id' => 'required|string|max:30|exists:tbl_ternak,regternak_id',
            'pusar_id'     => 'required|string|max:6|exists:tbl_pusar,pusar_id',
            'pusar'        => 'required|string|max:100',
            'jml_pusar'    => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['msg' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        $authUser = $request->input('_auth_user');

        $tanda = TandaPusar::create(array_merge(
            $validator->validated(),
            [
                'ip'         => $request->ip(),
                'host'       => $request->ip(),
                'datetime'   => now()->format('Y-m-d H:i:s'),
                'user_akses' => $authUser->user_id ?? 'api',
            ]
        ));

        return response()->json(['msg' => 'Tanda pusar berhasil disimpan', 'data' => $tanda], 201);
    }

    // PUT /api/tanda-pusar/{id} — update tanda pusar (auth SHA1)
    public function update(Request $request, int $id)
    {
        $tanda = TandaPusar::find($id);

        if (!$tanda) {
            return response()->json(['msg' => 'Data tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'pusar_id'  => 'sometimes|string|max:6|exists:tbl_pusar,pusar_id',
            'pusar'     => 'sometimes|string|max:100',
            'jml_pusar' => 'sometimes|integer|min:0',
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

    // DELETE /api/tanda-pusar/{id} — hapus tanda pusar (auth SHA1)
    public function destroy(int $id)
    {
        $tanda = TandaPusar::find($id);

        if (!$tanda) {
            return response()->json(['msg' => 'Data tidak ditemukan'], 404);
        }

        $tanda->delete();

        return response()->json(['msg' => 'Data berhasil dihapus'], 200);
    }

    // GET /api/tanda-pusar/search/{keyword}
    public function search(string $keyword)
    {
        $data = TandaPusar::where('regternak_id', 'LIKE', "%{$keyword}%")
            ->orWhere('pusar', 'LIKE', "%{$keyword}%")
            ->orWhere('pusar_id', 'LIKE', "%{$keyword}%")
            ->limit(20)
            ->get();

        return response()->json(['msg' => 'Data retrieved', 'data' => $data], 200);
    }
}