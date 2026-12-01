# Jacos API Collection — Cara Pakai & Catatan Tes Manual

**Cakupan collection ini: endpoint `/apiapp/*` (Mobile App & webhook bank) + request admin panel `/administrator/*`.**

Endpoint kanal **Website PSB (`/apiweb/*`)** ada di collection terpisah:
**`jacos API Web Collection/`** (pendaftaran publik KB/TK, cek status/pengumuman,
versi website migrasi BNI SD — folder `API WEB/PSB KB-TK` dan
`API WEB/Migrasi BNI SD (Kanal Website)`).

## 1. Import & Setup

1. Bruno → **Import Collection** → pilih folder `Berkas_sample/Jacos API Collection/`.
2. Pilih environment:
   - **Local Laragon (KB-TK)** — `base_url = http://jacos.test:8080`
   - **Staging KB-TK (TEMPLATE)** — isi `base_url` manual
3. Isi variable environment (semua **placeholder, jangan commit nilai asli**):
   | Variable | Cara mendapatkan |
   |---|---|
   | `api_key` | Nilai header `x-api-key` untuk endpoint `/apiapp/*` (lihat `environments/Labschool Cibubur.yml`) |
   | `api_token` | Nilai header `x-token` (login V2 role terkait). Fase 7: mayoritas request `/apiapp/*` sudah menyertakan `x-token: {{api_token}}`; token expired → 401 / response Indonesia tergantung endpoint |
   | `admin_email` / `admin_password` | Kredensial admin — untuk endpoint `POST /login_with_password` |
   | `admin_cookie` | ALTERNATIF: cookie session admin dari browser (DevTools → Cookies). Lebih praktis: pakai request **Login Admin** — Bruno menyimpan cookie otomatis |
   | `bni_client_id` | DB `pengaturan_akun` name_setting=`bni_client_id` (local/staging saja) |
   | `bni_client_id_spp` | `pengaturan_akun` name_setting=`bni_client_id_spp` |

> Login app role (siswa/ortu/guru/pegawai/pimpinan) ada 2 jalur:
> `Login V2` = SSO (tanpa password), `Login Password` = verifikasi password
> (`/apiapp/{role}/login_password`, field `email_office` untuk siswa,
> `email` untuk lainnya; password kosong di DB → default `JACOS25`).

> Auth admin **bukan API key** — endpoint `/administrator/*` cek PHP session +
> permission Aauth. Cara termudah: jalankan request **Login Admin
> (`General/Login Admin (login_with_password).yml`)** — cookie session tersimpan
> otomatis di cookie jar Bruno untuk domain ini.

## 2. Alur Tes KB/TK (endpoint terkait)

Pendaftaran publik KB/TK lewat **Website PSB** — request ada di collection
`jacos API Web Collection` (`API WEB/PSB KB-TK`). Setelah pendaftaran (transaksi
`LI-KB-...`/`LI-TK-...`, VA BNI kode 11/12), lanjutkan di sini:

- **Webhook pembayaran PSB** — `POST /apiapp/payment_notification` (payload BniEnc,
  lihat §4) → generate `no_peserta` (unit KB=51, TK=52), transaksi lunas.
- Siswa diaktifkan staff via admin panel → masuk `siswa_kb/tk_aktif`.
- SPP: `POST /apiapp/spp/generate_all_tagihan` (jenjang kb/tk) →
  `POST /apiapp/spp/create_tagihan` (VA SPP kode KB=80, TK=81, client
  `bni_client_id_spp`) → webhook `POST /apiapp/payment_notification_spp`.

### Pilihan Bank Pembayaran (fitur baru — BNI / BRI / BSI)

Endpoint yang menerima field **`bank`** (opsional, kosong → default `BNI`, kompatibel
versi lama; daftar bank aktif dari `GET /apiapp/spp/get_bank`):

| Endpoint | Body |
|---|---|
| `POST /apiapp/siswa/pendaftaran_sd` · `pendaftaran_smp` | `bank` (menggantikan `nama_bank` lama) |
| `POST /apiapp/spp/create_tagihan_noslip` (+ `_admin`) | `bank` (fallback: `nama_bank` transaksi pertama) |
| `POST /apiapp/tagihan_lain/generate_tagihan` | `bank` (fallback: `tipe_bank` konfigurasi tagihan) |

Aturan: **BNI** → VA dibuat otomatis (jalur lama); **bank lain** (BRI/BSI, tergantung
konfigurasi aktif) → tagihan dibuat **tanpa VA** (transfer manual) sampai integrasi
VA bank tsb aktif; konfigurasi bank kosong di `pengaturan_akun` → bank disembunyikan
dari `get_bank`. Kredensial BSI: `bsi_client_id`, `bsi_secret_key`, `bsi_api_prod_url`,
`bsi_prefix` (placeholder, integrasi menunggu dok API BSI). Logo/warna bank di slip
& kwitansi diambil dinamis dari tabel bank (default JACOS `#2E3192`).

