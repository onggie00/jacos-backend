<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Bukutamu_base — bootstrap API buku tamu (endpoint publik /apibukutamu).
 *
 * Pola meniru Career_base (apicareer): dimuat otomatis oleh HMVC
 * Modules::autoload (is_file APPPATH.'libraries/'.ucfirst($class).EXT),
* controller `apibukutamu` cukup `extends Bukutamu_base`.
 *
 * Kontrak respons seragam:
 *   {"status": true|false, "message": "...", "data": {...}|null}
 * HTTP code: 200/201/400/409/422/429/500.
 *
 * Fase 1 hanya endpoint publik; modul admin menyusul (fase berikutnya).
 */

abstract class Bukutamu_base extends REST_Controller {

	protected $methods = array(
		'submit_post'  => array('key' => FALSE),
		'options_get'  => array('key' => FALSE),
	);

	public function __construct()
	{
		parent::__construct();

		$this->config->load('bukutamu', FALSE, TRUE);

		// Jangan bocorkan SQL/pesan DB ke respons — error DB ditangani
		// controller sendiri (dup-key → 409/retry, lainnya → 500 generik).
		$ci = function_exists('get_instance') ? get_instance() : NULL;
		if (is_object($ci) AND isset($ci->db) AND is_object($ci->db))
		{
			$ci->db->db_debug = FALSE;
		}

		$this->_bukutamu_fix_cors();
	}

	// ------------------------------------------------------------------
	// CORS allowlist buku tamu — pola _career_fix_cors; buang ACAO bila
	// origin tidak di-allowlist (rest.php mengecat `*` via
	// allow_any_cors_domain=true, tidak menyentuh rest.php).
	// ------------------------------------------------------------------
	protected function _bukutamu_fix_cors()
	{
		$origin  = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
		$allowed = (array) $this->config->item('bukutamu_allowed_origins');

		if ($origin === '' OR ! in_array($origin, $allowed, TRUE))
		{
			@header_remove('Access-Control-Allow-Origin');
			@header('Vary: Origin');
			return;
		}

		@header_remove('Access-Control-Allow-Origin');
		header('Access-Control-Allow-Origin: ' . $origin);
		header('Vary: Origin');
		header('Access-Control-Allow-Headers: Content-Type, Accept, X-Requested-With');
		header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
		header('Access-Control-Max-Age: 600');
	}

	// --------------------------------------------------------------
	// Response wrapper (seragam dengan apicareer)
	// --------------------------------------------------------------
	protected function _ok($data = NULL, $message = 'OK', $http_code = 200)
	{
		$this->set_response(array(
			'status'  => TRUE,
			'message' => $message,
			'data'    => $data
		), $http_code);
	}

	protected function _err($message, $http_code = 400, $data = NULL)
	{
		$this->set_response(array(
			'status'  => FALSE,
			'message' => $message,
			'data'    => $data
		), $http_code);
	}

	protected function _client_ip()
	{
		$ip = $this->input->ip_address();
		return ($ip === '0.0.0.0') ? '127.0.0.1' : $ip;
	}

	// ------------------------------------------------------------------
	// Daftar opsi final (dipakai Guest::options_get + _validate_input).
	// Ditaruh di satu tempat — opsi masih bisa berubah.
	// ------------------------------------------------------------------
	public static function _options()
	{
		// Delegasi ke Model_buku_tamu — sumber tunggal opsi buku tamu.
		$ci =& get_instance();
		$ci->load->model('model_buku_tamu');
		return $ci->model_buku_tamu->options();
	}

	// ------------------------------------------------------------------
	// Rate limit — tabel bukutamu_attempts (ip_address, action, succeeded).
	// ------------------------------------------------------------------

