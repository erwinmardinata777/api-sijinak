# 📖 Dokumentasi API — SIJINAK

### Sistem Informasi Ternak Kabupaten Sumbawa

> Laravel 13 &nbsp;|&nbsp; © Bappeda Sumbawa

Base URL: `https://{your-domain}/api`

Autentikasi untuk endpoint terproteksi menggunakan header HTTP:

| Header      | Keterangan                                             |
| ----------- | ------------------------------------------------------ |
| `X-User-Id` | ID pengguna yang terdaftar                             |
| `X-Pass-Id` | Password pengguna (plain text, di-SHA1 di sisi server) |

> **Catatan:** Endpoint yang ditandai 🔒 wajib menyertakan kedua header di atas.

---

## Daftar Endpoint

### 🐄 Ternak

| Method   | Endpoint                           | Auth      | Keterangan                   |
| -------- | ---------------------------------- | --------- | ---------------------------- |
| `GET`    | `/api/ternak`                      | ✅ Public | Daftar semua ternak          |
| `GET`    | `/api/ternak/row_ternak/{id}`      | ✅ Public | Detail satu ternak           |
| `GET`    | `/api/ternak/get_ternak/{string}`  | ✅ Public | Cari ternak aktif            |
| `GET`    | `/api/ternak/get_ternak2/{string}` | ✅ Public | Cari ternak semua status     |
| `GET`    | `/api/ternak/populasi/{tahun}`     | ✅ Public | Rekap populasi per kecamatan |
| `POST`   | `/api/ternak`                      | 🔒 Login  | Tambah ternak baru           |
| `PUT`    | `/api/ternak/{id}`                 | 🔒 Login  | Update data ternak           |
| `POST`   | `/api/ternak/update_ternak/{id}`   | 🔒 Login  | Tandai ternak keluar         |
| `DELETE` | `/api/ternak/{id}`                 | 🔒 Login  | Hapus ternak                 |

### 👤 Peternak

| Method   | Endpoint                         | Auth      | Keterangan                   |
| -------- | -------------------------------- | --------- | ---------------------------- |
| `GET`    | `/api/peternak`                  | ✅ Public | Daftar semua peternak        |
| `GET`    | `/api/peternak/{id}`             | ✅ Public | Detail peternak + ternaknya  |
| `GET`    | `/api/peternak/search/{keyword}` | ✅ Public | Cari peternak                |
| `GET`    | `/api/peternak/populasi/{tahun}` | ✅ Public | Rekap populasi per kecamatan |
| `POST`   | `/api/peternak`                  | 🔒 Login  | Tambah peternak baru         |
| `PUT`    | `/api/peternak/{id}`             | 🔒 Login  | Update data peternak         |
| `DELETE` | `/api/peternak/{id}`             | 🔒 Login  | Hapus peternak               |

### 🔵 Tanda Pusar

| Method   | Endpoint                            | Auth      | Keterangan               |
| -------- | ----------------------------------- | --------- | ------------------------ |
| `GET`    | `/api/tanda-pusar`                  | ✅ Public | Daftar semua tanda pusar |
| `GET`    | `/api/tanda-pusar/{regternak_id}`   | ✅ Public | Tanda pusar satu ternak  |
| `GET`    | `/api/tanda-pusar/search/{keyword}` | ✅ Public | Cari tanda pusar         |
| `POST`   | `/api/tanda-pusar`                  | 🔒 Login  | Tambah tanda pusar       |
| `PUT`    | `/api/tanda-pusar/{id}`             | 🔒 Login  | Update tanda pusar       |
| `DELETE` | `/api/tanda-pusar/{id}`             | 🔒 Login  | Hapus tanda pusar        |

### 👂 Tanda Telinga

