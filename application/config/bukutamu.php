<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Config modul buku tamu (API publik /apibukutamu).
 * Aman di-commit — tanpa kredensial selain kunci Turnstile TEST dummy
 * Cloudflare (publik dan diganti sebelum produksi).
 */

// CORS allowlist frontend buku tamu — ACAO hanya dibalas untuk origin ini.
// Semua belum final; default non-production membolehkan localhost dev.
$config['bukutamu_allowed_origins'] = (ENVIRONMENT === 'production')
	? array()
	: array('http://localhost:3000');

// Rate limit submit per-IP (dari tabel bukutamu_attempts).
// Sukses: maks N simpan per jendela; total percobaan (sukses+gagal):
// maks M per jendela → 429. Angka default, belum final.
$config['bukutamu_rate_max_success']   = 5;
$config['bukutamu_rate_window']        = 3600; // detik
$config['bukutamu_rate_max_attempts']  = 20;
$config['bukutamu_rate_attempts_window'] = 3600; // detik

// Dedup ringan: nama_orangtua + no_whatsapp sama dalam jendela ini → 409.
$config['bukutamu_dedup_window'] = 86400; // 24 jam, detik

// Cloudflare Turnstile — verifikasi server-side sebelum simpan.
// '1x00…AA' = key dummy uji Cloudflare yang selalu lolos; GANTI secret
// asli sebelum produksi (simpan di credentials, jangan di sini).
$config['bukutamu_turnstile_enabled'] = TRUE;
$config['bukutamu_turnstile_secret']  = '1x0000000000000000000000000000000AA';
