<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Guest — endpoint publik buku tamu (tanpa login).
 *
 * POST /apibukutamu/guest/submit  → simpan entri tamu (201)
 * GET  /apibukutamu/guest/options → daftar opsi form (200)
 *
 * Alur submit: rate limit → honeypot → Turnstile → validasi → dedup →
 * insert. Tidak pernah log data pribadi (nama/WA/email) via log_message.
 */

class Guest extends Bukutamu_base {

	// POST /apibukutamu/guest/submit
	public function submit_post()
	{
		$input = $this->input->post();
		if ( ! is_array($input) OR $input === array())
		{
			// fallback: body JSON
			$raw = $this->input->raw_input_stream;
			if ($raw !== '')
			{
				$json = json_decode($raw, TRUE);
				if (is_array($json)) $input = $json;
			}
		}
		$input = is_array($input) ? $input : array();

		// 1) Rate limit dulu (belum ada attempt — _log_attempt dipanggil
		//    sekali saja di salah satu cabang di bawah).
		if ($this->_rate_blocked())
		{
			return $this->_err('Terlalu banyak percobaan. Coba lagi nanti.', 429);
		}

		// 2) Honeypot: bot mengisi field tersembunyi 'website' → pura-pura
		//    sukses (tanpa simpan, tanpa catat attempt).
		if (isset($input['website']) AND trim((string) $input['website']) !== '')
		{
			return $this->_ok(NULL, 'OK');
		}

		// 3) Verifikasi Turnstile server-side.
		$turnstile_token = isset($input['turnstile_token']) ? $input['turnstile_token'] : '';
		if ( ! $this->_turnstile_ok($turnstile_token))
		{
			$this->_log_attempt(FALSE);
			return $this->_err('Verifikasi keamanan gagal. Coba lagi.', 422);
		}

		// 4) Validasi field.
		$v = $this->_validate_input($input);
		if ( ! $v['ok'])
		{
			$this->_log_attempt(FALSE);
			return $this->_err('Validasi gagal.', 422, array('errors' => $v['errors']));
		}
		$clean = $v['clean'];

		// 5) Dedup ringan (nama + WA dalam jendela dedup).
		if ($this->_submit_blocked_409($clean['nama_orangtua'], $clean['no_whatsapp']))
		{
			$this->_log_attempt(FALSE);
			return $this->_err(
				'Entri dengan nama dan nomor WhatsApp yang sama sudah dikirim dalam 24 jam terakhir.',
				409
			);
		}

		// 6) Insert — Query Builder, tanpa string concat. Maks 10x coba
		//    kode_tiket unik (7) bila DB dup (sangat kecil kemungkinannya).
		$user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
		$user_agent = substr(strip_tags($user_agent), 0, 255);

		for ($try = 0; $try < 10; $try++)
		{
			$kode_tiket = $this->_gen_kode_tiket();
			if ($kode_tiket === NULL)
			{
				break;
			}

			$row = array(
				'nama_orangtua'        => $clean['nama_orangtua'],
				'nama_panggilan_anak'  => $clean['nama_panggilan_anak'],
				'usia_anak_tahun'      => $clean['usia_anak_tahun'],
				'usia_anak_bulan'      => $clean['usia_anak_bulan'],
				'jenjang_minat'        => $clean['jenjang_minat'],
				'tahun_ajaran'         => $clean['tahun_ajaran'],
				'no_whatsapp'          => $clean['no_whatsapp'],
				'email'                => $clean['email'],
				'topik_ditanyakan'     => $clean['topik_ditanyakan'],
				'pertanyaan_lain'      => $clean['pertanyaan_lain'],
				'ingin_tour'           => $clean['ingin_tour'],
				'tanggal_kunjungan'    => $clean['tanggal_kunjungan'],
				'sesi_kunjungan'       => $clean['sesi_kunjungan'],
				'jumlah_peserta'       => $clean['jumlah_peserta'],
				'anak_ikut'            => $clean['anak_ikut'],
				'sumber_info'          => $clean['sumber_info'],
				'sumber_info_lainnya'  => $clean['sumber_info_lainnya'],
				'pesan'                => $clean['pesan'],
				'consent_at'           => $clean['consent_at'],
				'kode_tiket'           => $kode_tiket,
				'status'               => 'baru',
				'ip_address'           => $this->_client_ip(),
				'user_agent'           => $user_agent,
			);

			$ok = $this->db->insert('buku_tamu', $row);
			if ($ok AND ! $this->_is_db_dup())
			{
				$id = (int) $this->db->insert_id();

				// 8) Sukses: catat attempt sekali, lalu fase-2 hook.
				$this->_log_attempt(TRUE);
				$this->_post_submit_hook($id);

				return $this->_ok(array(
					'kode_tiket'        => $kode_tiket,
					'nama_orangtua'     => $clean['nama_orangtua'],
					'jenjang_minat'     => $clean['jenjang_minat'],
					'tahun_ajaran'      => $clean['tahun_ajaran'],
					'ingin_tour'        => $clean['ingin_tour'],
					'tanggal_kunjungan' => $clean['tanggal_kunjungan'],
					'status'            => 'baru',
				), 'OK', 201);
			}

			// 7) Dup kode_tiket → gen ulang (loop lanjut).
		}

		log_message('error', 'bukutamu submit: gagal menyimpan entri (kode_tiket unik tak tersedia atau DB error).');
		return $this->_err('Terjadi kesalahan server. Coba lagi.', 500);
	}

	// GET /apibukutamu/guest/options
	public function options_get()
	{
		$this->_ok($this->_options(), 'OK');
	}
}
