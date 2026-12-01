# JACOS API Web Collection — Cakupan & Catatan KB-TK

**Cakupan collection ini: endpoint `/apiweb/*` — semuanya seputar Website PSB**
(pendaftaran publik, informasi PSB, ketentuan, cek status/pengumuman, cetak PDF).
Mobile App memakai collection terpisah: `Jacos API Collection/` (`/apiapp/*`).

## Folder KB-TK (baru)

| Folder | Isi |
|---|---|
| `API WEB/PSB KB-TK/` | 6 request: Pendaftaran KB/TK Publik (VA BNI kode 11/12, validasi usia tingkatan), Cek Data, Cek Pengumuman Kelulusan, Cek Email, Cek Syarat Tanggal Lahir |
| `API WEB/Migrasi BNI SD (Kanal Website)/` | 4 request: pendaftaran SD & mutasi versi kanal website — flag `bank_psb_sd`/`bank_mutasi_sd` (default BRI). Versi kanal Mobile App ada di collection "Jacos API Collection" folder `KB-TK/7. Migrasi BNI SD` |

## Environment

Request KB-TK memakai `{{base_url_prod}}` (konsisten folder lain) dan `{{api_key}}`.
Isi nilai di environment collection ini — placeholder saja, jangan commit nilai asli.

## Pilihan Bank Pembayaran (fitur baru — BNI / BRI / BSI)

Request pendaftaran (`01 - Pendaftaran KB Publik`, `02 - Pendaftaran TK Publik`,
`Pendaftaran KB (Kanal Website)`, `Pendaftaran SD (Kanal Website)`) menerima field
**`bank`** (opsional, kosong → default `BNI`, kompatibel versi lama). Daftar bank
aktif dari app API `GET /apiapp/spp/get_bank` (img_bank + warna_bank utk dropdown).

- **BNI** → VA dibuat otomatis (jalur lama).
- **Bank lain** (BRI/BSI) → tagihan dibuat **tanpa VA** (transfer manual) selama
  integrasi VA bank tsb belum aktif; `va_number` di response transaksi kosong.
- Konfigurasi bank kosong di `pengaturan_akun` → bank disembunyikan dari `get_bank`
  (kredensial BSI: `bsi_client_id`, `bsi_secret_key`, `bsi_api_prod_url`, `bsi_prefix` —
  placeholder, integrasi menunggu dok API BSI).

## Catatan KB/TK

- `sekolah_asal` OPSIONAL untuk pendaftaran KB/TK (beda dari SD).
- `id_tingkatan` wajib (id dari tabel `tingkatan_kb`/`tingkatan_tk`) — validasi usia server-side.
- Setelah pendaftaran: VA BNI otomatis (LI-KB-/LI-TK-); webhook pembayaran
  `payment_notification` ada di collection "Jacos API Collection" (endpoint apiapp).
