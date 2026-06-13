<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Ternak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TernakController extends Controller
{
    // GET /api/ternak (paginate + join peternak)
    public function get()
    {
        $ternak = Ternak::join('tbl_peternak', 'tbl_peternak.peternak_id', '=', 'tbl_ternak.peternak_id')
            ->select([
                'tbl_ternak.regternak_id',
                'tbl_ternak.rfid_hewan',
                'tbl_ternak.jenis_ternak_id',
                'tbl_ternak.kelamin',
                'tbl_ternak.tgl_lahir',
                'tbl_ternak.kecamatan',
                'tbl_ternak.kelurahan',
                'tbl_ternak.dusun',
                'tbl_ternak.foto',
                'tbl_ternak.status_ternak',
                'tbl_ternak.flag_mutasi',
                'tbl_peternak.nama_lengkap',
                'tbl_peternak.kontak',
            ])
            ->paginate(10);

        return $ternak->isNotEmpty()
            ? response()->json(['msg' => 'Data retrieved', 'total' => $ternak->total(), 'data' => $ternak], 200)
            : response()->json(['msg' => 'Data not found', 'data' => null], 404);
    }

    // GET /api/ternak/row_ternak/{id}
    public function row_ternak(string $id_ternak)
    {
        $ternak = Ternak::join('tbl_peternak', 'tbl_peternak.peternak_id', '=', 'tbl_ternak.peternak_id')
            ->join('tbl_warna',   'tbl_warna.warna_id',     '=', 'tbl_ternak.warna_id')
            ->join('tbl_spesies', 'tbl_spesies.spesies_id', '=', 'tbl_ternak.spesies_id')
            ->where('tbl_ternak.regternak_id', $id_ternak)
            ->select([
                'tbl_ternak.regternak_id',
                'tbl_ternak.rfid_hewan',
                'tbl_peternak.nama_lengkap',
                'tbl_ternak.tgl_lahir',
                'tbl_ternak.foto',
                'tbl_ternak.kecamatan',
                'tbl_ternak.kelurahan',
                'tbl_ternak.dusun',
                'tbl_ternak.jenis_ternak_id',
                'tbl_ternak.kelamin',
                'tbl_warna.warna',
                'tbl_spesies.spesies',
            ])
            ->first();

        return $ternak
            ? response()->json(['msg' => 'Data retrieved', 'data' => $ternak], 200)
            : response()->json(['msg' => 'Data not found', 'data' => null], 404);
    }

    // GET /api/ternak/get_ternak/{string} — hanya status_ternak = 0
    public function get_ternak(string $string)
    {
        $ternak = Ternak::join('tbl_peternak', 'tbl_peternak.peternak_id', '=', 'tbl_ternak.peternak_id')
            ->where('tbl_ternak.regternak_id', 'LIKE', "%{$string}%")
            ->where('tbl_ternak.status_ternak', 0)
            ->limit(20)
            ->get(['tbl_ternak.regternak_id', 'tbl_ternak.rfid_hewan', 'tbl_peternak.nama_lengkap']);

        return response()->json(['msg' => 'Data retrieved', 'data' => $ternak], 200);
    }

    // GET /api/ternak/get_ternak2/{string} — semua status
    public function get_ternak2(string $string)
    {
        $ternak = Ternak::join('tbl_peternak', 'tbl_peternak.peternak_id', '=', 'tbl_ternak.peternak_id')
            ->where('tbl_ternak.regternak_id', 'LIKE', "%{$string}%")
            ->limit(20)
            ->get([
                'tbl_ternak.regternak_id',
                'tbl_ternak.rfid_hewan',
                'tbl_peternak.nama_lengkap',
                'tbl_ternak.status_ternak',
            ]);

        return response()->json(['msg' => 'Data retrieved', 'data' => $ternak], 200);
    }

    // GET /api/ternak/populasi/{tahun}
    public function populasi(string $tahun)
    {
        $baseSelect = 'SELECT
            kecamatan,
            COUNT(*) AS total,
            SUM(IF(jenis_ternak_id = "Sapi",   1, 0)) AS sapi,
            SUM(IF(jenis_ternak_id = "Kerbau", 1, 0)) AS kerbau,
            SUM(IF(jenis_ternak_id = "Kuda",   1, 0)) AS kuda,
            SUM(IF(kelamin = "Jantan", 1, 0)) AS jantan,
            SUM(IF(kelamin = "Betina", 1, 0)) AS betina
            FROM tbl_ternak
            WHERE status_ternak = 0';

        $row = $tahun !== 'all'
            ? DB::select($baseSelect . ' AND thn = ? GROUP BY kecamatan', [$tahun])
            : DB::select($baseSelect . ' GROUP BY kecamatan');

        return count($row) > 0
            ? response()->json(['msg' => 'Data retrieved', 'tahun' => $tahun, 'data' => $row], 200)
            : response()->json(['msg' => 'Data not found', 'data' => null], 404);
    }

    // POST /api/ternak/update_ternak/{id} — tandai ternak keluar
    public function update_ternak(string $id_ternak)
    {
        $ternak = Ternak::where('rfid_hewan', $id_ternak)->first();

        if (!$ternak) {
            return response()->json(['msg' => 'Data tidak ditemukan'], 404);
        }

        $updated = $ternak->update([
            'status_ternak'  => 1,
            'tanggal_keluar' => now()->format('Y-m-d'),
        ]);

        return $updated
            ? response()->json(['msg' => 'sukses'], 200)
            : response()->json(['msg' => 'gagal'], 400);
    }

    // ──────────────────────────────────────────────
    // POST /api/ternak — simpan ternak baru (auth SHA1)
    // ──────────────────────────────────────────────
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'peternak_id'     => 'required|string|max:30',
            'regternak_id'    => 'required|string|max:30|unique:tbl_ternak,regternak_id',
            'rfid_hewan'      => 'nullable|string|max:30',
            'jenis_ternak_id' => 'required|string|max:100',
            'spesies_id'      => 'nullable|string|max:6',
            'warna_id'        => 'nullable|string|max:6',
            'tanduk_id'       => 'nullable|string|max:6',
            'kelamin'         => 'required|in:Jantan,Betina',
            'tgl_lahir'       => 'nullable|date_format:Y-m-d',
            'tgl_daftar'      => 'nullable|date_format:Y-m-d',
            'kabupaten'       => 'nullable|string|max:100',
            'kecamatan'       => 'nullable|string|max:100',
            'kelurahan'       => 'nullable|string|max:100',
            'dusun'           => 'nullable|string|max:100',
            'status_id'       => 'nullable|string|max:6',
            'program_id'      => 'nullable|string|max:6',
            'pola_id'         => 'nullable|string|max:6',
            'keterangan'      => 'nullable|string',
            'latitude'        => 'nullable|string|max:50',
            'longitude'       => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['msg' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        $authUser = $request->input('_auth_user');
        $tglDaftar = $request->input('tgl_daftar', now()->format('Y-m-d'));
        $dt = \Carbon\Carbon::parse($tglDaftar);

        $ternak = Ternak::create(array_merge(
            $validator->validated(),
            [
                'tgl_daftar'  => $tglDaftar,
                'thn'         => $dt->year,
                'bln'         => $dt->month,
                'tgl'         => $dt->day,
                'ip'          => $request->ip(),
                'host'        => $request->ip(),
                'datetime'    => now()->format('Y-m-d H:i:s'),
                'user_akses'  => $authUser->user_id ?? 'api',
                'status_ternak' => 0,
            ]
        ));

        return response()->json(['msg' => 'Data ternak berhasil disimpan', 'data' => $ternak], 201);
    }

    // PUT /api/ternak/{id} — update data ternak (auth SHA1)
    public function update(Request $request, string $regternak_id)
    {
        $ternak = Ternak::where('regternak_id', $regternak_id)->first();

        if (!$ternak) {
            return response()->json(['msg' => 'Data tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'kelamin'         => 'sometimes|in:Jantan,Betina',
            'jenis_ternak_id' => 'sometimes|string|max:100',
            'spesies_id'      => 'sometimes|string|max:6',
            'warna_id'        => 'sometimes|string|max:6',
            'tanduk_id'       => 'sometimes|string|max:6',
            'kecamatan'       => 'sometimes|string|max:100',
            'kelurahan'       => 'sometimes|string|max:100',
            'dusun'           => 'sometimes|string|max:100',
            'keterangan'      => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['msg' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        $authUser = $request->input('_auth_user');

        $ternak->update(array_merge(
            $validator->validated(),
            [
                'ip'         => $request->ip(),
                'host'       => $request->ip(),
                'datetime'   => now()->format('Y-m-d H:i:s'),
                'user_akses' => $authUser->user_id ?? 'api',
            ]
        ));

        return response()->json(['msg' => 'Data berhasil diupdate', 'data' => $ternak], 200);
    }

    // DELETE /api/ternak/{id} (auth SHA1)
    public function destroy(string $regternak_id)
    {
        $ternak = Ternak::where('regternak_id', $regternak_id)->first();

        if (!$ternak) {
            return response()->json(['msg' => 'Data tidak ditemukan'], 404);
        }

        $ternak->delete();

        return response()->json(['msg' => 'Data berhasil dihapus'], 200);
    }
}