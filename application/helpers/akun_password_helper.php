<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper password akun app (siswa, ortu, guru, pegawai, pimpinan).
 * Digunakan di apiapp Login_v2 dan modul admin (add/edit/import).
 * Password disimpan bcrypt (password_hash), default kosong = JACOS25.
 */

if (!defined('JACOS_DEFAULT_PASSWORD')) {
	define('JACOS_DEFAULT_PASSWORD', 'JACOS25');
}

if (!function_exists('jacos_hash_password')) {
	/**
	 * Hash password bcrypt. Input kosong/null → hash default JACOS25.
	 *
	 * @param string|null $plain
	 * @return string Hash bcrypt
	 */
	function jacos_hash_password($plain = null)
	{
		if ($plain === null || trim((string)$plain) === '') {
			$plain = JACOS_DEFAULT_PASSWORD;
		}
		return password_hash((string)$plain, PASSWORD_BCRYPT);
	}
}

if (!function_exists('jacos_verify_password')) {
	/**
	 * Verifikasi password. Hash kosong → tolak.
	 *
	 * @param string $plain
	 * @param string|null $hash
	 * @return bool
	 */
	function jacos_verify_password($plain, $hash)
	{
		if (empty($hash)) {
			return FALSE;
		}
		return password_verify((string)$plain, (string)$hash);
	}
}
