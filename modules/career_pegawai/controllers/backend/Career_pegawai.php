<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
*| --------------------------------------------------------------------------
*| Career Pegawai Controller (Fase PEGAWAI)
*| --------------------------------------------------------------------------
*| Konversi pelamar diterima (status=accepted) di lowongan job_type=karyawan
*| menjadi baris pegawai + career_pegawai_link.
*| SALIN (BUKAN memindah) data kandidat ke tabel pegawai; data karier
*| + dokumen lamaran tetap UTUH di modul karier.
*|
*| Izin: career_pelamar_to_pegawai (konversi) + career_pegawai_list (list).
*| Tombol konversi di panel Pelamar mengikuti pola career_guru — ditambah
*| oleh worker/Leader lain di modul career_pelamar (di luar batas area ini).
*|
*| TIDAK dalam lingkup fase ini (open decision):
*|  - akun login pegawai (password/email_ms_office) & notifikasi kandidat
*|  - pembalikan otomatis (rollback manual via SQL bila pegawai belum dipakai)
*/
class Career_pegawai extends Admin
{

	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_career_pegawai');
		$this->load->helper('career_core/career_core');
	}

	/**
	 * GET administrator/career_pegawai — daftar pelamar accepted lowongan
	 * job_type=karyawan, filter status konversi + paging server-side.
	 */
	public function index($offset = 0)
	{
		$this->is_allowed('career_pegawai_list');

		// 'belum' (default) = belum dikonversi, 'semua', 'sudah' = sudah dikonversi.
		$filter_konversi = (string) $this->input->get('konversi');
		if ( ! in_array($filter_konversi, array('belum', 'semua', 'sudah'), TRUE)) {
			$filter_konversi = 'belum';
		}
		$this->data['konversi'] = $filter_konversi;

		$this->data['baris'] = $this->model_career_pegawai->pelamar_karyawan(
			$filter_konversi, $this->limit_page, max(0, (int) $offset));
		$this->data['jumlah'] = $this->model_career_pegawai->pelamar_karyawan_count($filter_konversi);

		$config = array(
			'base_url'           => 'administrator/career_pegawai/index/',
			'total_rows'         => $this->data['jumlah'],
			'per_page'           => $this->limit_page,
			'uri_segment'        => 4,
			'reuse_query_string' => TRUE, // pertahankan ?konversi=
		);
		$this->data['pagination'] = $this->pagination($config);

		// Izin konversi dihitung di controller — view tidak boleh manggil is_allowed.
		$this->data['bisa_konversi'] = $this->is_allowed('career_pelamar_to_pegawai', false);

		$this->template->title('Pelamar Karyawan (Konversi Ke Pegawai)');
		$this->render('backend/standart/administrator/career_pegawai/list', $this->data);
	}

	/** GET administrator/career_pegawai/konversi/{id_application} */
	public function konversi($id_application)
	{
		$this->is_allowed('career_pelamar_to_pegawai');

		$id_application = (int) $id_application;
		$app = $this->db->select('ap.id_application, ap.status, ap.id_candidate, ap.submitted_at,'
				. ' jp.job_type, jp.title AS judul_lowongan, c.full_name, c.email')
			->from('career_applications ap')
			->join('career_candidates c', 'c.id_candidate = ap.id_candidate', 'INNER')
			->join('career_job_postings jp', 'jp.id_job_posting = ap.id_job_posting', 'INNER')
			->where('ap.id_application', $id_application)
			->limit(1)
			->get()
			->row();

		if ( ! $app) {
			set_message('Lamaran tidak ditemukan.', 'error');
			redirect('administrator/career_pelamar');
		}

		if ($app->status !== 'accepted') {
			set_message('Hanya lamaran dengan status Diterima yang dapat dikonversi.', 'error');
			redirect('administrator/career_pelamar/view/' . $id_application);
		}

		if ($app->job_type !== 'karyawan') {
			set_message('Hanya pelamar lowongan KARYAWAN yang dapat dikonversi ke pegawai '
				. '(lowongan guru diproses lewat modul career_guru).', 'error');
			redirect('administrator/career_pelamar/view/' . $id_application);
		}

		if ($this->model_career_pegawai->link_lamaran($id_application)) {
			set_message('Lamaran ini sudah dikonversi menjadi pegawai.', 'error');
			redirect('administrator/career_pelamar/view/' . $id_application);
		}

		$this->data['app']                = $app;
		$this->data['profil']             = $this->model_career_pegawai->profil($app->id_candidate);
		$this->data['pendidikan_terbaru'] = $this->model_career_pegawai->pendidikan_terbaru($app->id_candidate);
		$this->data['posisi']             = $this->db->order_by('nama', 'ASC')->get('posisi_pegawai')->result();

		$this->template->title('Konversi Pelamar Ke Pegawai');
		$this->render('backend/standart/administrator/career_pegawai/konversi_form', $this->data);
	}

	/**
	 * POST administrator/career_pegawai/konversi_simpan/{id_application}
	 * Race dua admin: tepat satu 200, yang lain gagal "sudah dikonversi"
	 * (FOR UPDATE + UNIQUE career_pegawai_link.id_application).
	 */
	public function konversi_simpan_post($id_application)
	{
		if (!$this->is_allowed('career_pelamar_to_pegawai', false)) {
			echo json_encode(array(
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access'),
			));
			exit;
		}

		/* POST + CSRF (token per-sesi helper career_core). */
		if ((string) $this->input->method() !== 'post' || ! career_csrf_ok()) {
			echo json_encode(array('success' => false, 'message' => 'Permintaan tidak sah (CSRF).'));
			exit;
		}

		$id_application = (int) $id_application;

		/* ---- Validasi bentuk di LUAR transaksi -------------------------------- */
		$post = (object) array(
			'emp_code'            => trim(strip_tags((string) $this->input->post('emp_code'))),
			'email'               => trim(strip_tags((string) $this->input->post('email'))),
			'id_posisi'           => (int) $this->input->post('id_posisi'),
			'status_kepegawaian'  => trim(strip_tags((string) $this->input->post('status_kepegawaian'))),
			'unit'                => trim(strip_tags((string) $this->input->post('unit'))),
			'pendidikan_terakhir' => trim(strip_tags((string) $this->input->post('pendidikan_terakhir'))),
			'universitas'         => trim(strip_tags((string) $this->input->post('universitas'))),
			'jurusan'             => trim(strip_tags((string) $this->input->post('jurusan'))),
			'tahun_lulus'         => (int) $this->input->post('tahun_lulus'),
		);

		$galat = array();

		if ($post->emp_code === '') {
			$galat[] = 'Emp code wajib diisi.';
		}
		if ($post->email !== '' && ! filter_var($post->email, FILTER_VALIDATE_EMAIL)) {
			$galat[] = 'Email tidak valid.';
		}

		if ($post->id_posisi < 1) {
			$galat[] = 'Posisi wajib dipilih.';
		} else if ( ! $this->db->where('id_posisi', $post->id_posisi)
			->limit(1)->get('posisi_pegawai')->row()) {
			$galat[] = 'Posisi tidak valid di tabel posisi_pegawai.';
		}

		if ($galat) {
			echo json_encode(array('success' => false, 'message' => implode(' ', $galat)));
			exit;
		}

		/* ---- Mulai trans — kunci lamaran utk race dua admin ------------------- */
		$this->db->trans_begin();

		$app = $this->model_career_pegawai->kunci_lamaran($id_application);
		if ( ! $app) {
			$this->db->trans_rollback();
			echo json_encode(array('success' => false, 'message' => 'Lamaran tidak ditemukan.'));
			exit;
		}

		if ($app->status !== 'accepted') {
			$this->db->trans_rollback();
			echo json_encode(array('success' => false,
				'message' => 'Hanya lamaran dengan status Diterima yang dapat dikonversi.'));
			exit;
		}

		if ($app->job_type !== 'karyawan') {
			$this->db->trans_rollback();
			echo json_encode(array('success' => false,
				'message' => 'Hanya pelamar lowongan KARYAWAN yang dapat dikonversi ke pegawai.'));
			exit;
		}

		$link_baru = $this->model_career_pegawai->link_lamaran($id_application);
		if ($link_baru) {
			$this->db->trans_complete();
			echo json_encode(array('success' => false,
				'message' => 'Lamaran ini sudah dikonversi menjadi pegawai (oleh admin lain).',
				'id_pegawai' => (int) $link_baru->id_pegawai));
			exit;
		}

		if ($this->model_career_pegawai->link_kandidat($app->id_candidate, $id_application)) {
			$this->db->trans_rollback();
			echo json_encode(array('success' => false,
				'message' => 'Kandidat yang sama punya lamaran lain yang sudah dikonversi — satu pegawai per kandidat.'));
			exit;
		}

		/* ---- Anti-dup pegawai: emp_code & email unik di tabel pegawai --------- */
		foreach (array('emp_code' => $post->emp_code, 'email' => $post->email) as $field => $nilai) {
			$dup = $this->model_career_pegawai->dup_pegawai($field, $nilai);
			if ($dup) {
				$this->db->trans_rollback();
				echo json_encode(array('success' => false,
					'message' => ucfirst($field) . ' "' . $nilai . '" sudah dipakai pegawai lain (#'
						. (int) $dup->id_pegawai . ' ' . $dup->nama_selain . ') — perbaiki dulu di form konversi.'));
				exit;
			}
		}

		/* ---- Pembekal pegawai -------------------------------------------------- */
		$profil = $this->model_career_pegawai->profil($app->id_candidate);

		$data_pegawai = array(
			'nama_lengkap'       => trim($app->full_name),
			'email'              => $post->email,
			'emp_code'           => $post->emp_code,
			'id_posisi'          => $post->id_posisi,
			'status_kepegawaian' => $post->status_kepegawaian,
			'unit'               => $post->unit,
			'pendidikan_terakhir'=> $post->pendidikan_terakhir,
			'universitas'        => $post->universitas,
			'jurusan'            => $post->jurusan,
			'tahun_lulus'        => $post->tahun_lulus > 0 ? $post->tahun_lulus : NULL,
			// Pemetaan dari profil kandidat (server-side, SALIN bukan pindah):
			'tempat_lahir'       => $profil ? (string) $profil->place_of_birth : NULL,
			'tgl_lahir'          => $profil && $profil->date_of_birth ? (string) $profil->date_of_birth : NULL,
			'jenis_kelamin'      => $profil ? ($profil->gender === 'male' ? 'L' : ($profil->gender === 'female' ? 'P' : NULL)) : NULL,
			'alamat'             => $profil ? (string) $profil->address : NULL,
			'no_telp'            => $profil ? substr((string) $profil->phone, 0, 25) : NULL,
		);

		$id_pegawai = $this->model_career_pegawai->insert_pegawai($data_pegawai);

		if ($id_pegawai <= 0) {
			$this->db->trans_rollback();
			echo json_encode(array('success' => false,
				'message' => 'Gagal menyimpan data pegawai — coba lagi.'));
			exit;
		}

		$snapshot = array(
			'id_pegawai'     => $id_pegawai,
			'emp_code'       => $post->emp_code,
			'id_posisi'      => $post->id_posisi,
			'nama_lengkap'   => $data_pegawai['nama_lengkap'],
			'email'          => $post->email,
			'id_job_posting' => (int) $app->id_job_posting,
			'judul_lowongan' => $app->judul_lowongan,
			'tanggal_kirim'  => $app->submitted_at,
		);

		$id_link = $this->model_career_pegawai->insert_link(array(
			'id_application' => $id_application,
			'id_candidate'   => $app->id_candidate,
			'id_pegawai'     => $id_pegawai,
			'converted_by'   => $this->session->userdata('id'),
			'snapshot_json'  => json_encode($snapshot, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE),
		));

		if ($id_link <= 0) {
			$this->db->trans_rollback();
			echo json_encode(array('success' => false,
				'message' => 'Gagal menyimpan link konversi — data pegawai dibatalkan (rollback).'));
			exit;
		}

		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			echo json_encode(array('success' => false,
				'message' => 'Gagal transaksi konversi — dibatalkan.'));
			exit;
		}

		/* ---- Audit SETELAH trans sukses ---------------------------------------- */
		career_audit('application.convert_to_pegawai', 'career_application', $id_application, array(
			'id_pegawai' => $id_pegawai,
			'id_link'    => $id_link,
			'emp_code'   => $post->emp_code,
		));

		echo json_encode(array(
			'success'  => true,
			'message'  => 'Lamaran dikonversi menjadi pegawai #' . $id_pegawai . '.',
			'redirect' => base_url('administrator/pegawai/view/' . $id_pegawai),
		));
		exit;
	}

	/** GET administrator/career_pegawai/cek_link/{id_application} — baca status link. */
	public function cek_link($id_application)
	{
		$this->is_allowed('career_pegawai_list');

		$link = $this->model_career_pegawai->link_lamaran((int) $id_application);
		if ( ! $link) {
			echo json_encode(array('success' => false, 'message' => 'Belum dikonversi.'));
			exit;
		}
		echo json_encode(array(
			'success'      => true,
			'id_pegawai'   => (int) $link->id_pegawai,
			'converted_at' => $link->converted_at,
		));
		exit;
	}
}