	/**
	 * TRUE bila IP melewati salah satu batas dalam jendela:
	 * - sukses (succeeded=1, action=submit) >= max_success, ATAU
	 * - total percobaan (semua baris, action=submit) >= max_attempts.
	 */
	protected function _rate_blocked()
	{
		$ip = $this->_client_ip();

		$success_win = (int) $this->config->item('bukutamu_rate_window');
		$cnt_success = $this->db->where('ip_address', $ip)
			->where('action', 'submit')
			->where('succeeded', 1)
			->where('created_at >=', date('Y-m-d H:i:s', time() - $success_win))
			->count_all_results('bukutamu_attempts');
		if ($cnt_success >= (int) $this->config->item('bukutamu_rate_max_success'))
		{
			return TRUE;
		}

		$attempt_win = (int) $this->config->item('bukutamu_rate_attempts_window');
		$cnt_total = $this->db->where('ip_address', $ip)
			->where('action', 'submit')
			->where('created_at >=', date('Y-m-d H:i:s', time() - $attempt_win))
			->count_all_results('bukutamu_attempts');
		return ($cnt_total >= (int) $this->config->item('bukutamu_rate_max_attempts'));
	}

	/** Catat satu percobaan (sukses ATAU gagal) — dipanggil sekali per request. */
	protected function _log_attempt($succeeded)
	{
		$this->db->insert('bukutamu_attempts', array(
			'ip_address' => $this->_client_ip(),
			'action'     => 'submit',
			'succeeded'  => $succeeded ? 1 : 0,
		));
	}

	// ------------------------------------------------------------------
	// Validasi + sanitasi input submit
	// ------------------------------------------------------------------

	/**
	 * Helper output: string bebas → trim + escape HTML (ENT_QUOTES).
	 * Bukan string / NULL → kembali apa adanya.
	 */
	protected function _xss($value)
	{
		if ( ! is_string($value)) return $value;
		return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
	}

	/** Normalisasi nomor WA lokal 08…/8…/+62…/62… → '62…'. NULL bila tidak valid. */
	protected function _norm_wa($raw)
	{
		$d = preg_replace('/\D/', '', (string) $raw);
		if ($d === '') return NULL;
		if (strpos($d, '0') === 0)       $d = '62' . substr($d, 1);
		elseif (strpos($d, '62') !== 0)  $d = '62' . $d; // awalan 8…
		return $d;
	}