| Method   | Endpoint                              | Auth      | Keterangan                 |
| -------- | ------------------------------------- | --------- | -------------------------- |
| `GET`    | `/api/tanda-telinga`                  | ✅ Public | Daftar semua tanda telinga |
| `GET`    | `/api/tanda-telinga/{regternak_id}`   | ✅ Public | Tanda telinga satu ternak  |
| `GET`    | `/api/tanda-telinga/search/{keyword}` | ✅ Public | Cari tanda telinga         |
| `POST`   | `/api/tanda-telinga`                  | 🔒 Login  | Tambah tanda telinga       |
| `PUT`    | `/api/tanda-telinga/{regternak_id}`   | 🔒 Login  | Update tanda telinga       |
| `DELETE` | `/api/tanda-telinga/{regternak_id}`   | 🔒 Login  | Hapus tanda telinga        |

---

## 1. Ternak

### `GET /api/ternak`

Mengambil semua data ternak beserta info peternak (paginasi 10 per halaman).

**Response 200**

```json
{
    "msg": "Data retrieved",
    "total": 100,
    "data": {
        "current_page": 1,
        "data": [
            {
                "regternak_id": "TRN001",
                "rfid_hewan": "RFID123",
                "jenis_ternak_id": "Sapi",
                "kelamin": "Jantan",
                "tgl_lahir": "2021-03-15",
                "kecamatan": "Komodo",
                "status_ternak": 0,
                "nama_lengkap": "Budi Santoso",
                "kontak": "081234567890"
            }
        ]
    }
}
```

---

### `GET /api/ternak/row_ternak/{id}`

Mengambil detail lengkap satu ekor ternak beserta warna, spesies, dan peternak.

**Parameter URL**
| Param | Tipe | Keterangan |
|---|---|---|
| `id` | string | `regternak_id` |

**Response 200**

```json
{
    "msg": "Data retrieved",
    "data": {
        "regternak_id": "TRN001",
        "rfid_hewan": "RFID123",
        "nama_lengkap": "Budi Santoso",
        "tgl_lahir": "2021-03-15",
        "foto": "foto.jpg",
        "kecamatan": "Komodo",
        "jenis_ternak_id": "Sapi",
        "kelamin": "Jantan",
        "warna": "Hitam",
        "spesies": "Bali"
    }
}
```

---

### `GET /api/ternak/get_ternak/{string}`

Mencari ternak berdasarkan `regternak_id` dengan status **aktif** (status_ternak = 0). Maks. 20 hasil.

**Parameter URL**
| Param | Tipe | Keterangan |
|---|---|---|
| `string` | string | Kata kunci pencarian |

---

### `GET /api/ternak/get_ternak2/{string}`

Sama seperti `get_ternak`, namun mengembalikan **semua status** ternak. Maks. 20 hasil.

---

### `GET /api/ternak/populasi/{tahun}`

Rekap populasi ternak per kecamatan.

**Parameter URL**
| Param | Nilai | Keterangan |
|---|---|---|
| `tahun` | `2024` / `all` | Tahun spesifik atau semua tahun |

**Response 200**

```json
{
    "msg": "Data retrieved",
    "tahun": "2024",
    "data": [
        {
            "kecamatan": "Komodo",
            "total": 150,
            "sapi": 80,
            "kerbau": 40,
            "kuda": 30,
            "jantan": 70,
            "betina": 80
        }
    ]
}
```

---

### 🔒 `POST /api/ternak`

Menyimpan data ternak baru.

**Body (JSON)**
| Field | Wajib | Tipe | Keterangan |
|---|---|---|---|
| `peternak_id` | ✅ | string (max 30) | ID peternak pemilik |
| `regternak_id` | ✅ | string (max 30) | ID registrasi ternak (unik) |
| `jenis_ternak_id` | ✅ | string (max 100) | Sapi / Kerbau / Kuda |
| `kelamin` | ✅ | `Jantan` / `Betina` | |
| `rfid_hewan` | ❌ | string (max 30) | Nomor RFID |
| `spesies_id` | ❌ | string (max 6) | |
| `warna_id` | ❌ | string (max 6) | |
| `tanduk_id` | ❌ | string (max 6) | |
| `tgl_lahir` | ❌ | date `Y-m-d` | |
| `tgl_daftar` | ❌ | date `Y-m-d` | Default: hari ini |
| `kabupaten` | ❌ | string (max 100) | |
| `kecamatan` | ❌ | string (max 100) | |
| `kelurahan` | ❌ | string (max 100) | |
| `dusun` | ❌ | string (max 100) | |
| `keterangan` | ❌ | string | |
| `latitude` | ❌ | string (max 50) | |
| `longitude` | ❌ | string (max 50) | |

