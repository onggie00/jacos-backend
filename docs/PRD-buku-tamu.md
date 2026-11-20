# PRD — Buku Tamu KB & TK

> Dokumen ini menjawab **APA** yang dibangun untuk fitur Buku Tamu KB & TK.
> Konteks produk umum → `PRD.md`. Struktur teknis modul/tabel → `Schema.md`.
> Desain UI admin (labs-ui) → `Design.md`. Kontrak API → `docs/API_CONTRACT.md` (akan dibuat terpisah saat implementasi).
>
> Form referensi (bertahap, langkah 1 "Data keluarga"):
> https://buku-tamu-labschool-kb-tk.bpslabschoolcibubur.chatgpt.site/

**Legenda penandaan:** ✅ = pasti (dari keputusan/konteks user atau repo), ⚠️ = asumsi (perlu dikonfirmasi).

## 0. Ringkasan & Status Versi

| Item | Nilai | Status |
|---|---|---|
| Fitur | Buku tamu publik KB & TK + manajemen tamu di admin JACOS | ✅ |
| Frontend tamu | Situs publik terpisah (Next.js), di luar repo JACOS | ✅ |
| Backend | REST API di admin JACOS (CI3 HMVC) + modul admin + tabel `buku_tamu` | ✅ |
| Database | `buku_tamu` (tabel baru — belum ada modul/tabel `buku_tamu` di repo, dicek grep) | ✅ |
| Runtime PHP | **PHP 7.4.33** (keputusan user, sesuai `AGENT.md` + biner Laragon `php-7.4.33-Win32-vc15-x64`). Catatan: XAMPP CLI di mesin ini 8.2.12 dan `composer.lock` memuat `phpspreadsheet 5.8` yang butuh ≥8.1 — **tidak dipakai** untuk fitur ini; lihat R-1 | ✅ (keputusan user) |
| Referensi form | Buku Tamu LabSchool KB-TK (chatgpt.site), form bertahap | ✅ |

## 1. Latar Belakang, Tujuan, Metrik Keberhasilan

**Latar belakang.** Minat calon siswa KB & TK saat ini dicatat manual (buku tamu fisik / chat WhatsApp) — mudah hilang, sulit dianalisis, tidak bisa ditindaklanjuti terstruktur oleh PSB. Data sumber informasi (dari mana orangtua tahu sekolah) juga tidak terekam konsisten.

**Tujuan.**
1. Orangtua calon siswa mendaftar sebagai tamu dan merencanakan kunjungan ke sekolah secara mandiri, online, dari HP.
2. PSB mendapat pipa data tunggal (database admin JACOS) untuk follow-up dan laporan.
3. Resepsionis/satpam tahu siapa yang diharapkan datang hari itu.

**Metrik keberhasilan** ⚠️ (target angka ditetapkan user):

| Metrik | Definisi |
|---|---|
| Tingkat penyelesaian form | % tamu yang menekan "kirim" dari yang mulai langkah 1 |
| Tamu terjadwal → hadir | % tamu status `terjadwal` yang berubah `hadir` |
| Kecepatan follow-up | Median waktu `baru` → `terjadwal` (dikejar PSB) |
| Distribusi sumber informasi | Tamu terisi per pilihan sumber informasi (laporan Excel) |
| Keluhan data | Jumlah entri ganda/sampah per bulan yang perlu dibersihkan admin |

## 2. Persona

| Persona | Deskripsi | Kebutuhan utama |
|---|---|---|
| **Orangtua tamu** | Orangtua/wali calon siswa KB (2–3 th) & TK (4–6 th), mayoritas dari HP | Form pendek, jelas, bisa isi sambil jalan; pilih jadwal kunjungan tanpa telepon |
| **Staf PSB** | Mengelola calon siswa baru | Lihat & filter daftar tamu, ubah status, follow-up via WhatsApp, export laporan |
| **Resepsionis / satpam** | Menerima tamu di gerbang | Daftar "tamu hari ini" sederhana; tandai tamu hadir |
| **Admin** | Pengelola sistem JACOS | Export Excel, perawatan data, melihat seluruh entri |

## 3. Ruang Lingkup

