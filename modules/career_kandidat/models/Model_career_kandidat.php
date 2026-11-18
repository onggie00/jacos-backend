<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Fase 6B/6B.1 — Kandidat Karier: daftar akun kandidat baca + reset password D2.
 * Reset (6B.1): password DIBUAT server (random, >=12, tanpa karakter ambigu),
 * bcrypt PASSWORD_BCRYPT (pola apicareer Auth::register), token_version +1
 * dalam update yang sama (JWT/API lama mati: klaim ver != token_version),
 * failed_login_count & percobaan login gagal milik email kandidat itu
 * direset. Password baru dikembalikan SEKALI di respons controller;
 * tidak disimpan di audit/log/flash.
 */
class Model_career_kandidat extends CI_Model
{
	/** Alfabet tanpa karakter mudah tertukar (0/O, 1/l/I). */
	const ALFABET_SANDI = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';

	public function __construct() { parent::__construct(); }

	/** Peta kolom sort (whitelist) → ekspresi SQL. */
	private $_order_map = array(
		'id'      => 'c.id_candidate',
		'nama'    => 'c.full_name',
		'email'   => 'c.email',
		'telepon' => 'p.phone',
		'lamaran' => 'jumlah_lamaran',
		'login'   => 'c.last_login_at',
	);

	/** Daftar kandidat untuk admin: email, nama, lamaran count + lamaran aktif. */
	public function daftar($filter = array(), $limit = 20, $offset = 0, $sort_col = NULL, $sort_dir = 'asc')
	{
		$limit  = max(1, (int) $limit);
		$offset = max(0, (int) $offset);
		$this->_where_filter($filter);
		$this->db->select("c.id_candidate, c.email, c.full_name, c.is_active, c.last_login_at,
				p.phone,
				(SELECT COUNT(*) FROM career_applications a
				  WHERE a.id_candidate = c.id_candidate) AS jumlah_lamaran")
			->from('career_candidates c')
			->join('career_candidate_profiles p', 'p.id_candidate = c.id_candidate', 'left');
		// Default (sort tak valid): terlama dulu — id ASC (poin user).
		if ($sort_col !== NULL && isset($this->_order_map[$sort_col])) {
			$this->db->order_by($this->_order_map[$sort_col], $sort_dir === 'desc' ? 'DESC' : 'ASC');
		}
		$this->db->order_by('c.id_candidate', 'ASC')
			->limit((int) $limit, (int) $offset);
		return $this->db->get()->result();
	}

	public function daftar_count($filter = array())
	{
		$this->_where_filter($filter);
		$row = $this->db->select('COUNT(*) AS n')
			->from('career_candidates c')
			->get()
			->row();
		return $row ? (int) $row->n : 0;
	}

	/** Hitung utk 4 infobox list kandidat (satu query). */
	public function infobox_counts()
	{
		$row = $this->db->select("COUNT(*) AS total,
				SUM(c.is_active = 1) AS aktif,
				SUM(c.is_active = 0) AS nonaktif,
				SUM(EXISTS(SELECT 1 FROM career_applications a
				  WHERE a.id_candidate = c.id_candidate)) AS punya_lamaran")
			->from('career_candidates c')
			->get()
			->row();
		return array(
			'total'         => $row ? (int) $row->total : 0,
			'aktif'         => $row ? (int) $row->aktif : 0,
			'nonaktif'      => $row ? (int) $row->nonaktif : 0,
			'punya_lamaran' => $row ? (int) $row->punya_lamaran : 0,
		);
	}

	private function _where_filter($filter)
	{
		// M1 6B.3: Query Builder like() — escape satu lapis oleh CI
		// (ESCAPE '!'): literal %, _, !, kutip, backslash dicari apa adanya.
		if (isset($filter['q']) && career_q($filter['q']) !== '') {
			$q = career_q($filter['q']);
			$this->db->group_start();
			$this->db->like('c.full_name', $q, 'both');
			$this->db->or_like('c.email', $q, 'both');
			$this->db->group_end();
		}
		// Filter status aktif (dropdown list): hanya '1'/'0' yang sah.
		if (isset($filter['aktif']) && $filter['aktif'] !== '' && $filter['aktif'] !== NULL
			AND in_array((int) $filter['aktif'], array(0, 1), TRUE)) {
			$this->db->where('c.is_active', (int) $filter['aktif']);
		}
	}

	/**
	 * Tambah kandidat baru dari admin panel (perm career_candidate_add).
	 * Aturan input mengikuti register FE (apicareer/Auth::register_post):
	 * email sah maks 190, nama maks 150 tanpa emoji (tabel utf8mb3).
	 * Telepon opsional untuk kolom phone di career_candidate_profiles.
	 * Password dibuat server lewat sandi_acak(), di-hash bcrypt (PASSWORD_BCRYPT);
	 * plaintext sandi dikembalikan SEKALI di sini, controller yang menampilkannya,
	 * tidak pernah masuk audit/log. Dup email dicek dulu (pesan ramah) dan
	 * UNIQ pada insert tetap diantisipasi (err 1062) untuk kondisi balapan.
	 * return array(bool, payload) — payload gagal: 'kode|pesan', sukses: password.
	 */
	public function tambah($email, $nama, $telepon)
	{
		$email   = trim((string) $email);
		$nama    = trim((string) $nama);
		$telepon = trim((string) $telepon);

		if ($email === '' OR $nama === '') {
			return array(FALSE, '422|Email dan nama wajib diisi.');
		}
		if ( ! filter_var($email, FILTER_VALIDATE_EMAIL) OR strlen($email) > 190) {
			return array(FALSE, '422|Email tidak sah (maksimum 190 karakter).');
		}
		if (career_panjang($nama) > 150 OR career_ada_emoji($nama)) {
			return array(FALSE, '422|Nama maksimum 150 karakter dan tidak boleh berisi emoji.');
		}
		if ($telepon !== '' AND ! preg_match('/^[0-9+\-\(\) ]{5,30}$/', $telepon)) {
			return array(FALSE, '422|Nomor telepon tidak sah (5-30 karakter, angka/+-() spasi).');
		}

		$ada = $this->db->where('email', $email)
			->count_all_results('career_candidates');
		if ($ada > 0) {
			return array(FALSE, '409|Email sudah terdaftar.');
		}

		$sandi = $this->sandi_acak(14);
		$this->db->trans_begin();
		$this->db->insert('career_candidates', array(
			'email'         => $email,
			'password_hash' => password_hash($sandi, PASSWORD_BCRYPT),
			'full_name'     => $nama,
			'is_active'     => 1,
			'token_version' => 1,
		));
		$err = (int) $this->db->error()['code'];
		$id  = (int) $this->db->insert_id();
		if ($id >= 1 AND $err !== 1062) {
			$this->db->insert('career_candidate_profiles', array(
				'id_candidate' => $id,
				'phone'        => $telepon !== '' ? $telepon : NULL,
			));
		}
		if ($this->db->trans_status() === FALSE OR $id < 1 OR $err === 1062) {
			$this->db->trans_rollback();
			if ($err === 1062) {
				return array(FALSE, '409|Email sudah terdaftar.');
			}
			return array(FALSE, '500|Gagal menyimpan kandidat baru.');
		}
		$this->db->trans_commit();
		return array(TRUE, array('password' => $sandi, 'id_candidate' => $id));
	}

	/**
	 * Edit kandidat (perm career_candidate_edit): email, nama, telepon,
	 * status aktif. Validasi input sama dengan tambah(); dup email dicek
	 * kecuali milik kandidat ini sendiri (UNIQ tetap diantisipasi, err 1062).
	 * Menonaktifkan kandidat aktif → token_version +1 DALAM UPDATE YANG SAMA
	 * (sesi/API lama mati), mengikuti pola reset_password.
	 * return array(bool, payload) — gagal: 'kode|pesan', sukses: TRUE.
	 */
	public function ubah($id_candidate, $email, $nama, $telepon, $is_active)
	{
		$kandidat = $this->cari($id_candidate);
		if (!$kandidat) {
			return array(FALSE, '404|Kandidat tidak ditemukan.');
		}

		$email    = trim((string) $email);
		$nama     = trim((string) $nama);
		$telepon  = trim((string) $telepon);
		$is_active = ((int) $is_active === 1) ? 1 : 0;

		if ($email === '' OR $nama === '') {
			return array(FALSE, '422|Email dan nama wajib diisi.');
		}
		if ( ! filter_var($email, FILTER_VALIDATE_EMAIL) OR strlen($email) > 190) {
			return array(FALSE, '422|Email tidak sah (maksimum 190 karakter).');
		}
		if (career_panjang($nama) > 150 OR career_ada_emoji($nama)) {
			return array(FALSE, '422|Nama maksimum 150 karakter dan tidak boleh berisi emoji.');
		}
		if ($telepon !== '' AND ! preg_match('/^[0-9+\-\(\) ]{5,30}$/', $telepon)) {
			return array(FALSE, '422|Nomor telepon tidak sah (5-30 karakter, angka/+-() spasi).');
		}

		$ada = $this->db->where('email', $email)
			->where('id_candidate !=', (int) $id_candidate)
			->count_all_results('career_candidates');
		if ($ada > 0) {
			return array(FALSE, '409|Email sudah terdaftar.');
		}

		$this->db->trans_begin();
		$this->db->where('id_candidate', (int) $id_candidate)
			->set('email', $email)
			->set('full_name', $nama)
			->set('is_active', $is_active);
		// Nonaktif kandidat aktif: sesi/API lama langsung mati (pola 6B.1).
		if ((int) $kandidat->is_active === 1 AND $is_active === 0) {
			$this->db->set('token_version', 'token_version + 1', FALSE);
		}
		$this->db->update('career_candidates');
		$err = (int) $this->db->error()['code'];

		// Telepon: profil bisa belum ada — update atau buat.
		$ada_profil = (int) $this->db->where('id_candidate', (int) $id_candidate)
			->count_all_results('career_candidate_profiles');
		if ($ada_profil > 0) {
			$this->db->where('id_candidate', (int) $id_candidate)
				->update('career_candidate_profiles', array(
					'phone' => $telepon !== '' ? $telepon : NULL,
				));
		} else {
			$this->db->insert('career_candidate_profiles', array(
				'id_candidate' => (int) $id_candidate,
				'phone'        => $telepon !== '' ? $telepon : NULL,
			));
		}

		if ($this->db->trans_status() === FALSE OR $err === 1062) {
			$this->db->trans_rollback();
			if ($err === 1062) {
				return array(FALSE, '409|Email sudah terdaftar.');
			}
			return array(FALSE, '500|Gagal menyimpan perubahan kandidat.');
		}
		$this->db->trans_commit();
		return array(TRUE, TRUE);
	}

	/**
	 * Hapus kandidat (perm career_candidate_delete) + seluruh data
	 * lamarannya (keputusan user 2026-11-10: tombol hapus selalu aktif,
	 * lamaran ikut dihapus — keputusan lama "jejak karier utuh" diganti).
	 * Cascade DB: career_applications dihapus dulu (anak: documents
	 * profile_snapshots requirements stages + evaluation_scores/
	 * selection_schedules ikut CASCADE); setelah itu kandidat (profil,
	 * candidate_items, notifications ikut CASCADE).
	 * KANDIDAT YANG SUDAH DIKONVERSI GURU (career_guru_link, FK RESTRICT
	 * ke lamaran dan kandidat) DITOLAK — data guru aktif menautkannya.
	 * return array(bool, payload) — gagal: 'kode|pesan', sukses: TRUE.
	 */
	public function hapus($id_candidate)
	{
		$id = (int) $id_candidate;
		$kandidat = $this->cari($id);
		if (!$kandidat) {
			return array(FALSE, '404|Kandidat tidak ditemukan.');
		}

		$ada_guru_link = (int) $this->db->where('id_candidate', $id)
			->count_all_results('career_guru_link');
		if ($ada_guru_link > 0) {
			return array(FALSE, '409|Kandidat sudah dikonversi menjadi guru — '
				. 'data guru aktif menautkannya (career_guru_link); hapus lewat '
				. 'modul guru bila perlu.');
		}

		// PII orphan fix: kumpulkan SEMUA file dokumen milik kandidat (join
		// via career_applications) SEBELUM delete; unlink di disk BARU
		// SETELAH transaksi commit sukses — DB gagal = disk tidak disentuh.
		$berkas = array();
		foreach ($this->db->select('d.file_path')
				->from('career_application_documents d')
				->join('career_applications a', 'a.id_application = d.id_application', 'inner')
				->where('a.id_candidate', $id)
				->get()->result() as $baris) {
			$rel = trim((string) $baris->file_path, '/\\');
			if ($rel !== '') {
				$berkas[] = $rel;
			}
		}

		$lamaran = (int) $this->db->where('id_candidate', $id)
			->count_all_results('career_applications');

		$this->db->trans_begin();
		// Race guard (dev): konversi oleh admin lain di sela guard & DELETE
		// memicu FK RESTRICT 1451; dengan db_debug aktif (ENVIRONMENT !=
		// production) itu jadi halaman raw 'Database Error Occurred'.
		// Matikan db_debug hanya untuk delete dalam transaksi ini supaya
		// 1451 terbaca dari error() dan dijawab 409 JSON rapi.
		$debug_lama = $this->db->db_debug;
		$this->db->db_debug = FALSE;
		// Anak career_applications semuanya FK ON DELETE CASCADE, jadi cukup hapus induk.
		if ($lamaran > 0) {
			$this->db->where('id_candidate', $id)
				->delete('career_applications');
		}
		$this->db->where('id_candidate', $id)
			->delete('career_candidates');
		$err = (int) $this->db->error()['code'];
		$this->db->db_debug = $debug_lama;
		if ($err === 1451) {
			$this->db->trans_rollback();
			return array(FALSE, '409|Kandidat sudah dikonversi menjadi pegawai/guru — '
				. 'data pegawai/guru aktif menautkannya; hapus lewat modul terkait bila perlu.');
		}
		if ($this->db->trans_status() === FALSE
			OR $this->db->affected_rows() < 1) {
			$this->db->trans_rollback();
			return array(FALSE, '500|Gagal menghapus kandidat.');
		}
		$this->db->trans_commit();

		// SETELAH commit sukses: hapus berkas dokumen di disk (pola
		// Acara::_remove). Skip bila file sudah hilang; unlink gagal
		// HANYA dicatat — tidak boleh fatal setelah DB sudah terhapus.
		$this->config->load('career', FALSE, TRUE);
		$base = rtrim((string) $this->config->item('career_upload_dir'), '/\\');
		$root = $base !== '' ? realpath(FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $base)) : FALSE;
		foreach ($berkas as $rel) {
			$full = realpath(FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $rel));
			// Path di DB HARUS di dalam career_upload_dir — tolak lainnya
			// (mirror career_stream_admin_document).
			if ($full === FALSE OR $root === FALSE
				OR strpos($full, $root . DIRECTORY_SEPARATOR) !== 0) {
				log_message('error', 'career_kandidat.hapus: path di luar storage, dilewati: ' . $rel);
				continue;
			}
			if (! is_file($full)) {
				continue; // sudah hilang — bukan kegagalan
			}
			if (! @unlink($full)) {
				log_message('error', 'career_kandidat.hapus: gagal unlink ' . $full);
			}
		}
		return array(TRUE, TRUE);
	}

