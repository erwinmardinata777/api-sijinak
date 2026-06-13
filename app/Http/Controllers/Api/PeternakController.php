<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Peternak;
use App\Models\Api\Ternak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PeternakController extends Controller
{
    // GET /api/peternak
    public function index()
    {
        $data = Peternak::paginate(10);

        return $data->isNotEmpty()
            ? response()->json(['msg' => 'Data retrieved', 'total' => $data->total(), 'data' => $data], 200)
            : response()->json(['msg' => 'Data not found', 'data' => null], 404);
    }

    // GET /api/peternak/{id}
    public function show(string $peternak_id)
    {
        $peternak = Peternak::where('peternak_id', $peternak_id)->first();

        if (!$peternak) {
            return response()->json(['msg' => 'Data not found'], 404);
        }

        $ternak = Ternak::where('peternak_id', $peternak_id)
            ->where('status_ternak', 0)
            ->get(['regternak_id', 'rfid_hewan', 'jenis_ternak_id', 'kelamin', 'tgl_lahir', 'foto', 'kecamatan']);

        return response()->json([
            'msg'    => 'Data retrieved',
            'data'   => $peternak,
            'ternak' => $ternak,
        ], 200);
    }

    // GET /api/peternak/search/{keyword}
    public function search(string $keyword)
    {
        $data = Peternak::where('nama_lengkap', 'LIKE', "%{$keyword}%")
            ->orWhere('peternak_id', 'LIKE', "%{$keyword}%")
            ->orWhere('kontak', 'LIKE', "%{$keyword}%")
            ->limit(20)
            ->get();

        return response()->json(['msg' => 'Data retrieved', 'data' => $data], 200);
    }

    // GET /api/peternak/populasi/{tahun}
    public function populasi(string $tahun)
    {
        $baseSelect = 'SELECT
            kecamatan,
            COUNT(*) AS total_peternak,
            SUM(IF(kelamin = "Laki-laki", 1, 0)) AS laki_laki,
            SUM(IF(kelamin = "Perempuan", 1, 0)) AS perempuan,
            SUM(IF(flag_skt IS NOT NULL AND flag_skt != "", 1, 0)) AS punya_skt,
            SUM(IF(flag_skt IS NULL OR flag_skt = "", 1, 0)) AS tidak_punya_skt
            FROM tbl_peternak';

        $row = $tahun !== 'all'
            ? DB::select(
                $baseSelect . ' WHERE YEAR(STR_TO_DATE(datetime, "%Y-%m-%d %H:%i:%s")) = ?
                GROUP BY kecamatan ORDER BY kecamatan ASC',
                [$tahun]
            )
            : DB::select($baseSelect . ' GROUP BY kecamatan ORDER BY kecamatan ASC');

        return count($row) > 0
            ? response()->json(['msg' => 'Data retrieved', 'tahun' => $tahun, 'data' => $row], 200)
            : response()->json(['msg' => 'Data not found', 'data' => null], 404);
    }

    // ──────────────────────────────────────────────
    // POST /api/peternak — butuh auth SHA1
    // ──────────────────────────────────────────────
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'peternak_id'  => 'required|unique:tbl_peternak,peternak_id',
            'nama_lengkap' => 'required|string|max:100',
            'kelamin'      => 'required|string',
            'kontak'       => 'required|string|max:30',
            'kabupaten'    => 'nullable|string|max:100',
            'kecamatan'    => 'nullable|string|max:100',
            'kelurahan'    => 'nullable|string|max:100',
            'dusun'        => 'nullable|string|max:100',
            'pekerjaan'    => 'nullable|string|max:200',
            'alamat'       => 'nullable|string|max:200',
            'email'        => 'nullable|email|max:200',
            'umur'         => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['msg' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        $authUser = $request->input('_auth_user');

        $peternak = Peternak::create(array_merge(
            $validator->validated(),
            [
                'ip'         => $request->ip(),
                'host'       => $request->ip(),
                'datetime'   => now()->format('Y-m-d H:i:s'),
                'user_akses' => $authUser->user_id ?? 'api',
            ]
        ));

        return response()->json(['msg' => 'Data berhasil disimpan', 'data' => $peternak], 201);
    }

    // PUT /api/peternak/{id} — butuh auth SHA1
    public function update(Request $request, string $peternak_id)
    {
        $peternak = Peternak::where('peternak_id', $peternak_id)->first();

        if (!$peternak) {
            return response()->json(['msg' => 'Data tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'sometimes|string|max:100',
            'kelamin'      => 'sometimes|string',
            'kontak'       => 'sometimes|string|max:30',
            'kabupaten'    => 'sometimes|string|max:100',
            'kecamatan'    => 'sometimes|string|max:100',
            'kelurahan'    => 'sometimes|string|max:100',
            'dusun'        => 'sometimes|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['msg' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        $authUser = $request->input('_auth_user');

        $peternak->update(array_merge(
            $validator->validated(),
            [
                'ip'         => $request->ip(),
                'host'       => $request->ip(),
                'datetime'   => now()->format('Y-m-d H:i:s'),
                'user_akses' => $authUser->user_id ?? 'api',
            ]
        ));

        return response()->json(['msg' => 'Data berhasil diupdate', 'data' => $peternak], 200);
    }

    // DELETE /api/peternak/{id} — butuh auth SHA1
    public function destroy(string $peternak_id)
    {
        $peternak = Peternak::where('peternak_id', $peternak_id)->first();

        if (!$peternak) {
            return response()->json(['msg' => 'Data tidak ditemukan'], 404);
        }

        $peternak->delete();

        return response()->json(['msg' => 'Data berhasil dihapus'], 200);
    }
}