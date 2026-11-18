<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model konversi pelamar accepted (lowongan job_type=karyawan) → pegawai.
 *
 * Pola transaksi: dipanggil dari controller yang sudah trans_begin(); semua
 * query memakai satu koneksi ($this->db). SELECT FOR UPDATE dijalankan di
 * kunci_lamaran() supaya race dua admin hanya menghasilkan tepat satu baris
 * pegawai + satu baris career_pegawai_link (UNIQUE id_application).
 */
class Model_career_pegawai extends CI_Model
{

	/** Kunci lamaran + kandidat + lowongan untuk trans (SELECT FOR UPDATE). */
	public function kunci_lamaran($id_application)
	{
		return $this->db->query(
		'SELECT ap.id_application, ap.status, ap.id_candidate, ap.submitted_at,'
		. ' ap.id_job_posting, c.full_name, c.email,'
		. ' jp.job_type, jp.title AS judul_lowongan'
		. ' FROM career_applications ap'
		. ' JOIN career_candidates c ON c.id_candidate = ap.id_candidate'
		. ' JOIN career_job_postings jp ON jp.id_job_posting = ap.id_job_posting'
		. ' WHERE ap.id_application = ? FOR UPDATE',
		array((int) $id_application)
	)->row();
	}

	/** Cari link konversi yang sudah ada untuk lamaran ini. */
	public function link_lamaran($id_application)
	{
		return $this->db->where('id_application', (int) $id_application)
			->limit(1)
			->get('career_pegawai_link')
			->row();
	}

	/** Cari link konversi untuk kandidat yang sama (satu pegawai/link per kandidat). */
	public function link_kandidat($id_candidate, $kecuali_application = NULL)
	{
		$this->db->where('id_candidate', (int) $id_candidate);
		if ($kecuali_application) {
			$this->db->where('id_application !=', (int) $kecuali_application);
		}
		return $this->db->limit(1)->get('career_pegawai_link')->row();
	}

	/** Profil kandidat (phone/place/date/gender/summary/address). */
	public function profil($id_candidate)
	{
		return $this->db->select('phone, place_of_birth, date_of_birth, gender, address, summary')
			->where('id_candidate', (int) $id_candidate)
			->limit(1)
			->get('career_candidate_profiles')
			->row();
	}

	/** Pendidikan terbaru kandidat (end_date DESC, id DESC). */
	public function pendidikan_terbaru($id_candidate)
	{
		return $this->db->where('item_type', 'education')
			->where('id_candidate', (int) $id_candidate)
			->order_by('end_date', 'DESC')
			->order_by('id_candidate_item', 'DESC')
			->limit(1)
			->get('career_candidate_items')
			->row();
	}

	/**
	 * Anti-dup pegawai: bidang unik emp_code / email di tabel pegawai
	 * (TIDAK ada index unik di DB — divalidasi aplikasi, seperti pola guru).
	 * $field di-whitelist; return baris pegawai lain yang memakai nilai itu,
	 * atau NULL bila bebas. Hanya pegawai aktif (deleted_at IS NULL).
	 */
	public function dup_pegawai($field, $nilai)
	{
		$whitelist = array('emp_code', 'email');
		if ( ! in_array($field, $whitelist, TRUE)) { return NULL; }

		$nilai = trim((string) $nilai);
		if ($nilai === '') { return NULL; }

		return $this->db->query(
			'SELECT id_pegawai, COALESCE(nama_lengkap, \'\') AS nama_selain'
			. ' FROM pegawai WHERE ' . $field . ' = ? AND deleted_at IS NULL LIMIT 1',
			array($nilai)
		)->row();
	}

	/** Insert baris pegawai; return (int) id_pegawai. */
	public function insert_pegawai($data)
	{
		$defaults = array(
			'nik'            => NULL,
			'npp'            => NULL,
			'no_kk'          => NULL,
			'npwp'           => NULL,
			'agama'          => NULL,
			'status_menikah' => NULL,
			'jumlah_anak'    => NULL,
			'id_mapel'       => NULL,
			'informasi_kepala_pimpinan' => NULL,
			'keterangan_jabatan'        => NULL,
			'jam_ajar'       => NULL,
			'password'       => NULL,
			'email_ms_office'=> NULL,
			'presensi_role'  => NULL,
			'foto_profil'    => '',
			'slip_gaji'      => NULL,
			'device_id'      => NULL,
			'deleted_at'     => NULL,
			'token'          => NULL,
			'token_expired'  => NULL,
		);
		$data = array_merge($defaults, $data);
		$this->db->insert('pegawai', $data);

		return (int) $this->db->insert_id();
	}

	/** Insert baris link konversi career_pegawai_link. */
	public function insert_link($data)
	{
		$this->db->insert('career_pegawai_link', $data);
		return (int) $this->db->insert_id();
	}

	/**
	 * Daftar pelamar accepted di lowongan job_type=karyawan, LEFT JOIN
	 * career_pegawai_link. $filter_konversi: 'belum' (default, tanpa link),
	 * 'semua', 'sudah' (punya link). Paging server-side.
	 */
	public function pelamar_karyawan($filter_konversi = 'belum', $limit = 10, $offset = 0)
	{
		$sql = 'SELECT ap.id_application, ap.status, ap.submitted_at, ap.id_candidate,'
			. ' c.full_name, c.email, jp.title AS judul_lowongan,'
			. ' l.id_link, l.id_pegawai, l.converted_at'
			. ' FROM career_applications ap'
			. ' JOIN career_candidates c ON c.id_candidate = ap.id_candidate'
			. ' JOIN career_job_postings jp ON jp.id_job_posting = ap.id_job_posting'
			. ' LEFT JOIN career_pegawai_link l ON l.id_application = ap.id_application'
			. " WHERE jp.job_type = 'karyawan' AND ap.status = 'accepted'";

		if ($filter_konversi === 'sudah') {
			$sql .= ' AND l.id_link IS NOT NULL';
		} else if ($filter_konversi !== 'semua') {
			$sql .= ' AND l.id_link IS NULL';
		}

		$sql .= ' ORDER BY ap.id_application DESC LIMIT ? OFFSET ?';

		return $this->db->query($sql, array((int) $limit, (int) $offset))->result();
	}

	/** Hitung total baris pelamar_karyawan() utk pagination. */
	public function pelamar_karyawan_count($filter_konversi = 'belum')
	{
		$sql = 'SELECT COUNT(*) n'
			. ' FROM career_applications ap'
			. ' JOIN career_job_postings jp ON jp.id_job_posting = ap.id_job_posting'
			. ' LEFT JOIN career_pegawai_link l ON l.id_application = ap.id_application'
			. " WHERE jp.job_type = 'karyawan' AND ap.status = 'accepted'";

		if ($filter_konversi === 'sudah') {
			$sql .= ' AND l.id_link IS NOT NULL';
		} else if ($filter_konversi !== 'semua') {
			$sql .= ' AND l.id_link IS NULL';
		}

		$row = $this->db->query($sql)->row();

		return $row ? (int) $row->n : 0;
	}
}
