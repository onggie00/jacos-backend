# API REST Buku Tamu — Jacos

Endpoints publik + admin modul buku tamu (PRD: `docs/PRD-buku-tamu.md`).
Semua respons seragam: `{"status":bool,"message":string,"data":mixed}`.
Base URL lokal: `http://jacos.test:8080`.

## Endpoint publik (tanpa auth)

### POST /apibukutamu/guest/submit
Body JSON. Field wajib: `nama_orangtua` (3–150), `nama_panggilan_anak` (1–100),
`usia_anak_tahun` (0–7), `jenjang_minat` (KB|TK_A|TK_B|KONSULTASI), `tahun_ajaran`
(`2027/2028`|`TAHUN_BERIKUTNYA`|`BELUM_MENENTUKAN`), `setuju_data` (true).
Opsional: `usia_anak_bulan` (0–11), `no_whatsapp` (dinormalisasi `62…`), `email`,
`topik_ditanyakan` (array, max 10), `pertanyaan_lain` (max 1000), `sumber_info`
(+ `sumber_info_lainnya` wajib bila LAINNYA), `pesan`.
Bila `ingin_tour` = 1/ya: wajib `tanggal_kunjungan` (>= hari ini), `sesi_kunjungan`
(PAGI|SIANG), `jumlah_peserta` (1–10), `anak_ikut` (0/1). Anti-spam: honeypot field
`website` (harus kosong), Turnstile `turnstile_token`, rate limit 5 sukses/jam +
20 percobaan/jam per IP, dedup nama+WA dalam 24 jam.
- 201 → `data.kode_tiket` format `BT-YYYYMMDD-XXX`
- 409 dedup, 422 validasi/turnstile, 429 rate limit

### GET /apibukutamu/guest/options
Daftar opsi valid: jenjang_minat, tahun_ajaran, topik, sesi, sumber_info.

## Endpoint admin (session cookie panel; perm Aauth)

Semua di prefix `/apibukutamu/admin` — controller `Bukutamu_admin.php`
(class `Admin` sudah terpakai core `My_Controller.php:456`, maka nama class dibedakan;
route `application/config/routes.php:174-176` menjaga URL tetap `/apibukutamu/admin/...`).

| Method | URL | Perm | Fungsi |
|---|---|---|---|
| GET | `/admin/index` | bukutamu_view | list + filter + pagination + sort |
| GET | `/admin/detail/{id}` | bukutamu_view | detail penuh |
| PUT | `/admin/status/{id}` | bukutamu_update | ubah status (transisi §8 PRD; invalid → 409) |
| PUT | `/admin/catatan/{id}` | bukutamu_update | catatan_admin (max 2000) |
| POST | `/admin/checkin` | bukutamu_update | body `kode_tiket`; hanya dari `terjadwal` → 409 |
| POST | `/admin/checkout` | bukutamu_update | body `kode_tiket`; hanya dari `hadir` → 409 |
| DELETE | `/admin/detail/{id}` | bukutamu_update | soft delete |
| GET | `/admin/stats` | bukutamu_view | hari_ini, mendatang, bulan_ini, per_jenjang |
| GET | `/admin/export` | bukutamu_export | xlsx 2 sheet (Ringkasan + Detail), filter sama dengan index |

Transisi status legal: `baru→terjadwal|batal`; `terjadwal→hadir|batal|tidak_hadir`;
`hadir→selesai|terjadwal`; `selesai/batal/tidak_hadir` terminal.

## Contoh curl

```bash
# login admin (simpan cookie)
curl -c /tmp/ck.txt -d "email=ADMIN_EMAIL&password=PASSWORD" http://jacos.test:8080/login_with_password

# --- publik ---
curl -H "Content-Type: application/json" -H "Origin: http://localhost:3000" \
  -d '{"nama_orangtua":"Budi","nama_panggilan_anak":"Ani","usia_anak_tahun":5,"jenjang_minat":"TK_B","tahun_ajaran":"2027/2028","no_whatsapp":"081234567890","setuju_data":true,"turnstile_token":"x"}' \
  http://jacos.test:8080/apibukutamu/guest/submit
# → 201 {"status":true,"data":{"kode_tiket":"BT-...","no_whatsapp":"6281234567890",...}}

curl http://jacos.test:8080/apibukutamu/guest/options

# --- admin ---
curl -b /tmp/ck.txt http://jacos.test:8080/apibukutamu/admin/index?per_page=20
curl -b /tmp/ck.txt http://jacos.test:8080/apibukutamu/admin/detail/1
curl -b /tmp/ck.txt -X PUT -H "Content-Type: application/json" \
  -d '{"status":"terjadwal"}' http://jacos.test:8080/apibukutamu/admin/status/1
curl -b /tmp/ck.txt -X PUT -H "Content-Type: application/json" \
  -d '{"status":"selesai"}' http://jacos.test:8080/apibukutamu/admin/status/1   # 409 bila transisi illegal
curl -b /tmp/ck.txt -X PUT -H "Content-Type: application/json" \
  -d '{"catatan_admin":"catatan"}' http://jacos.test:8080/apibukutamu/admin/catatan/1
curl -b /tmp/ck.txt -X POST -H "Content-Type: application/json" \
  -d '{"kode_tiket":"BT-20261120-688"}' http://jacos.test:8080/apibukutamu/admin/checkin
curl -b /tmp/ck.txt http://jacos.test:8080/apibukutamu/admin/stats
curl -b /tmp/ck.txt -o export.xlsx "http://jacos.test:8080/apibukutamu/admin/export?jenjang_minat=TK_B"
curl -b /tmp/ck.txt -X DELETE http://jacos.test:8080/apibukutamu/admin/detail/1

# tanpa login → 401 {"status":false,"message":"Belum login.","data":null}
curl http://jacos.test:8080/apibukutamu/admin/index
```

## File

- `application/libraries/Bukutamu_base.php` — base (respons, CORS allowlist, rate limit,
  validasi, dedup, kode_tiket, Turnstile, honeypot hook fase-2 `_post_submit_hook()`)
- `application/config/bukutamu.php` — origins, rate limit, dedup window, Turnstile secret
- `Guest.php` — endpoint publik
- `Bukutamu_admin.php` — endpoint admin + export PHPExcel
- Migrasi: `database/migrations/015_buku_tamu.sql`, `016_bukutamu_api.sql`

## Sebelum produksi

1. `$config['bukutamu_turnstile_secret']` — ganti dummy key.
2. `$config['bukutamu_allowed_origins']` — isi domain frontend asli.
3. Verifikasi PHP produksi = 7.4.33 (export PHPExcel bundel tidak jalan di 8.1+).