	/**
	 * Validasi semua field sesuai PRD §7 + keputusan modul.
	 * @return array('ok'=>bool, 'errors'=>array(field=>pesan Indonesia),
	 *              'clean'=>array(nilai siap insert, sudah disanitasi))
	 */
	protected function _validate_input($input)
	{
		$errors = array();
		$clean  = array();
		$opts   = self::_options();

		// --- nama_orangtua (wajib, 3..150) ---
		$nama = isset($input['nama_orangtua']) ? trim((string) $input['nama_orangtua']) : '';
		if (mb_strlen($nama) < 3 OR mb_strlen($nama) > 150)
		{
			$errors['nama_orangtua'] = 'Nama orangtua wajib diisi (3–150 karakter).';
		}
		$clean['nama_orangtua'] = $this->_xss($nama);

		// --- nama_panggilan_anak (wajib, 1..100) ---
		$panggilan = isset($input['nama_panggilan_anak']) ? trim((string) $input['nama_panggilan_anak']) : '';
		if ($panggilan === '' OR mb_strlen($panggilan) > 100)
		{
			$errors['nama_panggilan_anak'] = 'Nama panggilan anak wajib diisi (maks 100 karakter).';
		}
		$clean['nama_panggilan_anak'] = $this->_xss($panggilan);

		// --- usia_anak_tahun (wajib int 0..7) ---
		$tahun = isset($input['usia_anak_tahun']) ? (int) $input['usia_anak_tahun'] : -1;
		if ($tahun < 0 OR $tahun > 7)
		{
			$errors['usia_anak_tahun'] = 'Usia anak wajib diisi (0–7 tahun).';
		}
		$clean['usia_anak_tahun'] = $tahun;

		// --- usia_anak_bulan (opsional int 0..11, default 0) ---
		$bulan = isset($input['usia_anak_bulan']) && $input['usia_anak_bulan'] !== '' ? (int) $input['usia_anak_bulan'] : 0;
		if ($bulan < 0 OR $bulan > 11)
		{
			$errors['usia_anak_bulan'] = 'Usia anak (bulan) harus 0–11.';
		}
		$clean['usia_anak_bulan'] = $bulan;

		// --- jenjang_minat (wajib enum) ---
		$jenjang = isset($input['jenjang_minat']) ? trim((string) $input['jenjang_minat']) : '';
		if ( ! in_array($jenjang, $opts['jenjang_minat'], TRUE))
		{
			$errors['jenjang_minat'] = 'Jenjang minat tidak valid.';
		}
		$clean['jenjang_minat'] = $jenjang;

		// --- tahun_ajaran (wajib enum) ---
		$ta = isset($input['tahun_ajaran']) ? trim((string) $input['tahun_ajaran']) : '';
		if ( ! in_array($ta, $opts['tahun_ajaran'], TRUE))
		{
			$errors['tahun_ajaran'] = 'Tahun ajaran tidak valid.';
		}
		$clean['tahun_ajaran'] = $ta;

		// --- no_whatsapp (opsional, normalisasi 62…) ---
		$wa = NULL;
		if (isset($input['no_whatsapp']) AND trim((string) $input['no_whatsapp']) !== '')
		{
			$wa = $this->_norm_wa($input['no_whatsapp']);
			if ($wa === NULL OR ! preg_match('/^62[3-9]\d{7,11}$/', $wa))
			{
				$errors['no_whatsapp'] = 'Nomor WhatsApp tidak valid (contoh: 081234567890).';
			}
		}
		$clean['no_whatsapp'] = $wa;

		// --- email (opsional, maks 150) ---
		$email = NULL;
		if (isset($input['email']) AND trim((string) $input['email']) !== '')
		{
			$email = trim((string) $input['email']);
			if (strlen($email) > 150 OR ! filter_var($email, FILTER_VALIDATE_EMAIL))
			{
				$errors['email'] = 'Email tidak valid.';
			}
		}
		$clean['email'] = $email;

		// --- topik_ditanyakan (opsional, array string → JSON) ---
		$topik = array();
		if (isset($input['topik_ditanyakan']) AND is_array($input['topik_ditanyakan']))
		{
			foreach ($input['topik_ditanyakan'] as $t)
			{
				$t = trim((string) $t);
				if ($t === '') continue;
				if ( ! preg_match('/^[A-Za-z_]{1,50}$/', $t))
				{
					$errors['topik_ditanyakan'] = 'Topik tidak valid.';
					break;
				}
				if ( ! in_array($t, $opts['topik'], TRUE))
				{
					$errors['topik_ditanyakan'] = 'Topik "' . $t . '" tidak ada dalam daftar.';
					break;
				}
				$topik[] = $t;
			}
			if (count($topik) > 10)
			{
				$errors['topik_ditanyakan'] = 'Maksimal 10 topik.';
			}
		}
		$clean['topik_ditanyakan'] = ($topik === array()) ? NULL : json_encode($topik);

		// --- pertanyaan_lain & pesan (opsional text maks 1000) ---
		foreach (array('pertanyaan_lain', 'pesan') as $fld)
		{
			$v = isset($input[$fld]) ? trim((string) $input[$fld]) : '';
			if (mb_strlen($v) > 1000)
			{
				$errors[$fld] = ucfirst(str_replace('_', ' ', $fld)) . ' maksimal 1000 karakter.';
			}
			$clean[$fld] = ($v === '') ? NULL : $this->_xss(strip_tags($v));
		}

		// --- ingin_tour (0/1; terima 'ya'/'tidak') ---
		$truthy  = array('ya', '1', 1, TRUE, 'true');
		$falsy   = array('tidak', '0', 0, FALSE, '', NULL, 'false');
		$raw_tour = isset($input['ingin_tour']) ? $input['ingin_tour'] : NULL;
		if (is_string($raw_tour)) $raw_tour = trim(strtolower($raw_tour));
		if (in_array($raw_tour, $truthy, TRUE))
		{
			$clean['ingin_tour'] = 1;
		}
		elseif (in_array($raw_tour, $falsy, TRUE) OR $raw_tour === NULL)
		{
			$clean['ingin_tour'] = 0;
		}
		else
		{
			$errors['ingin_tour'] = 'Nilai ingin_tour tidak valid.';
			$clean['ingin_tour'] = 0;
		}

		// --- field kunjungan: wajib bila ingin_tour=1; diabaikan (NULL) bila 0 ---
		if ($clean['ingin_tour'] === 1)
		{
			$tgl = isset($input['tanggal_kunjungan']) ? trim((string) $input['tanggal_kunjungan']) : '';
			$dt  = DateTime::createFromFormat('Y-m-d', $tgl);
			$tgl_ok = ($dt !== FALSE AND $dt->format('Y-m-d') === $tgl);
			if ( ! $tgl_ok)
			{
				$errors['tanggal_kunjungan'] = 'Tanggal kunjungan wajib diisi (format YYYY-MM-DD).';
			}
			elseif ($tgl < date('Y-m-d'))
			{
				$errors['tanggal_kunjungan'] = 'Tanggal kunjungan tidak boleh masa lampau.';
			}
			$clean['tanggal_kunjungan'] = $tgl_ok ? $tgl : NULL;

			$sesi = isset($input['sesi_kunjungan']) ? strtoupper(trim((string) $input['sesi_kunjungan'])) : '';
			if ( ! in_array($sesi, $opts['sesi'], TRUE))
			{
				$errors['sesi_kunjungan'] = 'Sesi kunjungan wajib dipilih (PAGI/SIANG).';
			}
			$clean['sesi_kunjungan'] = $sesi;

			$peserta = isset($input['jumlah_peserta']) && $input['jumlah_peserta'] !== '' ? (int) $input['jumlah_peserta'] : -1;
			if ($peserta < 1 OR $peserta > 10)
			{
				$errors['jumlah_peserta'] = 'Jumlah peserta wajib diisi (1–10).';
			}
			$clean['jumlah_peserta'] = $peserta;

			$raw_anak = isset($input['anak_ikut']) ? $input['anak_ikut'] : NULL;
			if (is_string($raw_anak)) $raw_anak = trim(strtolower($raw_anak));
			if (in_array($raw_anak, $truthy, TRUE))
			{
				$clean['anak_ikut'] = 1;
			}
			elseif (in_array($raw_anak, $falsy, TRUE))
			{
				$clean['anak_ikut'] = 0;
			}
			else
			{
				$errors['anak_ikut'] = 'Keterangan anak ikut wajib dipilih (ya/tidak).';
				$clean['anak_ikut'] = NULL;
			}
		}
		else
		{
			$clean['tanggal_kunjungan'] = NULL;
			$clean['sesi_kunjungan']    = NULL;
			$clean['jumlah_peserta']    = NULL;
			$clean['anak_ikut']         = NULL;
		}

		// --- sumber_info (opsional enum) + lainnya wajib bila LAINNYA ---
		$sumber = isset($input['sumber_info']) ? trim((string) $input['sumber_info']) : '';
		if ($sumber !== '' OR isset($input['sumber_info_lainnya']))
		{
			if ( ! in_array($sumber, $opts['sumber_info'], TRUE))
			{
				$errors['sumber_info'] = 'Sumber informasi tidak valid.';
			}
		}
		$clean['sumber_info'] = ($sumber !== '') ? $sumber : NULL;

		$lainnya = isset($input['sumber_info_lainnya']) ? trim((string) $input['sumber_info_lainnya']) : '';
		if ($sumber === 'LAINNYA' AND $lainnya === '')
		{
			$errors['sumber_info_lainnya'] = 'Sebutkan sumber informasi lainnya.';
		}
		if (mb_strlen($lainnya) > 100)
		{
			$errors['sumber_info_lainnya'] = 'Sumber informasi lainnya maksimal 100 karakter.';
		}
		$clean['sumber_info_lainnya'] = ($lainnya !== '') ? $this->_xss($lainnya) : NULL;

		// --- setuju_data (wajib TRUE) ---
		$raw_setuju = isset($input['setuju_data']) ? $input['setuju_data'] : NULL;
		if (is_string($raw_setuju)) $raw_setuju = trim(strtolower($raw_setuju));
		if ( ! in_array($raw_setuju, $truthy, TRUE))
		{
			$errors['setuju_data'] = 'Persetujuan penggunaan data wajib dicentang.';
		}
		$clean['consent_at'] = in_array($raw_setuju, $truthy, TRUE) ? date('Y-m-d H:i:s') : NULL;

		return array(
			'ok'     => ($errors === array()),
			'errors' => $errors,
			'clean'  => $clean,
		);
	}