**In-scope (fase 1).**
1. Form buku tamu publik bertahap (frontend Next.js, terpisah) — langkah 1 "Data keluarga", dst.
2. REST API di admin JACOS: simpan entri tamu, validasi, rate-limit, proteksi spam.
3. Modul admin JACOS: daftar tamu, filter, ubah status, export Excel.
4. Tabel `buku_tamu` + migration (menunggu konfirmasi user sebelum dijalankan — aturan `AGENT.md`).

**Out-of-scope.**
- Login/registrasi akun untuk tamu (tamu anonim).
- Perubahan situs web utama sekolah, CRM eksternal, pembayaran.
- Notifikasi otomatis ke staf (di luar daftar fase 2).
- Frontend Next.js sendiri dibangun repo lain; PRD ini menetapkan kebutuhan & kontrak datanya saja.

**Fase 1 vs Fase 2.**

| Item | Fase |
|---|---|
| Form bertahap + simpan ke `buku_tamu` | 1 |
| Admin list/filter/status/export Excel | 1 |
| Konfirmasi WhatsApp otomatis via Bablas | 2 |
| QR check-in/check-out tamu | 2 |
| Kuota slot per sesi kunjungan | 2 |
| Mode kiosk (di sini = mode layar gerbang: input cepat + tandai hadir, tanpa navigasi admin) | 2 |
| i18n ID/EN (fase 1: Indonesia saja) | 2 |

## 4. User Flow

**4.1 Tamu (fase 1).**
1. Buka link buku tamu (dari sosial media / web / brosur — sumber tercatat dari parameter URL ⚠️).
2. Langkah 1 "Data keluarga": nama orangtua/wali, nama panggilan anak, usia anak, jenjang diminati, tahun ajaran.
3. Langkah 2 (ekstensi, opsional): no WhatsApp, email, topik yang ingin diketahui, pertanyaan lain, minat tour sekolah, (jika ya) tanggal & sesi kunjungan, jumlah peserta, anak ikut, sumber informasi, pesan, persetujuan penggunaan data.
4. Kirim → halaman terima kasih; nomor kunjungan ditampilkan (mis. `BT-20261120-001`) ⚠️ format.
5. Data tersimpan via REST API → `buku_tamu`, status awal `baru`.

**4.2 Admin (fase 1).**
1. Buka modul Buku Tamu di panel admin (menu grup PSB ⚠️).
2. Daftar tamu: filter status, jenjang, tanggal kunjungan, rentang tanggal dibuat, sumber informasi; cari nama/nomor kunjungan.
3. Ubah status (dropdown): `baru → terjadwal → hadir → selesai`, atau `batal` / `tidak_hadir`; wajib alasan batal (opsional ⚠️).
4. Detail tamu: seluruh isian form + riwayat perubahan status ⚠️ (audit log sederhana: kolom `status_changed_at`, `status_changed_by` — vs tabel log terpisah; fase 1 cukup kolom).
5. Export Excel sesuai §9.

## 5. Kebutuhan Fungsional

| ID | Kebutuhan | Status |
|---|---|---|
| FR-01 | Form publik bertahap, minimal 2 langkah (data keluarga; ekstensi opsional), dapat diselesaikan dari mobile | ✅ |
| FR-02 | Semua isian inti (§7) wajib; isian ekstensi opsional kecuali ditandai wajib | ✅ |
| FR-03 | Entri tersimpan sebagai 1 baris `buku_tamu` dengan nomor kunjungan unik | ✅ |
| FR-04 | Guest wajib mencentang persetujuan penggunaan data sebelum submit; submit tanpa setuju ditolak | ✅ |
| FR-05 | API menerima submit tamu: validasi §7, dedup ringan (sama `nama_orangtua` + `no_whatsapp` dalam 24 jam → 409) ⚠️ aturan dedup | ✅ / ⚠️ |
| FR-06 | Admin dapat melihat, mencari, dan memfilter daftar tamu (filter: status, jenjang, tahun ajaran, rentang tanggal, sumber informasi) | ✅ |
| FR-07 | Admin dapat mengubah status tamu sesuai transisi §8; transisi invalid ditolak | ✅ |
| FR-08 | Admin dapat export laporan Excel sesuai §9 (detail + ringkasan) | ✅ |
| FR-09 | Admin dapat melihat detail tamu (semua field + metadata waktu/aksi) | ✅ |
| FR-10 | Anti-spam publik: Cloudflare Turnstile, rate-limit per-IP, CSRF/same-origin, sanitasi semua input | ✅ (detail §6) |
| FR-11 | Semua respons API seragam `{"status": bool, "message": string, "data": mixed}` dan pakai kode 400/409/422/429 sesuai konvensi `docs/API_CONTRACT.md` | ✅ (mengikuti pola apicareer) |

