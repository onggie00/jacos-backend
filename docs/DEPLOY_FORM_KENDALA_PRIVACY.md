# Deploy: Halaman Publik Privacy Policy + Form Kendala JACOS Hub

Checklist deploy ke server produksi (`admin.jacos.sch.id`).
Sumber commit: `158872da` → `2920da4b` → `fd5433b0` (privacy policy) dan `08f15504` (form kendala).

## 1. File Upload — Privacy Policy

File baru (tidak menimpa apa pun):

```
application/controllers/Privacy_policy.php
application/views/public/privacy_policy.php
```

## 2. File Upload — Form Kendala JACOS Hub

File baru:

```
modules/form_kendala_app/controllers/Public_pages.php
modules/form_kendala_app/models/Model_form_kendala_app.php
modules/form_kendala_app/views/public/form_kendala.php
asset/css/form-kendala-jacos.css
modules/form_kendala_app/index.html
modules/form_kendala_app/controllers/index.html
modules/form_kendala_app/models/index.html
modules/form_kendala_app/views/index.html
modules/form_kendala_app/views/public/index.html
```

File yang berubah (timpa, atau merge manual kalau versi server berbeda):

```
application/config/routes.php              ← +3 route di bawah
application/views/public/privacy_policy.php ← +link "Form Kendala" di footer
```

Route tambahan di `application/config/routes.php`:

```php
// Form Kendala JACOS Hub — form publik (tanpa login) utk lapor kendala app.
// Endpoint mobile_app/kendala/submit dipanggil dari app mobile JACOS.
$route['form-kendala-jacos-hub']        = 'form_kendala_app/public_pages/form_kendala';
$route['form-kendala-jacos-hub/submit'] = 'form_kendala_app/public_pages/submit';
$route['mobile_app/kendala/submit']     = 'form_kendala_app/public_pages/submit';
```

⚠️ Jangan timpa `routes.php` server mentah-mentah kalau isinya beda dengan repo —
tambahkan 3 baris route di atas saja.

## 3. Database

Jalankan di DB produksi (MySQL 5.7+, idempotent — aman diulang):

```
database/form_kendala_app_migration.sql   → membuat tabel form_kendala_app
```

## 4. Folder Upload

```
uploads/form_kendala/          → mkdir + index.html kosong, permission 755–775 (PHP harus bisa tulis)
```

## 5. Verifikasi Pasca-Deploy

1. `GET https://admin.jacos.sch.id/privacy_policy` → 200, logo + header navy tampil.
2. `GET https://admin.jacos.sch.id/form-kendala-jacos-hub` → 200, form tampil.
3. Submit 1 laporan uji via form → row muncul di `form_kendala_app` + file (bila ada
   screenshot) di `uploads/form_kendala/` → hapus row uji + file uji.
4. Submit tanpa nama/deskripsi → error validasi per-field muncul (JSON `status:0`).

## 6. Kontrak Endpoint App Mobile

`POST https://admin.jacos.sch.id/mobile_app/kendala/submit` (multipart/form-data
atau form-urlencoded, header `X-Requested-With: XMLHttpRequest` opsional).

Field wajib: `nama` (maks 100), `peran` (Siswa / Orang Tua/Wali / Guru / Staf /
Calon Siswa/Pelamar / Lainnya), `jenis_kendala` (Login / Akun | Presensi |
Nilai / Rapor | SPP / Tagihan | PSB / Pendaftaran | Notifikasi |
Informasi Sekolah | Aplikasi Lambat / Error | Lainnya), `deskripsi` (10–2000).
Field opsional: `modul` (maks 100), `versi_app` (maks 30), `screenshot`
(gambar maks 2 MB), `email` (validasi format), `no_hp`.
Syarat kontak: minimal salah satu `email` atau `no_hp`.

Respon sukses: `{"status":1,"message":"Terima kasih! ..."}`
Respon gagal: `{"status":0,"message":"...","errors":{"field":"pesan"}}`

Anti-spam: maks 3 laporan per IP per jam.