	// ------------------------------------------------------------------
	// Kode tiket BT-YYMMDD-XXXXX (5 char acak dari alfabet tanpa karakter
	// ambigu 0/O/1/I/L), unik di buku_tamu. Retry 10x lalu NULL (500).
	// ------------------------------------------------------------------
	protected function _gen_kode_tiket()
	{
		$alfabet = 'ACDEFGHJKMNPQRSTUVWXYZ23456789';
		$n = strlen($alfabet);
		$prefix = 'BT-' . date('ymd') . '-';
		for ($i = 0; $i < 10; $i++)
		{
			$kode = $prefix;
			for ($j = 0; $j < 5; $j++)
			{
				$kode .= $alfabet[random_int(0, $n - 1)];
			}
			$ada = $this->db->where('kode_tiket', $kode)->count_all_results('buku_tamu');
			if ($ada === 0) return $kode;
		}
		return NULL; // 10x gagal — ditangani controller (500)
	}

	// ------------------------------------------------------------------
	// Turnstile (Cloudflare) verifikasi server-side.
	// ------------------------------------------------------------------

	/**
	 * Verifikasi token Turnstile. Disabled → TRUE (kemudahan test lokal).
	 * Koneksi ke Cloudflare gagal → TRUE juga (fail-open hanya saat koneksi
	 * gagal, agar outage tidak memblokir semua tamu); token salah → FALSE.
	 */
	protected function _turnstile_ok($token)
	{
		if ( ! (bool) $this->config->item('bukutamu_turnstile_enabled')) return TRUE;

		$token = (string) $token;
		if (trim($token) === '') return FALSE;

		$secret = (string) $this->config->item('bukutamu_turnstile_secret');

		$ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
		curl_setopt_array($ch, array(
			CURLOPT_POST           => TRUE,
			CURLOPT_POSTFIELDS     => http_build_query(array(
				'secret'   => $secret,
				'response' => $token,
				'remoteip' => $this->_client_ip(),
			)),
			CURLOPT_RETURNTRANSFER => TRUE,
			CURLOPT_TIMEOUT        => 5,
			CURLOPT_CONNECTTIMEOUT => 3,
		));
		$body   = curl_exec($ch);
		$errno  = curl_errno($ch);
		curl_close($ch);

		if ($errno !== 0 OR $body === FALSE)
		{
			log_message('error', 'Turnstile siteverify koneksi gagal (errno ' . $errno . '). Fail-open.');
			return TRUE; // fail-open hanya saat koneksi gagal
		}

		$resp = json_decode($body, TRUE);
		return (is_array($resp) AND isset($resp['success']) AND $resp['success'] === TRUE);
	}