## 6. Kebutuhan Non-Fungsional

**6.1 Keamanan.**
| Item | Kebutuhan | Status |
|---|---|---|
| Turnstile | Cloudflare Turnstile di langkah akhir form; server verifikasi token sebelum simpan | ✅ |
| Rate-limit | Per-IP: maks 5 submit sukses/jam, 20 percobaan total/jam → 429 | ⚠️ angka default |
| CSRF / origin | Origin frontend di-allowlist (pola CORS `docs/API_CONTRACT.md`); token state Turnstile mengikat origin ⚠️ alternatif: header token sekali-pakai dari endpoint GET | ⚠️ |
| Sanitasi | Semua input di-trim & di-xss-clean; query via Query Builder / binding — tanpa string concat | ✅ |
| Anti-enumerasi | Tidak ada endpoint publik yang membocorkan daftar tamu; nomor kunjungan tidak dapat ditebak dari respons error | ✅ |

**6.2 Privasi (data anak & orangtua).**
1. Data dikumpulkan sebatas keperluan PSB; tidak ada field sebab-pribadi anak di luar usia & nama panggilan.
2. Persetujuan wajib (FR-04); teks persetujuan menyebut data digunakan untuk keperluan penerimaan siswa baru.
3. Tampilkan/berikan mekanisme hapus data atas permintaan orangtua (fase 1: manual oleh admin ⚠️).
4. Export Excel dilarang berpindah keluar sistem tanpa persetujuan pimpinan ⚠️.
5. Endpoint admin terlindungi permission Aauth (baru: `bukutamu_view`, `bukutamu_update`, `bukutamu_export`) ⚠️ nama permission.

**6.3 Performa, aksesibilitas, mobile-first.**
1. Submit API < 1 detik pada koneksi 3G ⚠️ target.
2. Form frontend mobile-first, dapat dioperasikan satu tangan; label eksplisit, `aria-*` untuk error ⚠️ (detail di repo frontend).
3. Halaman admin tetap dapat dipakai di tablet resepsionis.

## 7. Aturan Validasi per Field

Tipe data di kolom "Tipe" mengacu ke DB (§0 tabel `buku_tamu`; spec kolom lengkap di migration, menunggu konfirmasi).

| # | Field | Wajib | Tipe / panjang | Aturan validasi |
|---|---|---|---|---|
| 1 | `nama_orangtua` | ✅ | string 100 | Huruf, min 3 char, trim |
| 2 | `nama_panggilan_anak` | ✅ | string 50 | Min 1 char, trim |
| 3 | `usia_anak` | ✅ | smallint | Bulat 0–7 tahun ⚠️ batas atas |
| 4 | `jenjang` | ✅ | enum | `KB` \| `TK_A` \| `TK_B` \| `MASIH_KONSULTASI` |
| 5 | `tahun_ajaran` | ✅ | enum | `2027_2028` \| `TAHUN_BERIKUTNYA` \| `BELUM_MENENTUKAN` |
| 6 | `no_whatsapp` | ⚠️ wajib bila ada (opsional) | string 20 | Format nomor Indonesia: normalisasi `+62…` / `08…` → simpan `62…`; valid via regex `^62[3-9]\d{7,11}$` |
| 7 | `email` | opsional | string 100 | Email valid bila diisi |
| 8 | `topik_diketahui` | opsional | text | Multi-pilih; opsi daftar tetap ⚠️ (opsi final dari user: mis. kurikulum, biaya, jadwal, fasilitas) |
| 9 | `pertanyaan_lain` | opsional | text 1000 | Free text |
| 10 | `ingin_tour` | opsional | enum | `ya` \| `tidak` (default kosong) |
| 11 | `tanggal_kunjungan` | wajib bila `ingin_tour = ya` | date | YYYY-MM-DD; tidak boleh masa lampau; hari operasional ⚠️ |
| 12 | `sesi_kunjungan` | wajib bila `ingin_tour = ya` | enum | `PAGI` \| `SIANG` ⚠️ daftar sesi |
| 13 | `jumlah_peserta` | wajib bila tour `ya` | smallint | 1–10 |
| 14 | `anak_ikut` | wajib bila tour `ya` | enum | `ya` \| `tidak` |
| 15 | `sumber_informasi` | opsional (disarankan wajib ⚠️) | enum | `SOSIAL_MEDIA` \| `WEBSITE` \| `POMG` \| `BROSUR` \| `IKLAN` \| `GOOGLE` \| `LAINNYA` |
| 16 | `sumber_informasi_lain` | wajib bila #15 = `LAINNYA` | string 100 | |
| 17 | `pesan` | opsional | text 1000 | |
| 18 | `setuju_data` | ✅ | bool | Wajib `true` (FR-04) |
| 19 | `turnstile_token` | ✅ (API) | string | Verified server-side |

