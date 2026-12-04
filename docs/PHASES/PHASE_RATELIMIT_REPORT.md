# Laporan — Fix Rate-Limit Register Career (Salah-Positif di Produksi)

Status: selesai (siap review Lead). Semua file PHP lulus `php -l`. Tidak ada
migration, tidak ada delete data produksi, tidak ada commit/push. Branch `main`,
working tree milik orang lain tidak disentuh / tidak di-stage.

## 1. File diperiksa

| File | Peran |
|---|---|
| `application/libraries/Career_base.php` | `_client_ip()`, `_log_attempt()`, `_register_blocked()`, `_login_blocked()`, pembangun respons 429 |
| `application/controllers/apicareer/Auth.php` | jalur 429 register + login + `password_put` |
| `application/config/career.php` | `career_register_max_attempts` / `career_register_rate_window` |
| `application/config/config.php` | `$config['proxy_ips']` (baris ~518) |
| `system/core/Input.php` | `Input::ip_address()` baris ~410–530 — verifikasi perilaku proxy (TIDAK diubah) |
| `docs/API_CONTRACT.md` | kontrak endpoint Auth |
| DB lokal `jacos_db` | tabel `career_login_attempts` (ip_address varchar(45), attempt_type enum('login','register'), succeeded, created_at datetime DEFAULT CURRENT_TIMESTAMP) |

## 2. Temuan

### 2.1 Salah-positif register: semua kandidat dihitung satu IP

`_client_ip()` (`application/libraries/Career_base.php:~300`) memakai
`$this->input->ip_address()`, dan `$config['proxy_ips'] = ''` di
`application/config/config.php` sebelum perbaikan. Produksi
`careers.jacos.id` (backend `career.jacos.sch.id`) berada di belakang reverse
proxy, sehingga `REMOTE_ADDR` = IP proxy untuk SEMUA kandidat → counter
register per-IP 5/jam dikonsumsi bersama semua pengunjung.

**Verifikasi CI3 (`system/core/Input.php:427-435, 466-468`)** — CI3 sudah
menangani `X-Forwarded-For` TANPA parsing manual, TAPI hanya bila
`REMOTE_ADDR` masuk daftar `proxy_ips`:

```php
$proxy_ips = config_item('proxy_ips');           // Input.php:427
$this->ip_address = $this->server('REMOTE_ADDR');// Input.php:433
if ($proxy_ips) {                                 // Input.php:435
    foreach (array('HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', ...) as $header) {
        ...
        if ($proxy_ips[$i] === $this->ip_address) {   // Input.php:466
            $this->ip_address = $spoof;               // Input.php:468
```

Jadi perbaikan yang benar = isi `proxy_ips`, bukan parsing header sendiri.
`_client_ip()` TETAP memakai `input->ip_address()` (tidak diubah).

### 2.2 Temuan tambahan: selisih jam PHP vs MySQL pada apicareer

Apicareer TIDAK melewati `My_Controller` (yang menyetel
`date_default_timezone_set('asia/jakarta')`), sehingga saat request PHP jalan
UTC sementara MySQL menulis `created_at` pakai jam lokal (SYSTEM/Asia/Jakarta,
selisih +7 jam). Efaknya pada kode LAMA:
`_register_blocked()`/`_login_blocked()` memakai cutoff `date('Y-m-d H:i:s',
time() - window)` (jam PHP) dibanding `created_at` (jam DB) → window efektif
menjadi window + 7 jam (blokir Lebih agresif / fail-closed, memperparah
salah-positif). Helper Retry-After baru dihitung DB-side (TIMESTAMPDIFF vs
NOW()) supaya konsisten dengan jam yang menulis `created_at` — terbebas dari
selisih ini. Kondisi lama TIDAK diubah (di luar scope keputusan Lead); lihat
§7 butir untuk Lead.

## 3. Perubahan (before → after)

### 3.1 `application/config/config.php` (baris ~513-518)

```php
// BEFORE
$config['proxy_ips'] = '';
// AFTER
$config['proxy_ips'] = getenv('CI_PROXY_IPS') ?: '';
```
+ komentar: hanya IP reverse proxy yang dipercaya; XFF dari klien langsung
TIDAK dipercaya (bisa dipalsukan untuk bypass limit). Catatan: bentuk `?:`
(elvis) sesuai instruksi persis brief Lead; file config.php gitignored.

### 3.2 `application/config/career.php` (baris 31-40)

```php
// BEFORE
$config['career_register_max_attempts'] = 5;
// AFTER
$config['career_register_max_attempts'] = 100;
```
`career_register_rate_window` tetap 3600. Limit TETAP per-IP (tidak ada rate
limit yang dihapus). Login limits (`career_login_*`) TIDAK diubah.

### 3.3 `application/libraries/Career_base.php` — helper baru `_retry_after($type)`

