# SIJINAK API Documentation

Base URL: `https://yourdomain.com/api`

## Authentication
Protected endpoints require headers:

- `X-User-Id`: value from `tbl_user.user_id`
- `X-Pass-Id`: plain text password, verified with `sha1()` against `tbl_user.pass_id`

Example `tbl_user` values:

| Field | Example |
|---|---|
| `user_id` | `admin.sijinak@gmail.com` |
| `pass_id` | `sha1(password_plaintext)` |
| `nama_lengkap` | `Administrator` |

---

## Reference IDs

These are the related ID columns used by the API and their reference tables.

| Column | Reference Table | Reference Field |
|---|---|---|
| `tbl_peternak.peternak_id` | `tbl_peternak` | `peternak_id` |
| `tbl_peternak.pekerjaan` | `tbl_pekerjaan` | `pekerjaan` |
| `tbl_peternak.kabupaten` | `tbl_kab` | `kab_id` |
| `tbl_peternak.kecamatan` | `tbl_kec` | `kec_id` |
| `tbl_peternak.kelurahan` | `tbl_kel` | `kel_id` |
| `tbl_ternak.peternak_id` | `tbl_peternak` | `peternak_id` |
| `tbl_ternak.status_id` | `tbl_status_ternak` | `status_id` |
| `tbl_ternak.program_id` | `tbl_program_ternak` | `program_id` |
| `tbl_ternak.jenis_ternak_id` | `tbl_jenis_ternak` | `jenis_ternak_id` |
| `tbl_ternak.spesies_id` | `tbl_spesies` | `spesies_id` |
| `tbl_ternak.warna_id` | `tbl_warna` | `warna_id` |
| `tbl_ternak.tanduk_id` | `tbl_tanduk` | `tanduk_id` |
| `tbl_ternak.fungsi_id` | `tbl_fungsi` | `fungsi_id` |
| `tbl_ternak.pola_id` | `tbl_pola` | `pola_id` |
| `tbl_ternak.kabupaten` | `tbl_kab` | `kab_id` |
| `tbl_ternak.kecamatan` | `tbl_kec` | `kec_id` |
| `tbl_ternak.kelurahan` | `tbl_kel` | `kel_id` |
| `tbl_tanda_pusar.regternak_id` | `tbl_ternak` | `regternak_id` |
| `tbl_tanda_pusar.pusar_id` | `tbl_pusar` | `pusar_id` |
| `tbl_tanda_telinga.regternak_id` | `tbl_ternak` | `regternak_id` |

### Example reference values

| Table | ID | Example value |
|---|---|---|
| `tbl_kab` | `kab_id` | `Sumbawa` |
| `tbl_kec` | `kec_id` | `Rhee` |
| `tbl_kel` | `kel_id` | `Uma Beringin` |
| `tbl_pekerjaan` | `pekerjaan_id` | `PJ-001` |
| `tbl_status_ternak` | `status_id` | `TS-001` |
| `tbl_program_ternak` | `program_id` | `PG-001` |
| `tbl_jenis_ternak` | `jenis_ternak_id` | `Sapi` |
| `tbl_spesies` | `spesies_id` | `SP-001` |
| `tbl_warna` | `warna_id` | `WR-001` |
| `tbl_tanduk` | `tanduk_id` | `TK-001` |
| `tbl_pola` | `pola_id` | `PL-001` |
| `tbl_pusar` | `pusar_id` | `PR-001` |

---

## Peternak API

### GET `/api/peternak`
List peternak with pagination.

### GET `/api/peternak/{peternak_id}`
Detail peternak and active ternak.

### GET `/api/peternak/search/{keyword}`
Search by `nama_lengkap`, `peternak_id`, or `kontak`.

### GET `/api/peternak/populasi/{tahun}`
Population statistics by district (`kecamatan`). Use `all` for all years.

### POST `/api/peternak`  
Protected.

Required fields:
- `peternak_id`
- `nama_lengkap`
- `kelamin`
- `kontak`

### PUT `/api/peternak/{peternak_id}`  
Protected.

### DELETE `/api/peternak/{peternak_id}`  
Protected.

---

## Ternak API

### GET `/api/ternak`
List ternak with peternak join.

### GET `/api/ternak/row_ternak/{regternak_id}`
Detail ternak with `tbl_warna` and `tbl_spesies`.

### GET `/api/ternak/get_ternak/{string}`
Search active ternak by `regternak_id`.

### GET `/api/ternak/get_ternak2/{string}`
Search all ternak by `regternak_id`.

### GET `/api/ternak/populasi/{tahun}`
Population statistics by `kecamatan`, grouped by jenis ternak and kelamin.

### POST `/api/ternak/update_ternak/{rfid_hewan}`  
Protected.
Marks ternak as keluar.

### POST `/api/ternak`  
Protected.

Required fields:
- `peternak_id`
- `regternak_id`
- `jenis_ternak_id`
- `kelamin`

### PUT `/api/ternak/{regternak_id}`  
Protected.

### DELETE `/api/ternak/{regternak_id}`  
Protected.

---

## Tanda Pusar API

### GET `/api/tanda-pusar`
List all tanda pusar with joins to `tbl_ternak` and `tbl_pusar`.

### GET `/api/tanda-pusar/{regternak_id}`
Detail all pusar data for one ternak.

### GET `/api/tanda-pusar/search/{keyword}`
Search by `regternak_id`, `pusar`, or `pusar_id`.

### POST `/api/tanda-pusar`  
Protected.

Required fields:
- `regternak_id` → references `tbl_ternak.regternak_id`
- `pusar_id` → references `tbl_pusar.pusar_id`
- `pusar`
- `jml_pusar`

### PUT `/api/tanda-pusar/{id}`  
Protected.

### DELETE `/api/tanda-pusar/{id}`  
Protected.

### Example payload

```json
{
  "regternak_id": "52041218175",
  "pusar_id": "PR-001",
  "pusar": "Tata",
  "jml_pusar": 1
}
```

---

## Tanda Telinga API

### GET `/api/tanda-telinga`
List all tanda telinga with ternak join.

### GET `/api/tanda-telinga/{regternak_id}`
Detail tanda telinga for one ternak.

### GET `/api/tanda-telinga/search/{keyword}`
Search by `regternak_id` or telinga labels.

### POST `/api/tanda-telinga`  
Protected.

Required fields:
- `regternak_id` → references `tbl_ternak.regternak_id`
- `id_kiri_1`, `nm_kiri_1`
- `id_kiri_2`, `nm_kiri_2`
- `id_kiri_3`, `nm_kiri_3`
- `id_kanan_1`, `nm_kanan_1`
- `id_kanan_2`, `nm_kanan_2`
- `id_kanan_3`, `nm_kanan_3`

### PUT `/api/tanda-telinga/{regternak_id}`  
Protected.

### DELETE `/api/tanda-telinga/{regternak_id}`  
Protected.

### Example payload

```json
{
  "regternak_id": "52042400002",
  "id_kanan_1": "GA-017",
  "nm_kanan_1": "Potong Ujung"
}
```

---

## Notes

- `tbl_tanda_pusar` uses `id` for update and delete because one ternak may have multiple pusar records.
- `tbl_tanda_telinga` uses `regternak_id` for update and delete because it is treated as one record per ternak.
- For protected endpoints, send the auth headers in every request.
- Fields such as `ip`, `host`, `datetime`, and `user_akses` are filled by the API.