## 8. Status Tamu & Transisi

Status: `baru`, `terjadwal`, `hadir`, `selesai`, `batal`, `tidak_hadir`.

```
baru ──> terjadwal ──> hadir ──> selesai
 │           │           │
 └─> batal   └─> batal   └─> tidak_hadir
```

| Dari | Ke | Siapa | Syarat |
|---|---|---|---|
| `baru` | `terjadwal` | PSB/admin | — |
| `terjadwal` | `hadir` | Resepsionis/satpam/admin | Tamu tiba |
| `hadir` | `selesai` | Admin/resepsionis | Kunjungan selesai |
| `baru`/`terjadwal` | `batal` | Admin | Alasan dicatat ⚠️ |
| `terjadwal` | `tidak_hadir` | Admin | Melewati tanggal kunjungan tanpa hadir (manual fase 1) |
| `hadir` | `terjadwal` | Admin | Koreksi salah tandai ⚠️ |

Aturan: `selesai`, `batal`, `tidak_hadir` = terminal (tidak bisa diubah kecuali koreksi admin ⚠️). Semua perubahan tercatat (`status_changed_at`, `status_changed_by`).

## 9. Spesifikasi Laporan Excel

Export memakai library **PHPExcel** yang sudah ter-bundel di repo (`application/libraries/Excel/PHPExcel`), pola yang sama dengan modul existing (contoh: `modules/dashboard_psb/controllers/backend/Dashboard_psb.php:306` — `$this->load->library('Excel/PHPExcel')`). Tidak menambah dependency baru; tidak memakai `phpoffice/phpspreadsheet` (butuh PHP ≥8.1, runtime 7.4).

| Item | Ketentuan | Status |
|---|---|---|
| File | 1 workbook, 2 sheet: `Ringkasan` + `Detail` | ✅ |
| Filter export | Status, jenjang, tahun ajaran, rentang tanggal dibuat, rentang tanggal kunjungan, sumber informasi | ✅ |
| Kolom Detail | nomor_kunjungan, tanggal_dibuat, nama_orangtua, nama_panggilan_anak, usia_anak, jenjang, tahun_ajaran, no_whatsapp, email, topik, ingin_tour, tanggal_kunjungan, sesi, jumlah_peserta, anak_ikut, sumber_informasi, pesan, status, terakhir_diubah | ✅ |
| Sheet Ringkasan | Total per status; total per jenjang; total per sumber informasi; total per bulan | ✅ |
| Nama file | `buku-tamu-YYYYMMDD-HHMM.xlsx` | ⚠️ |
| Akses | Permission `bukutamu_export`; file hasil testing disimpan `Berkas_sample/file_test_tmp/` (aturan `AGENT.md`) | ✅ |

## 10. Risiko, Asumsi, Pertanyaan Terbuka

**Asumsi terkonfirmasi (2026-11-20, halaman admin).**
Kartu dashboard "Perlu Follow-up" = jumlah tamu berstatus `baru` (belum ditindak PSB); kartu linkable ke daftar tamu terfilter `status=baru`.