```php
protected function _retry_after($type) // 'register' | 'login'
{
    $window = ($type === 'register')
        ? (int) $this->config->item('career_register_rate_window')   // 3600
        : (int) $this->config->item('career_login_ip_window');       // 900
    $row = $this->db->select('TIMESTAMPDIFF(SECOND, created_at, NOW()) AS age', FALSE)
        ->where('ip_address', $this->_client_ip())
        ->where('attempt_type', $type)
        ->where('created_at >= DATE_SUB(NOW(), INTERVAL ' . $window . ' SECOND)', NULL, FALSE)
        ->order_by('created_at', 'DESC')->limit(1)
        ->get('career_login_attempts')->row();
    if ($row === NULL) return $window;              // tidak ada baris → window penuh
    return max(0, $window - (int) $row->age);       // sisa = window - umur baris terbaru
}
```
Format standar HTTP: detik integer, dikirim via
`$this->output->set_header('Retry-After: N')`.

### 3.4 `application/controllers/apicareer/Auth.php` — 3 jalur 429

- `register_post()`: `set_header('Retry-After: ' . $this->_retry_after('register'))` SEBELUM `_log_attempt()` + `_err(..., 429)`.
- `login_post()` (dalam `if ($this->_login_blocked($email))`): idem dengan `_retry_after('login')`.
- `password_put()` (memakai `_login_blocked`, F8): idem dengan `_retry_after('login')`.

Retry-After dihitung SEBELUM attempt baru dicatat supaya mencerminkan sisa
window attempt sebelumnya.

### 3.5 `docs/API_CONTRACT.md`

- Register: threshold 429 diperbarui ke 100/jam + catatan header `Retry-After`.
- Login: catatan header `Retry-After` pada 429 + jalur `PUT /Auth/password`.

## 4. Bukti mentah smoke test (lokal Laragon `http://jacos.test:8080`)

Untuk uji a-c, `proxy_ips` ditari sementara = `'127.0.0.1'` (lokal tak di
belakang proxy, sehingga REMOTE_ADDR=127.0.0.1 harus di-list supaya XFF
dipercaya). Setelah uji, file final dikembalikan ke bentuk env-driven
`getenv('CI_PROXY_IPS') ?: ''` (uji d memakai bentuk final ini).

### a. 6× register XFF 1.2.3.4 → tidak ada 429 (counter tidak mentok di 5)

```
attempt 1 -> HTTP 422      attempt 4 -> HTTP 422
attempt 2 -> HTTP 422      attempt 5 -> HTTP 422
attempt 3 -> HTTP 422      attempt 6 -> HTTP 422
body attempt 6: {"status":false,"message":"Data pendaftaran tidak valid (email sah, password 8-72 karakter, nama maks 150).","data":null}
DB: 6 baris attempt_type=register, ip_address=1.2.3.4  (resolusi XFF bekerja)
```

### b. 100 baris register 1 IP (SQL seed, XFF 9.9.9.9) → request ke-101 → 429 + Retry-After

```
mysql> INSERT ... SELECT '9.9.9.9', NULL, 'register', 0, NOW() FROM ... (100 baris)
SELECT COUNT(*) rows_999 → 100

curl -X POST /apicareer/Auth/register -H "X-Forwarded-For: 9.9.9.9" (attempt ke-101):
HTTP/1.1 429 Too Many Requests
Retry-After: 28797      ← versi pertama helper (strtotime, terkena skew jam PHP-vs-DB)
Setelah helper diubah ke TIMESTAMPDIFF vs NOW() (jam DB):
HTTP/1.1 429 Too Many Requests
Retry-After: 3530       ← benar: window 3600 − umur seed ±70 detik
body: {"status":false,"message":"Terlalu banyak percobaan pendaftaran. Coba lagi nanti.","data":null}
```

### c. Dua klien XFF berbeda → counter terpisah (detik yang sama)

```
DB: ip_address 1.2.3.4 = 100 baris register; 5.6.7.8 = 0 baris
curl XFF 1.2.3.4 → HTTP/1.1 429 Too Many Requests + Retry-After: 3598
curl XFF 5.6.7.8 → HTTP/1.1 422 Unprocessable Entity  (TIDAK 429)
```

### d. proxy_ips KOSONG (bentuk final, CI_PROXY_IPS tidak diset) + XFF spoof → header TIDAK dipercaya

```
$config['proxy_ips'] = getenv('CI_PROXY_IPS') ?: '';   (CI_PROXY_IPS tidak diset → '')
DB seed: 100 baris register ip_address='127.0.0.1'
curl -X POST /apicareer/Auth/register -H "X-Forwarded-For: 1.2.3.4" (spoof):
HTTP/1.1 429 Too Many Requests + Retry-After: 3597   ← kena counter 127.0.0.1, bukan 1.2.3.4
DB baris baru tercatat: id_login_attempt=1982, ip_address='127.0.0.1'  (spoof diabaikan)
```

### Login 429 + Retry-After

```
DB seed: 20 baris login gagal (succeeded=0) ip 8.8.8.8, email smoketest-l@test.local
(proxy_ips sementara '127.0.0.1' agar XFF 8.8.8.8 dipercaya)
curl -X POST /apicareer/Auth/login -H "X-Forwarded-For: 8.8.8.8" -d '{email,password}':
HTTP/1.1 429 Too Many Requests
Retry-After: 890       ← window login 900s − umur seed 10 detik
body: {"status":false,"message":"Terlalu banyak percobaan login gagal. Coba lagi nanti.","data":null}
```