**Response 201**

```json
{ "msg": "Data ternak berhasil disimpan", "data": { ... } }
```

---

### 🔒 `PUT /api/ternak/{id}`

Memperbarui data ternak.

**Parameter URL:** `id` = `regternak_id`

**Body (JSON) — semua opsional**
`kelamin`, `jenis_ternak_id`, `spesies_id`, `warna_id`, `tanduk_id`, `kecamatan`, `kelurahan`, `dusun`, `keterangan`

---

### 🔒 `POST /api/ternak/update_ternak/{id}`

Menandai ternak sebagai **keluar** (status_ternak = 1).

**Parameter URL:** `id` = `rfid_hewan`

**Response 200**

```json
{ "msg": "sukses" }
```

---

### 🔒 `DELETE /api/ternak/{id}`

Menghapus data ternak.

**Parameter URL:** `id` = `regternak_id`

---

## 2. Peternak

### `GET /api/peternak`

Daftar semua peternak (paginasi 10 per halaman).

---

### `GET /api/peternak/{id}`

Detail satu peternak beserta daftar ternaknya yang masih aktif.

**Parameter URL:** `id` = `peternak_id`

**Response 200**

```json
{
    "msg": "Data retrieved",
    "data": {
        "peternak_id": "PTR001",
        "nama_lengkap": "Budi Santoso",
        "...": "..."
    },
    "ternak": [
        {
            "regternak_id": "TRN001",
            "rfid_hewan": "RFID123",
            "jenis_ternak_id": "Sapi",
            "kelamin": "Jantan",
            "tgl_lahir": "2021-03-15",
            "kecamatan": "Komodo"
        }
    ]
}
```

---

### `GET /api/peternak/search/{keyword}`

Mencari peternak berdasarkan nama, ID, atau nomor kontak. Maks. 20 hasil.

---

### `GET /api/peternak/populasi/{tahun}`

Rekap populasi peternak per kecamatan.

**Parameter URL:** `tahun` = tahun spesifik atau `all`

**Response 200**

```json
{
    "msg": "Data retrieved",
    "tahun": "2024",
    "data": [
        {
            "kecamatan": "Komodo",
            "total_peternak": 50,
            "laki_laki": 35,
            "perempuan": 15,
            "punya_skt": 30,
            "tidak_punya_skt": 20
        }
    ]
}
```

---

### 🔒 `POST /api/peternak`

Menyimpan data peternak baru.

**Body (JSON)**
| Field | Wajib | Tipe | Keterangan |
|---|---|---|---|
| `peternak_id` | ✅ | string | ID unik peternak |
| `nama_lengkap` | ✅ | string (max 100) | |
| `kelamin` | ✅ | string | |
| `kontak` | ✅ | string (max 30) | Nomor HP |
| `kabupaten` | ❌ | string (max 100) | |
| `kecamatan` | ❌ | string (max 100) | |
| `kelurahan` | ❌ | string (max 100) | |
| `dusun` | ❌ | string (max 100) | |
| `pekerjaan` | ❌ | string (max 200) | |
| `alamat` | ❌ | string (max 200) | |
| `email` | ❌ | string email | |
| `umur` | ❌ | integer | |

**Response 201**

```json
{ "msg": "Data berhasil disimpan", "data": { ... } }
```

---

### 🔒 `PUT /api/peternak/{id}`

Memperbarui data peternak.

**Body (JSON) — semua opsional**
`nama_lengkap`, `kelamin`, `kontak`, `kabupaten`, `kecamatan`, `kelurahan`, `dusun`

---

### 🔒 `DELETE /api/peternak/{id}`