	/**
	 * Toggle status aktif 1-klik (perm career_candidate_edit): delegasi ke
	 * ubah() dengan data kandidat yang sudah tersimpan — token_version +1
	 * bila menonaktifkan kandidat aktif tetap jalan dari SATU tempat.
	 * return array(bool, payload) — sama dengan ubah().
	 */
	public function set_aktif($id_candidate, $is_active)
	{
		$id = (int) $id_candidate;
		$kandidat = $this->cari($id);
		if (!$kandidat) {
			return array(FALSE, '404|Kandidat tidak ditemukan.');
		}
		$profil = $this->db->select('phone')
			->where('id_candidate', $id)
			->limit(1)
			->get('career_candidate_profiles')
			->row();
		return $this->ubah(
			$id,
			(string) $kandidat->email,
			(string) $kandidat->full_name,
			$profil !== NULL ? (string) $profil->phone : '',
			$is_active
		);
	}

	/**
	 * Profil PII lengkap utk halaman detail (perm career_kandidat_detail).
	 * TANPA password_hash — PII saja.
	 */
	public function profil_lengkap($id_candidate)
	{
		return $this->db->select('c.id_candidate, c.email, c.full_name, c.is_active,
				c.last_login_at, p.phone, p.place_of_birth, p.date_of_birth,
				p.gender, p.address, p.summary')
			->from('career_candidates c')
			->join('career_candidate_profiles p', 'p.id_candidate = c.id_candidate', 'left')
			->where('c.id_candidate', (int) $id_candidate)
			->limit(1)
			->get()
			->row();
	}

	/** Item profil (pendidikan/riwayat) milik kandidat. */
	public function item_profil($id_candidate)
	{
		return $this->db->where('id_candidate', (int) $id_candidate)
			->order_by('item_type', 'ASC')
			->order_by('display_order', 'ASC')
			->order_by('id_candidate_item', 'DESC')
			->get('career_candidate_items')
			->result();
	}

	/** Semua lamaran milik kandidat (halaman detail). */
	public function lamaran_kandidat($id_candidate)
	{
		return $this->db->select('a.id_application, a.status, a.created_at, a.submitted_at,
				j.title, j.job_type')
			->from('career_applications a')
			->join('career_job_postings j', 'j.id_job_posting = a.id_job_posting', 'left')
			->where('a.id_candidate', (int) $id_candidate)
			->order_by('a.id_application', 'DESC')
			->get()
			->result();
	}

	/**
	 * Info dokumen milik kandidat (via lamaran) utk halaman detail.
	 * INFO SAJA — unduh dokumen tetap lewat modul pelamar.
	 */
	public function dokumen_kandidat($id_candidate)
	{
		return $this->db->select('d.id_application, d.original_name, d.version,
				d.mime_type, d.file_size, d.uploaded_at')
			->from('career_application_documents d')
			->join('career_applications a', 'a.id_application = d.id_application', 'inner')
			->where('a.id_candidate', (int) $id_candidate)
			->order_by('d.uploaded_at', 'DESC')
			->order_by('d.id_application_document', 'DESC')
			->get()
			->result();
	}

	/**
	 * Export excel daftar kandidat (perm career_kandidat_export).
	 * Model ini TIDAK extend My_Model, jadi pola My_Model::export
	 * (library excel + PHPExcel_IOFactory Excel5) ditulis langsung di sini.
	 * Kolom: id, nama, email, telepon, status aktif, jumlah lamaran, login terakhir.
	 */
	public function export($filter = array())
	{
		$this->_where_filter($filter);
		$hasil = $this->db->select('c.id_candidate, c.full_name, c.email, p.phone,
				c.is_active,
				(SELECT COUNT(*) FROM career_applications a
				  WHERE a.id_candidate = c.id_candidate) AS jumlah_lamaran,
				c.last_login_at')
			->from('career_candidates c')
			->join('career_candidate_profiles p', 'p.id_candidate = c.id_candidate', 'left')
			->order_by('c.id_candidate', 'ASC')
			->get();

		$this->load->library('excel');
		$sheet = $this->excel->setActiveSheetIndex(0);

		$judul = array('ID', 'Nama', 'Email', 'Telepon', 'Status Aktif', 'Jumlah Lamaran', 'Login Terakhir');
		foreach ($judul as $i => $t) {
			$sheet->setCellValueByColumnAndRow($i, 1, $t);
		}

		$baris = 2;
		foreach ($hasil->result() as $d) {
			$sheet->setCellValueByColumnAndRow(0, $baris, (int) $d->id_candidate);
			$sheet->setCellValueByColumnAndRow(1, $baris, (string) $d->full_name);
			$sheet->setCellValueByColumnAndRow(2, $baris, (string) $d->email);
			$sheet->setCellValueByColumnAndRow(3, $baris, $d->phone !== NULL ? (string) $d->phone : '-');
			$sheet->setCellValueByColumnAndRow(4, $baris, (int) $d->is_active === 1 ? 'Aktif' : 'Nonaktif');
			$sheet->setCellValueByColumnAndRow(5, $baris, (int) $d->jumlah_lamaran);
			$sheet->setCellValueByColumnAndRow(6, $baris, $d->last_login_at !== NULL ? (string) $d->last_login_at : '-');
			$baris++;
		}

		$this->excel->getActiveSheet()->setTitle('Kandidat Karier');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename=kandidat-karier-' . date('Y-m-d') . '.xls');
		header('Cache-Control: max-age=0');
		header('Pragma: public');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}

	/** Hemat: kandidat yang belum pernah lamar tetap muncul (P3). */
	public function cari($id_candidate)
	{
		return $this->db->where('id_candidate', (int) $id_candidate)
			->get('career_candidates')->row();
	}

	/**
	 * Password acak server-side (6B.1): panjang 14, alfabet tanpa karakter
	 * ambigu, random_int per-posisi (CSPRNG).
	 */
	public function sandi_acak($panjang = 14)
	{
		$panjang = max(12, (int) $panjang);
		$n = strlen(self::ALFABET_SANDI);
		$s = '';
		for ($i = 0; $i < $panjang; $i++) {
			$s .= self::ALFABET_SANDI[random_int(0, $n - 1)];
		}
		return $s;
	}

	/**
	 * Reset password D2: buat password server, hash PASSWORD_BCRYPT,
	 * token_version+1 DALAM UPDATE YANG SAMA (sesi/API lama mati),
	 * reset hitungan gagal login kandidat + baris attempt 'login'
	 * milik email kandidat itu saja (career_login_attempts).
	 * return array(bool, payload) — payload password plaintext SEKALI di
	 * sini; controller yang mengeluarkannya ke respons (tidak di-audit/log).
	 */
	public function reset_password($id_candidate)
	{
		$kandidat = $this->cari($id_candidate);
		if (!$kandidat) {
			return array(FALSE, '404|Kandidat tidak ditemukan.');
		}

		$sandi   = $this->sandi_acak(14);
		$hash    = password_hash($sandi, PASSWORD_BCRYPT);
		$k	= (string) $kandidat->email;

		$this->db->trans_begin();
		$this->db->where('id_candidate', $id_candidate)
			->set('password_hash', $hash)
			->set('token_version', 'token_version + 1', FALSE)
			->set('failed_login_count', 0)
			->set('updated_at', date('Y-m-d H:i:s'))
			->update('career_candidates');
		// (6B.1) hapus percobaan login GAGAL milik EMAIL kandidat ini saja —
		// bukan baris pengguna lain; jendela rate-limit login langsung beres.
		$this->db->where('email', $k)
			->where('attempt_type', 'login')
			->where('succeeded', 0)
			->delete('career_login_attempts');
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array(FALSE, '500|Gagal menyimpan password baru.');
		}
		$this->db->trans_commit();
		return array(TRUE, array('password' => $sandi));
	}
}