### Regresi

- `php -l` lulus untuk 4 file PHP yang diubah (career.php, config.php,
  Career_base.php, Auth.php) — "No syntax errors detected".
- Register normal pasca-cleanup (IP 127.0.0.1, 0 baris register) → HTTP 422,
  tidak 429.
- Suite smoke resmi `tests/api/smoke*.php` TIDAK ADA lagi di working tree
  (sudah terhapus bersama 600+ file lain oleh working state yang bukan milik
  worker ini) — diganti smoke manual curl di atas. `tests/` hanya berisi
  `test_bank_get_aktif.php`.
- Cleanup: baris uji (IP 1.2.3.4/5.6.7.8/9.9.9.9/8.8.8.8 + baris register
  127.0.0.1 hasil uji hari ini + 2 baris login uji email smoketest-l@
  yang tercatat 127.0.0.1 saat uji 7.7.7.7) dihapus dari
  `career_login_attempts` DB LOKAL; tersisa 11 baris asli. Tidak ada
  kandidat uji dibuat (semua payload register uji 422-invalid). Tidak ada
  baris produksi disentuh.
- `git diff --name-only` (file milik worker ini):
  ```
  application/config/career.php
  application/controllers/apicareer/Auth.php
  application/libraries/Career_base.php
  docs/API_CONTRACT.md
  docs/PHASES/PHASE_RATELIMIT_REPORT.md   (baru)
  ```
  (`application/config/config.php` gitignored sehingga tidak muncul di diff,
  tetapi berubah: baris proxy_ips.)

## 5. Keterbatasan audit

- Lokal TIDAK prod-like proxy: XFF diuji dengan menari `proxy_ips='127.0.0.1'`
  sementara. Perilaku CI3 (`Input.php`) yang membandingkan REMOTE_ADDR vs
  proxy_ips dan mengambil XFF bila cocok sudah diverifikasi dari source
  (§2.1), tapi konfigurasi proxy produksi asli (nilai CI_PROXY_IPS, apakah
  proxy menimpa vs menambah XFF) hanya bisa dikonfirmasi di prod.
- Suite smoke otomatis lama tidak tersedia; smoke manual curl mencakup jalur
  429 register/login + resolusi IP, TIDAK seluruh 29 skenario fase 4.
- Jalur 429 `password_put` memakai helper yang sama tapi tidak diuji
  end-to-end (butuh JWT + 20 kegagalan login per-IP); pola set_header-nya
  identik dengan login yang sudah terbukti.
- Baris uji dihapus dari DB lokal — DB LOKAL saja; tidak ada akses DB produksi.

## 6. Definisi selesai

- [x] Threshold register 100, window tetap 3600, komentar alasan.
- [x] proxy_ips env-driven + komentar anti-spoof.
- [x] `_client_ip()` tetap `input->ip_address()`; tidak ada parsing header manual.
- [x] Header Retry-After (detik integer) pada 429 register + login + password.
- [x] API_CONTRACT.md diperbarui (register 100/jam + Retry-After; login Retry-After).
- [x] php -l lulus semua file diubah.
- [x] File final proxy_ips = bentuk env-driven (bukan hardcode 127.0.0.1).
- [x] Report dengan bukti mentah.

## 7. Butir butuh keputusan / aksi Lead

1. **AKSI OPS PRODUKSI (wajib, fix belum aktif tanpa ini)**: set environment
   `CI_PROXY_IPS` di produksi (mis. `SetEnv CI_PROXY_IPS "10.0.1.200"` di
   vhost Apache backend, atau environment service) dengan IP reverse proxy
   asli yang menghadapi backend `career.jacos.sch.id`. Tanpa nilai ini
   `proxy_ips` = '' dan perilaku tetap seperti sebelumnya (semua kandidat
   dihitung IP proxy). Catat juga: XFF multi-hop (klien → proxy → backend)
   — CI3 memakai nilai pertama XFF; pastikan proxy produksi menyetel XFF
   dengan IP klien di posisi pertama.
2. **Temuan skew jam PHP(UTC) vs MySQL(+7)**: apicareer tidak mewarisi
   `date_default_timezone_set('asia/jakarta')` dari `My_Controller`, sehingga
   window rate-limit LAMA efektif +7 jam lebih panjang (fail-closed). Saran
   fase berikutnya: setel timezone di `Career_base::__construct` atau
   gunakan cutoff DB-side seperti `_retry_after`. Butuh keputusan Lead
   (menyentuh perilaku rate-limit yang ada).
3. **`?:` (elvis) di config.php** — brief Lead meminta bentuk persis ini;
   AGENT.md meminta PHP 5.2-compat tanpa short ternary tanpa preseden. Kalau
   Lead ingin ketat, ganti ke `getenv('CI_PROXY_IPS'); if ($v === FALSE) $v = '';`.
4. Nilai threshold 100/jam dicatat di API_CONTRACT; kalau produksi berjalan
   dan pola asal lalu lintas berubah, nilai bisa ditinjau ulang.