Menghapus data peternak.

---

## 3. Tanda Pusar

### `GET /api/tanda-pusar`

Daftar semua tanda pusar ternak (paginasi 10 per halaman).

---

### `GET /api/tanda-pusar/{regternak_id}`

Semua tanda pusar milik satu ekor ternak.

**Response 200**

```json
{
    "msg": "Data retrieved",
    "ternak": {
        "regternak_id": "TRN001",
        "rfid_hewan": "RFID123",
        "jenis_ternak_id": "Sapi",
        "kelamin": "Jantan"
    },
    "data": [
        {
            "id": 1,
            "pusar_id": "PSR01",
            "pusar": "Pusar Tunggal",
            "jml_pusar": 1,
            "foto_pusar": "pusar.jpg",
            "datetime": "2024-01-15 10:00:00"
        }
    ]
}
```

---

### `GET /api/tanda-pusar/search/{keyword}`

Mencari tanda pusar berdasarkan `regternak_id`, nama pusar, atau `pusar_id`. Maks. 20 hasil.

---

### 🔒 `POST /api/tanda-pusar`

Menyimpan tanda pusar baru untuk seekor ternak.

**Body (JSON)**
| Field | Wajib | Tipe | Keterangan |
|---|---|---|---|
| `regternak_id` | ✅ | string (max 30) | Harus ada di tbl_ternak |
| `pusar_id` | ✅ | string (max 6) | Harus ada di tbl_pusar |
| `pusar` | ✅ | string (max 100) | Nama/deskripsi pusar |
| `jml_pusar` | ✅ | integer ≥ 0 | Jumlah pusar |

---

### 🔒 `PUT /api/tanda-pusar/{id}`

Memperbarui tanda pusar berdasarkan `id` record.

**Body (JSON) — semua opsional:** `pusar_id`, `pusar`, `jml_pusar`

---

### 🔒 `DELETE /api/tanda-pusar/{id}`

Menghapus tanda pusar berdasarkan `id` record.

---

## 4. Tanda Telinga

### `GET /api/tanda-telinga`

Daftar semua tanda telinga ternak (paginasi 10 per halaman).

---

### `GET /api/tanda-telinga/{regternak_id}`

Tanda telinga satu ekor ternak. Setiap ternak hanya memiliki **1 record** tanda telinga.

**Response 200**

```json
{
    "msg": "Data retrieved",
    "ternak": {
        "regternak_id": "TRN001",
        "rfid_hewan": "RFID123",
        "jenis_ternak_id": "Sapi",
        "kelamin": "Jantan"
    },
    "data": {
        "id": 1,
        "id_kiri_1": "TLG01",
        "nm_kiri_1": "Anting Bulat",
        "id_kiri_2": null,
        "nm_kiri_2": null,
        "id_kiri_3": null,
        "nm_kiri_3": null,
        "id_kanan_1": "TLG02",
        "nm_kanan_1": "Anting Kotak",
        "id_kanan_2": null,
        "nm_kanan_2": null,
        "id_kanan_3": null,
        "nm_kanan_3": null
    }
}
```

---

### `GET /api/tanda-telinga/search/{keyword}`

Mencari tanda telinga berdasarkan `regternak_id` atau nama tanda. Maks. 20 hasil.

---

### 🔒 `POST /api/tanda-telinga`

Menyimpan tanda telinga untuk seekor ternak. Setiap `regternak_id` hanya boleh **satu kali**.

**Body (JSON)**
| Field | Wajib | Tipe | Keterangan |
|---|---|---|---|
| `regternak_id` | ✅ | string (max 30) | Unik, harus ada di tbl_ternak |
| `id_kiri_1` | ❌ | string (max 6) | ID jenis tanda telinga kiri slot 1 |
| `nm_kiri_1` | ❌ | string (max 100) | Nama tanda telinga kiri slot 1 |
| `id_kiri_2` | ❌ | string (max 6) | |
| `nm_kiri_2` | ❌ | string (max 100) | |
| `id_kiri_3` | ❌ | string (max 6) | |
| `nm_kiri_3` | ❌ | string (max 100) | |
| `id_kanan_1` | ❌ | string (max 6) | ID jenis tanda telinga kanan slot 1 |
| `nm_kanan_1` | ❌ | string (max 100) | Nama tanda telinga kanan slot 1 |
| `id_kanan_2` | ❌ | string (max 6) | |
| `nm_kanan_2` | ❌ | string (max 100) | |
| `id_kanan_3` | ❌ | string (max 6) | |
| `nm_kanan_3` | ❌ | string (max 100) | |