> Legacy `POST /apiapp/spp/create_tagihan_sd_noslip` (SPP SD BRIVA-close) TIDAK
> menerima field `bank` — masih jalur BRI lama.

## 3. Switch Flag Migrasi BNI SD (per alur, di `pengaturan_akun`)

| Name setting | Alur | Value |
|---|---|---|
| `bank_psb_sd` | Pendaftaran SD — KEDUA kanal (`apiapp/siswa/pendaftaran_sd` + `apiweb/psb/pendaftaran_sd`) | `BRI` (default) / `BNI` |
| `bank_mutasi_sd` | Pendaftaran mutasi SD — KEDUA kanal | `BRI` (default) / `BNI` |
| `bank_daftar_ulang_sd` | Daftar ulang SD (`status_daftar_ulang_sd/edit_save`, `update_status_new`, `update_expired_va`) | `BRI` (default) / `BNI` |

```sql
-- contoh switch alur PSB SD ke BNI (lokal/staging saja):
UPDATE pengaturan_akun SET value='BNI' WHERE name_setting='bank_psb_sd';
-- rollback:
UPDATE pengaturan_akun SET value='BRI' WHERE name_setting='bank_psb_sd';
```

**WAJIB testing staging dgn dummy data sebelum switch flag di production**
(alur pendaftaran publik SD = production-facing, dua kanal).

## 4. Generate Payload BNI (webhook PSB & SPP)

Field `data` pada webhook = hasil **BniEnc::encrypt** (library `application/libraries/BniEnc.php`).
Generate via PHP CLI (Laragon), dari root project:

```bash
# Webhook PSB KB (kredensial utama): bni_client_id + bni_secret_key
php -r "
require 'application/libraries/BniEnc.php';
\$client_id = '<bni_client_id>';     // pengaturan_akun
\$secret    = '<bni_secret_key>';    // pengaturan_akun
\$payload = array(
  'payment_ntb' => 'TESTNTB001',
  'trx_id'      => 'LI-KB-20270101-1'   // no_transaksi siswa KB (LI-TK-... utk TK)
);
\$enc = BniEnc::encrypt(\$payload, \$client_id, \$secret);
echo json_encode(array('client_id' => \$client_id, 'data' => \$enc));
"
```

```bash
# Webhook SPP KB (kredensial SPP): bni_client_id_spp + bni_secret_key_spp
php -r "
require 'application/libraries/BniEnc.php';
\$client_id = '<bni_client_id_spp>';
\$secret    = '<bni_secret_key_spp>';
\$payload = array(
  'payment_ntb' => 'TESTNTB002',
  'trx_id'      => 'SP-011226-KB-9880019927800001'  // kode_tagihan dari Create Tagihan
);
\$enc = BniEnc::encrypt(\$payload, \$client_id, \$secret);
echo json_encode(array('client_id' => \$client_id, 'data' => \$enc));
"
```

Copy output JSON ke body request webhook. Alternatif: simulasi via portal flagging
BNI dev (`apibeta.bni-ecollection.com`).

Kode VA yang berlaku: PSB KB=**11**, TK=**12** (client utama) · SPP KB=**80**,
TK=**81** (client SPP) · unit no_peserta PSB: KB=**51**, TK=**52**.

## 5. Reset Data Test (lokal)

```sql
-- PSB KB/TK
DELETE FROM transaksi WHERE no_transaksi LIKE 'LI-KB-%' OR no_transaksi LIKE 'LI-TK-%';
DELETE FROM siswa_kb; DELETE FROM siswa_tk;
-- Siswa aktif
DELETE FROM siswa_kb_aktif; DELETE FROM siswa_tk_aktif;
-- SPP
DELETE FROM transaksi_spp WHERE no_transaksi LIKE 'LISPP-KB-%' OR no_transaksi LIKE 'LISPP-TK-%';
DELETE FROM spp_kb; DELETE FROM spp_tk;
-- Log webhook test
DELETE FROM bni_res WHERE created_at > CURDATE();
DELETE FROM payment_response_bni WHERE created_at > CURDATE();
```

## 6. Keamanan

- Semua nilai kredensial/token = **placeholder** di environment & request.
  Jangan commit nilai asli ke file mana pun di folder ini.
- `admin_cookie` berubah tiap login — treat seperti password.
- Kredensial BNI test: pakai kredensial local/staging dari `pengaturan_akun`,
  bukan production.
- Endpoint `/login_with_password`: bisa dimatikan di production via
  `pengaturan_akun` name_setting=`login_with_password_enabled` value=`0`.