	// ------------------------------------------------------------------
	// Duplikat DB + dedup entri
	// ------------------------------------------------------------------

	/** Error DB terakhir = duplikat unique key? (pola _is_db_dup Career_base) */
	protected function _is_db_dup()
	{
		$err = $this->db->error();
		return isset($err['code']) AND (int) $err['code'] === 1062;
	}

	/**
	 * Dedup: nama_orangtua sama (case-insensitive, trim) + no_whatsapp sama
	 * dalam jendela dedup → TRUE (409).
	 */
	protected function _submit_blocked_409($nama_orangtua, $no_whatsapp)
	{
		if ($no_whatsapp === NULL) return FALSE;

		$window = (int) $this->config->item('bukutamu_dedup_window');
		$cnt = $this->db->where('LOWER(TRIM(nama_orangtua))', mb_strtolower(trim($nama_orangtua)))
			->where('no_whatsapp', $no_whatsapp)
			->where('created_at >=', date('Y-m-d H:i:s', time() - $window))
			->count_all_results('buku_tamu');
		return ($cnt > 0);
	}

	// ------------------------------------------------------------------
	// Fase 2 hook
	// ------------------------------------------------------------------

	/**
	 * Dipanggil Guest::submit_post setelah insert sukses.
	 */
	// ponytail: fase 2 WhatsApp Bablas + kuota slot
	protected function _post_submit_hook($id)
	{
	}
}