---

### 🔒 `PUT /api/tanda-telinga/{regternak_id}`

Memperbarui tanda telinga. Semua field tanda (`id_kiri_*`, `nm_kiri_*`, dst.) bersifat opsional.

---

### 🔒 `DELETE /api/tanda-telinga/{regternak_id}`

Menghapus tanda telinga seekor ternak.

---

## Referensi Nilai ID

Beberapa field menerima nilai ID yang mengacu pada tabel master di database. Berikut contoh nilai yang valid.

### `jenis_ternak_id`

| Nilai    |
| -------- |
| `Sapi`   |
| `Kerbau` |
| `Kuda`   |

### `status_id` — `tbl_status_ternak`

| status_id | Keterangan                      |
| --------- | ------------------------------- |
| `TS-001`  | Ternak Rakyat                   |
| ...       | lihat tabel `tbl_status_ternak` |

### `program_id` — `tbl_program_ternak`

| program_id | Nama Program                         |
| ---------- | ------------------------------------ |
| `PG-001`   | Pembibitan Kerbau Sumbawa Bersinergi |
| ...        | lihat tabel `tbl_program_ternak`     |

### `spesies_id` — `tbl_spesies`

| spesies_id | Spesies                   | Jenis |
| ---------- | ------------------------- | ----- |
| `SP-001`   | Sapi Sumbawa              | Sapi  |
| ...        | lihat tabel `tbl_spesies` |       |

### `warna_id` — `tbl_warna`

| warna_id | Warna                   |
| -------- | ----------------------- |
| `WR-001` | Merah                   |
| ...      | lihat tabel `tbl_warna` |

### `tanduk_id` — `tbl_tanduk`

| tanduk_id | Tanduk                   |
| --------- | ------------------------ |
| `TK-001`  | Nyangkung                |
| ...       | lihat tabel `tbl_tanduk` |

### `pola_id` — `tbl_pola`

| pola_id  | Pola                   |
| -------- | ---------------------- |
| `PL-001` | Intensif               |
| ...      | lihat tabel `tbl_pola` |

---

## Kode Respons HTTP

| Kode  | Keterangan                                                                   |
| ----- | ---------------------------------------------------------------------------- |
| `200` | Berhasil                                                                     |
| `201` | Data berhasil dibuat                                                         |
| `401` | Tidak terautentikasi — header `X-User-Id` / `X-Pass-Id` salah atau tidak ada |
| `404` | Data tidak ditemukan                                                         |
| `422` | Validasi gagal — cek field `errors` di respons                               |
| `400` | Gagal memproses permintaan                                                   |

---

## Contoh Request dengan cURL

**GET data ternak (public)**

```bash
curl -X GET https://{your-domain}/api/ternak
```

**POST simpan ternak baru (protected)**

```bash
curl -X POST https://{your-domain}/api/ternak \
  -H "Content-Type: application/json" \
  -H "X-User-Id: admin" \
  -H "X-Pass-Id: password123" \
  -d '{
    "peternak_id": "PTR001",
    "regternak_id": "TRN001",
    "jenis_ternak_id": "Sapi",
    "kelamin": "Jantan"
  }'
```

**PUT update peternak (protected)**

```bash
curl -X PUT https://{your-domain}/api/peternak/PTR001 \
  -H "Content-Type: application/json" \
  -H "X-User-Id: admin" \
  -H "X-Pass-Id: password123" \
  -d '{ "kontak": "089999999999" }'
```