**Risiko.**
| # | Risiko | Mitigasi |
|---|---|---|
| R-1 | Versi PHP 7.4 tetapi `composer.lock` berisi paket butuh ≥8.1 (`phpspreadsheet 5.8`) — vendor drift; kode lama 200+ modul ditulis gaya 5.2 | Runtime tetap 7.4.33; semua kode baru PHP 7.4-safe (`array()`, tanpa arrow fn); export pakai PHPExcel bundel, bukan vendor/phpoffice; jangan jalankan `composer install` tanpa konfirmasi |
| R-2 | Spam bot di form publik | Turnstile + rate-limit (FR-10) |
| R-3 | Duplikat entri (orangtua submit 2×) | Dedup FR-05 + fitur merge manual admin ⚠️ (fase 2) |
| R-4 | Prakondisi CORS/preflight seperti kasus apicareer (`OPTIONS` masih `*`) | Ikuti catatan deviasi di `docs/API_CONTRACT.md`; uji curl sebelum rilis |
| R-5 | Tanggal/sesi kunjungan tabrakan (terlalu banyak tamu per sesi) | Fase 1 manual; fase 2 kuota slot |

**Asumsi.** (⚠️ semua perlu dikonfirmasi)
1. Tabel baru `buku_tamu`, tidak menambah kolom ke tabel existing; migration ditampilkan dulu untuk konfirmasi user.
2. Modul admin ditaruh di grup menu PSB.
3. Opsi `topik_diketahui`, daftar sesi, dan batas usia anak belum final.
4. Frontend Next.js (repo terpisah) memanggil API JACOS; CORS allowlist memuat domain frontend tersebut.
5. Tidak ada notifikasi otomatis fase 1; PSB memantau dari admin.

**Pertanyaan terbuka.**
1. ~~Versi PHP final~~ — **diputuskan: PHP 7.4.33** (keputusan user). Catatan drift `composer.lock` ditangani sebagai R-1.
2. Nomor WhatsApp tamu: wajib atau opsional? (dampak besar ke follow-up PSB).
3. Format & prefix nomor kunjungan (`BT-YYYYMMDD-XXX`?).
4. Daftar opsi final `topik_diketahui` & `sesi_kunjungan`.
5. Domain frontend (untuk CORS allowlist) & ketersediaan Cloudflare Turnstile site key.
6. Teks persetujuan penggunaan data (butuh draft dari pihak sekolah).

## 11. Acceptance Criteria

| ID | Fitur | Kriteria |
|---|---|---|
| AC-1 | Form bertahap | Tamu dapat menyelesaikan langkah 1–2 dari HP; submit tanpa persetujuan data ditolak dengan pesan jelas |
| AC-2 | Validasi | Setiap field diverifikasi sesuai §7; no HP `0812…` dan `+62…` keduanya diterima dan tersimpan `62…` |
| AC-3 | API | Submit valid → 201 + nomor kunjungan; field invalid → 422; tanpa Turnstile → ditolak; rate-limit → 429; respons seragam format `{"status","message","data"}` |
| AC-4 | Anti-spam | 6 submit/jam dari 1 IP → submit ke-6 gagal (429); submit tanpa token Turnstile valid → 422 |
| AC-5 | Dedup | Dua submit sama nama + WA dalam 24 jam → entri ke-2 ditolak 409 |
| AC-6 | Admin list | Filter status/jenjang/tanggal/sumber berfungsi; pencarian nama & nomor kunjungan menemukan entri |
| AC-7 | Transisi status | Hanya transisi legal §8 yang berhasil; transisi invalid ditolak dengan pesan; perubahan tercatat (waktu + user) |
| AC-8 | Export Excel | File terunduh dengan 2 sheet; kolom Detail sesuai §9; Ringkasan jumlah = Detail; filter mengikuti pilihan admin |
| AC-9 | Hak akses | User tanpa permission `bukutamu_*` tidak dapat mengakses modul/API admin |
| AC-10 | Non-regresi | `php -l` lolos untuk semua file baru/terubah; endpoint existing tidak terpengaruh; CORS sesuai allowlist |

---
*PRD Buku Tamu KB & TK · fase: draft untuk konfirmasi · sumber: konteks user + verifikasi repo (grep `buku_tamu` = kosong; export via `application/libraries/Excel/PHPExcel` bundel). Versi PHP: keputusan user = **7.4.33**.*
