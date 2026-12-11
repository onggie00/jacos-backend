<?php
defined('BASEPATH') or exit('No direct script access allowed');
require FCPATH . '/application/controllers/apiapp/phpmailer/PHPMailerAutoload.php';
ob_start();

/**
 *| --------------------------------------------------------------------------
 *| Siswa Sd Controller
 *| --------------------------------------------------------------------------
 *| Siswa Sd site
 *|
 */
class Siswa_sd extends Admin
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('model_siswa_sd');
		$this->lang->load('web_lang', $this->current_lang);
		$this->load->helper('akun_password_helper');
	}

	/**
	 * show all Siswa Sds
	 *
	 * @var $offset String
	 */
	public function index($offset = 0)
	{
		$this->is_allowed('siswa_sd_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');
		$sort 	= $this->input->get('s');
		$sort_type 	= $this->input->get('d');
		$limit = 20;
		// dd($offset);
		$this->data['siswa_sds'] = $this->model_siswa_sd->get($filter, $field, $limit, $offset, [], $sort, $sort_type);
		$this->data['siswa_sd_counts'] = $this->model_siswa_sd->count_all($filter, $field);
		
		// Info box data
		$this->data['total_daftar'] = $this->mymodel->withquery('SELECT COUNT(*) AS cnt FROM siswa_sd', 'row')->cnt;
		$this->data['total_aktif'] = $this->mymodel->withquery('SELECT COUNT(*) AS cnt FROM siswa_sd_aktif', 'row')->cnt;
		$tahun_ajaran_aktif = $this->mymodel->withquery('SELECT id_tahun_ajaran, label FROM tahun_ajaran ORDER BY id_tahun_ajaran DESC LIMIT 1', 'row');
		$this->data['tahun_ajaran_aktif'] = $tahun_ajaran_aktif;
		if ($tahun_ajaran_aktif) {
			$id_ta = $tahun_ajaran_aktif->id_tahun_ajaran;
			$this->data['total_daftar_ta'] = $this->mymodel->withquery('SELECT COUNT(*) AS cnt FROM siswa_sd WHERE id_siswa_sd IN (SELECT id_siswa_sd FROM siswa_sd_aktif WHERE id_tahun_ajaran = ' . (int)$id_ta . ')', 'row')->cnt;
			$this->data['total_aktif_ta'] = $this->mymodel->withquery('SELECT COUNT(*) AS cnt FROM siswa_sd_aktif WHERE id_tahun_ajaran = ' . (int)$id_ta, 'row')->cnt;
		} else {
			$this->data['total_daftar_ta'] = 0;
			$this->data['total_aktif_ta'] = 0;
		}

		$config = [
			'base_url'     => 'administrator/siswa_sd/index/',
			'total_rows'   => $this->model_siswa_sd->count_all($filter, $field),
			'per_page'     => $limit,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Siswa SD List');
		$this->render('backend/standart/administrator/siswa_sd/siswa_sd_list', $this->data);
	}

	/**
	 * Add new siswa_sds
	 *
	 */
	public function add()
	{
		$this->is_allowed('siswa_sd_add');

		$this->template->title('Siswa SD New');
		$this->render('backend/standart/administrator/siswa_sd/siswa_sd_add', $this->data);
	}

	/**
	 * Add New Siswa Sds
	 *
	 * @return JSON
	 */
	public function add_save()
	{
		if (!$this->is_allowed('siswa_sd_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
			]);
			exit;
		}

		$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'trim|required');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('email_ms_office', 'Email Ms. Office', 'trim|max_length[255]');
		$this->form_validation->set_rules('nisn', 'NISN', 'trim|required|max_length[30]');
		$this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'trim|required|max_length[100]|alpha');
		$this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'trim|required');
		$this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'trim|required');
		$this->form_validation->set_rules('agama', 'Agama', 'trim|required|max_length[20]');
		$this->form_validation->set_rules('email_ms_office_ortu', 'Email Ms. Office Ortu', 'trim|max_length[255]');
		$this->form_validation->set_rules('nama_ibu', 'Nama Ibu', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('pekerjaan_ibu', 'Pekerjaan Ibu', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('notelp_ibu', 'No. Telepon Ibu', 'trim|required|max_length[14]');
		$this->form_validation->set_rules('nama_ayah', 'Nama Ayah', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('pekerjaan_ayah', 'Pekerjaan Ayah', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('notelp_ayah', 'No. Telepon Ayah', 'trim|required|max_length[14]');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
		$this->form_validation->set_rules('provinsi', 'Provinsi', 'trim|required');
		$this->form_validation->set_rules('kelurahan', 'Kelurahan', 'trim|required|max_length[11]');
		$this->form_validation->set_rules('kecamatan', 'Kecamatan', 'trim|required|max_length[11]');
		$this->form_validation->set_rules('kota', 'Kota', 'trim|required|max_length[11]');
		$this->form_validation->set_rules('kode_pos', 'Kode Pos', 'trim|required|max_length[8]');
		$this->form_validation->set_rules('sekolah_asal', 'Sekolah Asal', 'trim|required');
		//$this->form_validation->set_rules('siswa_sd_foto_peserta_name', 'Foto Peserta', 'trim|required');
		//$this->form_validation->set_rules('siswa_sd_akte_lahir_name', 'Akte Lahir', 'trim|required');
		//$this->form_validation->set_rules('siswa_sd_kartu_keluarga_name', 'Kartu Keluraga', 'trim|required');
		$this->form_validation->set_rules('sumber_informasi', 'Sumber Informasi', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('alasan_tertarik', 'Alasan Tertarik', 'trim|max_length[255]');
		$this->form_validation->set_rules('is_mutasi', 'Mutasi?', 'trim|required');
		$this->form_validation->set_rules('kelas_mutasi', 'Kelas Mutasi', 'trim|max_length[11]');
		$this->form_validation->set_rules('status_lulus', 'Status Lulus', 'trim|required');
		$this->form_validation->set_rules('va_number', 'Virtual Account', 'trim');
		// $this->form_validation->set_rules('provinsi_sekolah', 'Provinsi Sekolah Asal', 'trim|required');
		// $this->form_validation->set_rules('kota_sekolah', 'Kota Sekolah Asal', 'trim|required');
		// $this->form_validation->set_rules('kecamatan_sekolah', 'Kecamatan Sekolah Asal', 'trim|required');
		// $this->form_validation->set_rules('kelurahan_sekolah', 'Kelurahan Sekolah Asal', 'trim|required');

		if ($this->form_validation->run()) {
			$siswa_sd_foto_peserta_uuid = $this->input->post('siswa_sd_foto_peserta_uuid');
			$siswa_sd_foto_peserta_name = $this->input->post('siswa_sd_foto_peserta_name');
			$siswa_sd_akte_lahir_uuid = $this->input->post('siswa_sd_akte_lahir_uuid');
			$siswa_sd_akte_lahir_name = $this->input->post('siswa_sd_akte_lahir_name');
			$siswa_sd_kartu_keluarga_uuid = $this->input->post('siswa_sd_kartu_keluarga_uuid');
			$siswa_sd_kartu_keluarga_name = $this->input->post('siswa_sd_kartu_keluarga_name');

			$save_data = [
				'nama_lengkap' => ucwords($this->input->post('nama_lengkap')),
				'email' => $this->input->post('email'),
				'email_ms_office' => $this->input->post('email_ms_office'),
				'nisn' => $this->input->post('nisn'),
				'npsn' => $this->input->post('npsn'),
				'tempat_lahir' => $this->input->post('tempat_lahir'),
				'tgl_lahir' => $this->input->post('tgl_lahir'),
				'jenis_kelamin' => $this->input->post('jenis_kelamin'),
				'agama' => $this->input->post('agama'),
				'email_ms_office_ortu' => $this->input->post('email_ms_office_ortu'),
				'nama_ibu' => $this->input->post('nama_ibu'),
				'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
				'notelp_ibu' => $this->input->post('notelp_ibu'),
				'nama_ayah' => $this->input->post('nama_ayah'),
				'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
				'notelp_ayah' => $this->input->post('notelp_ayah'),
				'alamat' => $this->input->post('alamat'),
				'provinsi' => $this->input->post('provinsi'),
				'kelurahan' => $this->input->post('kelurahan'),
				'kecamatan' => $this->input->post('kecamatan'),
				'kota' => $this->input->post('kota'),
				'kode_pos' => $this->input->post('kode_pos'),
				'sekolah_asal' => $this->input->post('sekolah_asal'),
				'sumber_informasi' => $this->input->post('sumber_informasi'),
				'alasan_tertarik' => $this->input->post('alasan_tertarik'),
				'is_mutasi' => $this->input->post('is_mutasi'),
				'kelas_mutasi' => $this->input->post('kelas_mutasi'),
				'status_lulus' => $this->input->post('status_lulus'),
				'va_number' => $this->input->post('va_number'),
				// 'provinsi_sekolah' => $this->input->post('provinsi_sekolah'),
				// 'kota_sekolah' => $this->input->post('kota_sekolah'),
				// 'kecamatan_sekolah' => $this->input->post('kecamatan_sekolah'),
				// 'kelurahan_sekolah' => $this->input->post('kelurahan_sekolah'),
				'password' => jacos_hash_password($this->input->post('password')),
				'password_ortu' => jacos_hash_password($this->input->post('password_ortu')),
			];

			if (!is_dir(FCPATH . '/uploads/siswa_sd/')) {
				mkdir(FCPATH . '/uploads/siswa_sd/');
			}

			if (!empty($siswa_sd_foto_peserta_name)) {
				$siswa_sd_foto_peserta_name_copy = date('YmdHis') . '-' . $siswa_sd_foto_peserta_name;

				rename(
					FCPATH . 'uploads/tmp/' . $siswa_sd_foto_peserta_uuid . '/' . $siswa_sd_foto_peserta_name,
					FCPATH . 'uploads/siswa_sd/' . $siswa_sd_foto_peserta_name_copy
				);

				if (!is_file(FCPATH . '/uploads/siswa_sd/' . $siswa_sd_foto_peserta_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file fp'
					]);
					exit;
				}

				$save_data['foto_peserta'] = $siswa_sd_foto_peserta_name_copy;
			}

			if (!empty($siswa_sd_akte_lahir_name)) {
				$siswa_sd_akte_lahir_name_copy = date('YmdHis') . '-' . $siswa_sd_akte_lahir_name;

				rename(
					FCPATH . 'uploads/tmp/' . $siswa_sd_akte_lahir_uuid . '/' . $siswa_sd_akte_lahir_name,
					FCPATH . 'uploads/siswa_sd/' . $siswa_sd_akte_lahir_name_copy
				);

				if (!is_file(FCPATH . '/uploads/siswa_sd/' . $siswa_sd_akte_lahir_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file al'
					]);
					exit;
				}

				$save_data['akte_lahir'] = $siswa_sd_akte_lahir_name_copy;
			}

			if (!empty($siswa_sd_kartu_keluarga_name)) {
				$siswa_sd_kartu_keluarga_name_copy = date('YmdHis') . '-' . $siswa_sd_kartu_keluarga_name;

				rename(
					FCPATH . 'uploads/tmp/' . $siswa_sd_kartu_keluarga_uuid . '/' . $siswa_sd_kartu_keluarga_name,
					FCPATH . 'uploads/siswa_sd/' . $siswa_sd_kartu_keluarga_name_copy
				);

				if (!is_file(FCPATH . '/uploads/siswa_sd/' . $siswa_sd_kartu_keluarga_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file kk'
					]);
					exit;
				}

				$save_data['kartu_keluarga'] = $siswa_sd_kartu_keluarga_name_copy;
			}

						$save_data['is_login_app'] = $this->input->post('is_login_app') ? 1 : 0;

			$save_data['is_login_app_ortu'] = $this->input->post('is_login_app_ortu') ? 1 : 0;
			$save_siswa_sd = $this->model_siswa_sd->store($save_data);

			if ($save_siswa_sd) {
				//CREATE TRANSAKSI LUNAS
				$no_transaksi = "JI-SD-" . date("Ymd") . "-" . $save_siswa_sd;
				//get biaya pendaftaran
				$get_biaya = $this->mymodel->getbywhere("biaya_pendaftaran", "jenjang", "SD", "row");
				$total_biaya = reg_fee_bayar($get_biaya)["nominal_bayar"]; // Fase 1: helper reg fee (diskon hanya SD)
				$data_transaksi = array(
					"no_transaksi" => $no_transaksi,
					"nama_bank" => 'BNI',
					"user_email" => $this->input->post('email'),
					"user_name" => $this->input->post('nama_lengkap'),
					"user_phone" => "",
					"description" => "Tagihan Pendaftaran SD a.n " . strtoupper($this->input->post('nama_lengkap')),
					"id_biaya_pendaftaran" => $get_biaya->id_biaya_pendaftaran,
					"total_biaya" => $total_biaya,
					"status_transaksi" => "1",
					"created_at" => date("Y-m-d H:i:s"),
					"expired_datetime" => date("Y-m-d H:i:s", strtotime("+3 days"))
				);
				$id_transaksi = $this->mymodel->insertid("transaksi", $data_transaksi);
				$this->mymodel->update("siswa_sd", array("no_transaksi" => $no_transaksi), "id_siswa_sd", $save_siswa_sd);
			}

			if ($save_siswa_sd) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_siswa_sd;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/siswa_sd/edit/' . $save_siswa_sd, 'Edit Siswa Sd'),
						anchor('administrator/siswa_sd', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
							anchor('administrator/siswa_sd/edit/' . $save_siswa_sd, 'Edit Siswa Sd')
						]),
						'success'
					);

					$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/siswa_sd');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/siswa_sd');
				}
			}
		} else {
			$this->data['success'] = false;
			$this->data['message'] = 'Opss validation failed';
			$this->data['errors'] = $this->form_validation->error_array();
		}

		echo json_encode($this->data);
	}

	/**
	 * Update view Siswa Sds
	 *
	 * @var $id String
	 */
	public function edit($id)
	{
		$this->is_allowed('siswa_sd_update');
		// ponytail: join duplikat kolom id_siswa_sd menimpa id asli dgn NULL — pilih eksplisit
		$this->db->select('siswa_sd.*');
		$this->db->join('status_daftar_ulang_sd daftar_ulang', 'daftar_ulang.id_siswa_sd = siswa_sd.id_siswa_sd', 'LEFT');
		$this->data['siswa_sd'] = $this->model_siswa_sd->find($id);

		// dd($this->create_billing('development', 50000, '19212192-tesA', array("nama" => 'COBA PARTIAL PAY', "email" => $this->data['siswa_sd']->email, "va_number" => '9881611323010669')));
		// dd($this->inquiry_billing('development','19212192-tesA'));
		$this->template->title('Siswa SD Update');
		$this->render('backend/standart/administrator/siswa_sd/siswa_sd_update', $this->data);
	}

	/**
	 * Update Siswa Sds
	 *
	 * @var $id String
	 */
	public function edit_save($id)
	{
		if (!$this->is_allowed('siswa_sd_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
			]);
			exit;
		}

		$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'trim');
		$this->form_validation->set_rules('email', 'Email', 'trim|max_length[255]');
		//$this->form_validation->set_rules('email_ms_office', 'Email Ms. Office', 'trim|max_length[255]');
		$this->form_validation->set_rules('nisn', 'NISN', 'trim|max_length[30]');
		$this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'trim|max_length[100]');
		$this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'trim');
		$this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'trim');
		$this->form_validation->set_rules('agama', 'Agama', 'trim|max_length[20]');
		//$this->form_validation->set_rules('email_ms_office_ortu', 'Email Ms. Office Ortu', 'trim|max_length[255]');
		$this->form_validation->set_rules('nama_ibu', 'Nama Ibu', 'trim|max_length[255]');
		$this->form_validation->set_rules('pekerjaan_ibu', 'Pekerjaan Ibu', 'trim|max_length[255]');
		$this->form_validation->set_rules('notelp_ibu', 'No. Telepon Ibu', 'trim|max_length[14]');
		$this->form_validation->set_rules('nama_ayah', 'Nama Ayah', 'trim|max_length[255]');
		$this->form_validation->set_rules('pekerjaan_ayah', 'Pekerjaan Ayah', 'trim|max_length[255]');
		$this->form_validation->set_rules('notelp_ayah', 'No. Telepon Ayah', 'trim|max_length[14]');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim');
		$this->form_validation->set_rules('provinsi', 'Provinsi', 'trim');
		$this->form_validation->set_rules('kelurahan', 'Kelurahan', 'trim|max_length[11]');
		$this->form_validation->set_rules('kecamatan', 'Kecamatan', 'trim|max_length[11]');
		$this->form_validation->set_rules('kota', 'Kota', 'trim|max_length[11]');
		$this->form_validation->set_rules('kode_pos', 'Kode Pos', 'trim|max_length[8]');
		$this->form_validation->set_rules('sekolah_asal', 'Sekolah Asal', 'trim');
		//$this->form_validation->set_rules('siswa_sd_foto_peserta_name', 'Foto Peserta', 'trim');
		//$this->form_validation->set_rules('siswa_sd_akte_lahir_name', 'Akte Lahir', 'trim');
		///$this->form_validation->set_rules('siswa_sd_kartu_keluarga_name', 'Kartu Keluraga', 'trim');
		$this->form_validation->set_rules('sumber_informasi', 'Sumber Informasi', 'trim|max_length[255]');
		$this->form_validation->set_rules('alasan_tertarik', 'Alasan Tertarik', 'trim|max_length[255]');
		$this->form_validation->set_rules('is_mutasi', 'Mutasi?', 'trim');
		$this->form_validation->set_rules('kelas_mutasi', 'Kelas Mutasi', 'trim|max_length[11]');
		$this->form_validation->set_rules('status_lulus', 'Status Lulus', 'trim');
		$this->form_validation->set_rules('no_peserta', 'No Peserta Ujian', 'trim');
		//$this->form_validation->set_rules('provinsi_sekolah', 'Provinsi Sekolah Asal', 'trim');
		//$this->form_validation->set_rules('kota_sekolah', 'Kota Sekolah Asal', 'trim');
		//$this->form_validation->set_rules('kecamatan_sekolah', 'Kecamatan Sekolah Asal', 'trim');
		//$this->form_validation->set_rules('kelurahan_sekolah', 'Kelurahan Sekolah Asal', 'trim');

		if ($this->input->post('status_lulus') == 2) {
			$this->form_validation->set_rules('tgl_daftar_ulang', 'Tanggal Lahir', 'trim');
		}

		if ($this->form_validation->run()) {
			$siswa_sd_foto_peserta_uuid = $this->input->post('siswa_sd_foto_peserta_uuid');
			$siswa_sd_foto_peserta_name = $this->input->post('siswa_sd_foto_peserta_name');
			$siswa_sd_akte_lahir_uuid = $this->input->post('siswa_sd_akte_lahir_uuid');
			$siswa_sd_akte_lahir_name = $this->input->post('siswa_sd_akte_lahir_name');
			$siswa_sd_kartu_keluarga_uuid = $this->input->post('siswa_sd_kartu_keluarga_uuid');
			$siswa_sd_kartu_keluarga_name = $this->input->post('siswa_sd_kartu_keluarga_name');

			$save_data = [
				'nama_lengkap' => $this->input->post('nama_lengkap'),
				'email' => $this->input->post('email'),
				'email_ms_office' => $this->input->post('email_ms_office'),
				'nisn' => $this->input->post('nisn'),
				'npsn' => $this->input->post('npsn'),
				'tempat_lahir' => $this->input->post('tempat_lahir'),
				'tgl_lahir' => $this->input->post('tgl_lahir'),
				'jenis_kelamin' => $this->input->post('jenis_kelamin'),
				'agama' => $this->input->post('agama'),
				'email_ms_office_ortu' => $this->input->post('email_ms_office_ortu'),
				'nama_ibu' => $this->input->post('nama_ibu'),
				'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
				'notelp_ibu' => $this->input->post('notelp_ibu'),
				'nama_ayah' => $this->input->post('nama_ayah'),
				'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
				'notelp_ayah' => $this->input->post('notelp_ayah'),
				'alamat' => $this->input->post('alamat'),
				'provinsi' => $this->input->post('provinsi'),
				'kelurahan' => $this->input->post('kelurahan'),
				'kecamatan' => $this->input->post('kecamatan'),
				'kota' => $this->input->post('kota'),
				'kode_pos' => $this->input->post('kode_pos'),
				'sekolah_asal' => $this->input->post('sekolah_asal'),
				'sumber_informasi' => $this->input->post('sumber_informasi'),
				'alasan_tertarik' => $this->input->post('alasan_tertarik'),
				'is_mutasi' => $this->input->post('is_mutasi'),
				'kelas_mutasi' => $this->input->post('kelas_mutasi'),
				'status_lulus' => $this->input->post('status_lulus'),
				'no_peserta' => $this->input->post('no_peserta'),
				'no_transaksi' => $this->input->post('no_transaksi'),
				//'provinsi_sekolah' => $this->input->post('provinsi_sekolah'),
				//'kota_sekolah' => $this->input->post('kota_sekolah'),
				//'kecamatan_sekolah' => $this->input->post('kecamatan_sekolah'),
				//'kelurahan_sekolah' => $this->input->post('kelurahan_sekolah'),
				'va_number' => $this->input->post('va_number'),
				'is_show' => $this->input->post('is_show'),
			];

			// password opsional: hanya update jika input tidak kosong, kosong = pertahankan password lama
			$pw = $this->input->post('password');
			if ($pw !== null && $pw !== '') {
				$save_data['password'] = jacos_hash_password($pw);
			}
			$pw_ortu = $this->input->post('password_ortu');
			if ($pw_ortu !== null && $pw_ortu !== '') {
				$save_data['password_ortu'] = jacos_hash_password($pw_ortu);
			}

			if (!is_dir(FCPATH . '/uploads/siswa_sd/')) {
				mkdir(FCPATH . '/uploads/siswa_sd/');
			}

			if (!empty($siswa_sd_foto_peserta_uuid)) {
				$siswa_sd_foto_peserta_name_copy = date('YmdHis') . '-' . $siswa_sd_foto_peserta_name;

				rename(
					FCPATH . 'uploads/tmp/' . $siswa_sd_foto_peserta_uuid . '/' . $siswa_sd_foto_peserta_name,
					FCPATH . 'uploads/siswa_sd/' . $siswa_sd_foto_peserta_name_copy
				);

				if (!is_file(FCPATH . '/uploads/siswa_sd/' . $siswa_sd_foto_peserta_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
					]);
					exit;
				}

				$save_data['foto_peserta'] = $siswa_sd_foto_peserta_name_copy;
			}

			if (!empty($siswa_sd_akte_lahir_uuid)) {
				$siswa_sd_akte_lahir_name_copy = date('YmdHis') . '-' . $siswa_sd_akte_lahir_name;

				rename(
					FCPATH . 'uploads/tmp/' . $siswa_sd_akte_lahir_uuid . '/' . $siswa_sd_akte_lahir_name,
					FCPATH . 'uploads/siswa_sd/' . $siswa_sd_akte_lahir_name_copy
				);

				if (!is_file(FCPATH . '/uploads/siswa_sd/' . $siswa_sd_akte_lahir_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
					]);
					exit;
				}

				$save_data['akte_lahir'] = $siswa_sd_akte_lahir_name_copy;
			}

			if (!empty($siswa_sd_kartu_keluarga_uuid)) {
				$siswa_sd_kartu_keluarga_name_copy = date('YmdHis') . '-' . $siswa_sd_kartu_keluarga_name;

				rename(
					FCPATH . 'uploads/tmp/' . $siswa_sd_kartu_keluarga_uuid . '/' . $siswa_sd_kartu_keluarga_name,
					FCPATH . 'uploads/siswa_sd/' . $siswa_sd_kartu_keluarga_name_copy
				);

				if (!is_file(FCPATH . '/uploads/siswa_sd/' . $siswa_sd_kartu_keluarga_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
					]);
					exit;
				}

				$save_data['kartu_keluarga'] = $siswa_sd_kartu_keluarga_name_copy;
			}

			//input kosong tidak menimpa data lama di database
			foreach ($save_data as $key => $val) {
				if ($val === '' || $val === null) {
					unset($save_data[$key]);
				}
			}

			$old_data = $this->mymodel->withquery('select * from siswa_sd where id_siswa_sd=' . $id, 'row');
			$old_transaksi = $this->mymodel->getbywhere("transaksi", "no_transaksi", $old_data->no_transaksi, "row");
			if ($old_transaksi->status_transaksi == 0) {
				if (empty($old_data->no_peserta) && !empty($this->input->post('no_peserta'))) {
					$this->data['success'] = false;
					$this->data['message'] = 'Siswa belum lunas membayar tidak dapat menginput no peserta';
					echo json_encode($this->data);
					exit;
				}
			}
			$update_transaksi = array();
			if (isset($save_data['nama_lengkap'])) {
				$update_transaksi['user_name'] = $save_data['nama_lengkap'];
			}
			if (isset($save_data['email'])) {
				$update_transaksi['user_email'] = $save_data['email'];
			}
			if (count($update_transaksi)) {
				$this->mymodel->update3('transaksi', $update_transaksi, array('user_email' => $old_data->email), array('no_transaksi' => 'SD'));
			}

						$save_data['is_login_app'] = $this->input->post('is_login_app') ? 1 : 0;

			$save_data['is_login_app_ortu'] = $this->input->post('is_login_app_ortu') ? 1 : 0;
			$save_siswa_sd = $this->model_siswa_sd->change($id, $save_data);

			// ponytail: override status internal manual oleh admin; 'auto' = hitung ulang dari siswa_kb/tk (F0#5)
			$internal_override = $this->input->post('internal_override');
			if ($internal_override !== null && $internal_override !== false) {
				$email_admin = $this->aauth->get_user() ? $this->aauth->get_user()->email : '';
				if ($internal_override === '1' || $internal_override === '0') {
					$this->db->where('id_siswa_sd', $id)->update('siswa_sd', ['is_internal' => (int) $internal_override, 'internal_source' => 'manual', 'internal_override_by' => $email_admin]);
				} else { // auto: nama sama + tgl lahir sama (fallback NISN bila tgl sumber NULL)
					$kondisi = " nama_lengkap = '" . $this->db->escape_str($old_data->nama_lengkap) . "' and ((tgl_lahir is not null and date(tgl_lahir) = date('" . $this->db->escape_str($old_data->tgl_lahir) . "')) or (tgl_lahir is null and '" . $this->db->escape_str($old_data->nisn ?? "") . "' <> '' and nisn = '" . $this->db->escape_str($old_data->nisn ?? "") . "'))";
					$auto = (int) $this->db->query("select count(*) c from siswa_tk where $kondisi")->row()->c
						+ (int) $this->db->query("select count(*) c from siswa_kb where $kondisi")->row()->c;
					$this->db->where('id_siswa_sd', $id)->update('siswa_sd', ['is_internal' => $auto, 'internal_source' => 'auto', 'internal_override_by' => null]);
				}
			}
			// ponytail: file lama dihapus hanya setelah update sukses, bukan saat user memilih file baru
			if ($save_siswa_sd) {
				$replaced = array(
					'foto_peserta'   => !empty($siswa_sd_foto_peserta_uuid),
					'akte_lahir'     => !empty($siswa_sd_akte_lahir_uuid),
					'kartu_keluarga' => !empty($siswa_sd_kartu_keluarga_uuid)
				);
				foreach ($replaced as $field => $is_replaced) {
					if ($is_replaced && !empty($old_data->$field) && $old_data->$field != $save_data[$field]) {
						@unlink(FCPATH . 'uploads/siswa_sd/' . $old_data->$field);
					}
				}
			}
			$new_data = $this->mymodel->withquery('select * from siswa_sd where id_siswa_sd=' . $id, 'row');
			if ($save_siswa_sd) {
				$get_transaksi = $this->mymodel->getbywhere("transaksi", "no_transaksi", $new_data->no_transaksi, "row");
				if ($new_data->is_mutasi == 2) {
					$jenjang = 'SD';
					$jalur = 'PSB';
				} else {
					$jenjang = 'SDM';
					$jalur = 'PSB MUTASI';
				}
				if ($get_transaksi->status_transaksi == 1) { //jika sudah membayar 
					//if ($this->input->post('no_peserta') != $old_data->no_peserta || $old_data->foto_peserta != $siswa_sd_foto_peserta_name_copy || $this->input->post('nama_lengkap') != $old_data->nama_lengkap) { // cek jika ada perubahan no peserta
						$trx_id = explode("-", $new_data->no_transaksi);
						$jenis_pembayaran = $trx_id[0];
						if ($jenis_pembayaran == 'LI') { //cetak kartu peserta dan kwitansi ulang
							$this->cetak_kartu(array("tipe_siswa" => 'sd', "id_siswa" => $id));
							$nama_ortu = $new_data->nama_ibu;
							if (empty($new_data->nama_ibu)) {
								$nama_ortu = $new_data->nama_ayah;
							}
							$this->cetak_kwitansi(array(
								"tipe_siswa" => 'sd',
								"jenjang" => $jenjang,
								"nama_ortu" => $nama_ortu,
								"nama_lengkap" => $new_data->nama_lengkap,
								"va_number" => $get_transaksi->va_number,
								"total_biaya" => $get_transaksi->total_biaya,
								"total_biaya_terbilang" => terbilang($get_transaksi->total_biaya) . " Rupiah",
								"id_siswa" => $id,
								"no_transaksi" => $new_data->no_transaksi,
								"jalur" => $jalur,
								"jenis_kwitansi" => "uang pendaftaran"
							));
						} else { //cetak kartu peserta sementara dan kwitansi ulang
							$this->cetak_kartu_siswa_sementara(array("tipe_siswa" => 'sd', "id_siswa" => $id));
							$this->cetak_kwitansi(array(
								"tipe_siswa" => 'sd',
								"jenjang" => $jenjang,
								"nama_ortu" => $nama_ortu,
								"nama_lengkap" => $new_data->nama_lengkap,
								"va_number" => $get_transaksi->va_number,
								"total_biaya" => $get_transaksi->total_biaya,
								"total_biaya_terbilang" => terbilang($get_transaksi->total_biaya) . " Rupiah",
								"id_siswa" => $id,
								"no_transaksi" => $new_data->no_transaksi,
								"jalur" => $jalur,
								"jenis_kwitansi" => "uang pendaftaran"
							));
						}
					//}
				}
				if ($new_data->nama_lengkap != $old_data->nama_lengkap) {
					$this->cetak_slip(array("id_siswa" => $id, "tipe_siswa" => "sd"));
				}
			}

			if (!empty($save_siswa_sd) && $this->input->post('status_lulus') == "2") {
				if ($old_data->status_lulus != 2) {
					$data_daftar_ulang = array(
						"id_siswa_sd" => $id,
						"tanggal_lulus" =>  date("Y-m-d H:i:s"),
						"tgl_daftar_ulang" =>  $this->input->post('tgl_daftar_ulang')
					);
					$check_exist_daftar_ulang = $this->mymodel->getbywhere("status_daftar_ulang_sd", "id_siswa_sd", $id, "row");
					if ($check_exist_daftar_ulang) {
						$this->data['success'] = false;
						$this->data['message'] = 'Siswa sudah terdaftar pada daftar ulang';
						echo json_encode($this->data);
						exit;
					}
					$this->mymodel->insertid("status_daftar_ulang_sd", $data_daftar_ulang);
				}
			}
			if ($save_siswa_sd) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/siswa_sd', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', []),
						'success'
					);

					$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/siswa_sd');
				}
			} else {
				$new_data = $this->mymodel->withquery('select * from siswa_sd where id_siswa_sd=' . $id, 'row');
				$get_transaksi = $this->mymodel->getbywhere("transaksi", "no_transaksi", $new_data->no_transaksi, "row");
				if ($new_data->is_mutasi == 2) {
					$jenjang = 'SD';
					$jalur = 'PSB';
				} else {
					$jenjang = 'SDM';
					$jalur = 'PSB MUTASI';
				}
				if ($get_transaksi->status_transaksi == 1) { //jika sudah membayar 
					//if ($this->input->post('no_peserta') != $old_data->no_peserta || $old_data->foto_peserta != $siswa_sd_foto_peserta_name_copy || $this->input->post('nama_lengkap') != $old_data->nama_lengkap) { // cek jika ada perubahan no peserta
						$trx_id = explode("-", $new_data->no_transaksi);
						$jenis_pembayaran = $trx_id[0];
						if ($jenis_pembayaran == 'LI') { //cetak kartu peserta dan kwitansi ulang
							$this->cetak_kartu(array("tipe_siswa" => 'sd', "id_siswa" => $id));
							$nama_ortu = $new_data->nama_ibu;
							if (empty($new_data->nama_ibu)) {
								$nama_ortu = $new_data->nama_ayah;
							}
							$this->cetak_kwitansi(array(
								"tipe_siswa" => 'sd',
								"jenjang" => $jenjang,
								"nama_ortu" => $nama_ortu,
								"nama_lengkap" => $new_data->nama_lengkap,
								"va_number" => $get_transaksi->va_number,
								"total_biaya" => $get_transaksi->total_biaya,
								"total_biaya_terbilang" => terbilang($get_transaksi->total_biaya) . " Rupiah",
								"id_siswa" => $id,
								"no_transaksi" => $new_data->no_transaksi,
								"jalur" => $jalur,
								"jenis_kwitansi" => "uang pendaftaran"
							));
						} else { //cetak kartu peserta sementara dan kwitansi ulang
							$this->cetak_kartu_siswa_sementara(array("tipe_siswa" => 'sd', "id_siswa" => $id));
							$this->cetak_kwitansi(array(
								"tipe_siswa" => 'sd',
								"jenjang" => $jenjang,
								"nama_ortu" => $nama_ortu,
								"nama_lengkap" => $new_data->nama_lengkap,
								"va_number" => $get_transaksi->va_number,
								"total_biaya" => $get_transaksi->total_biaya,
								"total_biaya_terbilang" => terbilang($get_transaksi->total_biaya) . " Rupiah",
								"id_siswa" => $id,
								"no_transaksi" => $new_data->no_transaksi,
								"jalur" => $jalur,
								"jenis_kwitansi" => "uang pendaftaran"
							));
						}
					//}
				}
				if ($new_data->nama_lengkap != $old_data->nama_lengkap) {
					$this->cetak_slip(array("id_siswa" => $id, "tipe_siswa" => "sd"));
				}
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['message'] = cclang('data_not_change');
				} else {
					$this->data['success'] = true;
					$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/siswa_sd');
				}
			}
		} else {
			$this->data['success'] = false;
			$this->data['message'] = 'Opss validation failed';
			$this->data['errors'] = $this->form_validation->error_array();
		}

		echo json_encode($this->data);
	}

	/**
	 * delete Siswa Sds
	 *
	 * @var $id String
	 */
	public function delete($id = null)
	{
		$this->is_allowed('siswa_sd_delete');

		$this->load->helper('file');

		$arr_id = $this->input->get('id');
		$remove = false;
		// dd($arr_id);
		if (!empty($id)) {
			$remove = $this->_remove($id);
		} elseif (count($arr_id) > 0) {
			foreach ($arr_id as $id) {
				$remove = $this->_remove($id);
			}
		}

		if ($remove) {
			set_message(cclang('has_been_deleted', 'siswa_sd'), 'success');
		} else {
			set_message(cclang('error_delete', 'siswa_sd'), 'error');
		}

		redirect_back();
	}

	public function import()
	{
		// Load plugin PHPExcel nya
		$this->load->library('excel');
		// dd(isset($_FILES["file_siswa"]["name"]));
		$this->db->trans_begin();

		// dd($this->input->post('kelas_sd'));

		if (isset($_FILES["file_siswa"]["name"])) {
			$path = $_FILES["file_siswa"]["tmp_name"];
			$p=$_FILES["file_siswa"]["name"];
			$ext = pathinfo($p, PATHINFO_EXTENSION);
			if($ext!='xlsx' && $ext!='xls'){
				$this->load->library("session");
				$this->session->set_flashdata('error', 'Format harus .xlsx atau .xls');
				redirect($_SERVER['HTTP_REFERER']);
			}
			$object = PHPExcel_IOFactory::load($path);

			foreach ($object->getWorksheetIterator() as $worksheet) {
				$highestRow = $worksheet->getHighestRow();
				$highestColumn = $worksheet->getHighestColumn();
				$totalAll = PHPExcel_Cell::columnIndexFromString($highestColumn);

				// if ($totalAll != 22) {
				// 	$this->db->trans_rollback();
				// 	$this->load->library("session");
				// 	$this->session->set_flashdata('error', 'Jumlah kolom tidak sesuai');
				// 	redirect($_SERVER['HTTP_REFERER']);
				// }
				for ($row = 2; $row <= $highestRow; $row++) {
					if (empty($worksheet->getCellByColumnAndRow(2, $row)->getValue()) ) {
						break;
					}
					// inisial variabel
					$jk = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$kel=$worksheet->getCellByColumnAndRow(13, $row)->getValue();
					$kecamatan=$worksheet->getCellByColumnAndRow(14, $row)->getValue();
					$kota=$worksheet->getCellByColumnAndRow(15, $row)->getValue();
					$provinsi=$worksheet->getCellByColumnAndRow(16, $row)->getValue();
				
					// check email office and ortu
					$check=$this->mymodel->withquery("select * from siswa_sd where email_ms_office = '".$worksheet->getCellByColumnAndRow(2, $row)->getValue()."'", 'row');
					// cek($worksheet->getCellByColumnAndRow(3, $row)->getValue());
					// cek($worksheet->getCellByColumnAndRow(2, $row)->getValue());
					// cek($check);
					if(!empty($check)){
						$this->db->trans_rollback();
						$this->load->library("session");
						$this->session->set_flashdata('error', "Email Siswa ".$worksheet->getCellByColumnAndRow(2, $row)->getValue()." sudah digunakan!");
						redirect($_SERVER['HTTP_REFERER']);
					}
					$check2=$this->mymodel->withquery("select * from siswa_sd where email_ms_office_ortu = '".$worksheet->getCellByColumnAndRow(3, $row)->getValue()."'", 'row');
					if(!empty($check2)){
				
						$this->db->trans_rollback();
						$this->load->library("session");
						$this->session->set_flashdata('error', "Email Ortu ".$worksheet->getCellByColumnAndRow(3, $row)->getValue()." sudah digunakan!");
						redirect($_SERVER['HTTP_REFERER']);
					}
				
					// check data kelurahan kecamatan kota provinsi
					$kel_id=$this->mymodel->withquery("select * from areas where name like '%$kel%'", 'row')->id;
					if($kel == null){
						$kel_id = null;
					}else if(!$kel_id){
						$this->db->trans_rollback();
						$this->load->library("session");
						$this->session->set_flashdata('error', "Kelurahan $kel tidak ditemukan");
						redirect($_SERVER['HTTP_REFERER']);
					}
					
					$kecamatan_id=$this->mymodel->withquery("select * from districts where name like '%$kecamatan%'", 'row')->id;
					if($kecamatan == null){
						$kecamatan_id = null;
					}else if(!$kecamatan_id){
						$this->db->trans_rollback();
						$this->load->library("session");
						$this->session->set_flashdata('error', "Kecamatan $kecamatan tidak ditemukan");
						redirect($_SERVER['HTTP_REFERER']);
					}
					
					$kota_id=$this->mymodel->withquery("select * from regencies where name like '%$kota%'", 'row')->id;
					if($kota == null){
						$kota_id = null;
					}else if(!$kota_id){
						$this->db->trans_rollback();
						$this->load->library("session");
						$this->session->set_flashdata('error', "Kota $kota tidak ditemukan");
						redirect($_SERVER['HTTP_REFERER']);
					}
					
					$provinsi_id=$this->mymodel->withquery("select * from provinces where name like '%$provinsi%'", 'row')->id;
					if($provinsi == null){
						$provinsi_id = null;
					}else{
						if (!$provinsi_id) {
							$this->db->trans_rollback();
							$this->load->library("session");
							$this->session->set_flashdata('error', "Provinsi $provinsi tidak ditemukan");
							redirect($_SERVER['HTTP_REFERER']);
						}
					}
				
					// kolom excel baru di akhir: password siswa & password ortu
					$pw_excel = $worksheet->getCellByColumnAndRow(27, $row)->getValue();
					$pw_ortu_excel = $worksheet->getCellByColumnAndRow(28, $row)->getValue();

					$data_pendaftaran = array(
						"nama_lengkap" => ucwords($worksheet->getCellByColumnAndRow(0, $row)->getValue()),
						"email" => (empty($worksheet->getCellByColumnAndRow(1, $row)->getValue())) ? "Manual Import" : $worksheet->getCellByColumnAndRow(1, $row)->getValue() ,
						"token" => md5($worksheet->getCellByColumnAndRow(1, $row)->getValue() . " " . date("YmdHis")),
						"email_ms_office" => (empty($worksheet->getCellByColumnAndRow(2, $row)->getValue())) ? "" : $worksheet->getCellByColumnAndRow(2, $row)->getValue() ,
						"email_ms_office_ortu" => (empty($worksheet->getCellByColumnAndRow(3, $row)->getValue())) ? "" : $worksheet->getCellByColumnAndRow(3, $row)->getValue() ,
						"jenis_kelamin" => ($jk == 'L') ? 'Laki-laki' : 'Perempuan',
						"agama" => $worksheet->getCellByColumnAndRow(5, $row)->getValue(),
						"nama_ibu" => $worksheet->getCellByColumnAndRow(6, $row)->getValue(),
						"pekerjaan_ibu" => $worksheet->getCellByColumnAndRow(7, $row)->getValue(),
						"notelp_ibu" => (empty($worksheet->getCellByColumnAndRow(8, $row)->getValue())) ? "-" : $worksheet->getCellByColumnAndRow(8, $row)->getValue() ,
						"nama_ayah" => $worksheet->getCellByColumnAndRow(9, $row)->getValue(),
						"pekerjaan_ayah" => $worksheet->getCellByColumnAndRow(10, $row)->getValue(),
						"notelp_ayah" => (empty($worksheet->getCellByColumnAndRow(11, $row)->getValue())) ? "-" : $worksheet->getCellByColumnAndRow(11, $row)->getValue() ,
						"alamat" => $worksheet->getCellByColumnAndRow(12, $row)->getValue(),
						"kelurahan" =>$kel_id,
						"kecamatan" => $kecamatan_id,
						"kota" => $kota_id,
						"provinsi" => $provinsi_id,
						"kode_pos" => (empty($worksheet->getCellByColumnAndRow(15, $row)->getValue())) ? "-" : $worksheet->getCellByColumnAndRow(15, $row)->getValue() ,
						"sekolah_asal" => (empty($worksheet->getCellByColumnAndRow(16, $row)->getValue())) ? "-" : $worksheet->getCellByColumnAndRow(16, $row)->getValue() ,
						"sumber_informasi" => (empty($worksheet->getCellByColumnAndRow(17, $row)->getValue())) ? "-" : $worksheet->getCellByColumnAndRow(17, $row)->getValue() ,
						"alasan_tertarik" => (empty($worksheet->getCellByColumnAndRow(18, $row)->getValue())) ? "-" : $worksheet->getCellByColumnAndRow(18, $row)->getValue() ,
						"status_lulus" => 2,
						"token_expired" => date("Y-m-d H:i:s", strtotime("+3 days")),
						"is_mutasi" => (empty($worksheet->getCellByColumnAndRow(21, $row)->getValue())) ? 0 : $worksheet->getCellByColumnAndRow(21, $row)->getValue() ,
						"tempat_lahir" => $worksheet->getCellByColumnAndRow(22, $row)->getValue(),
						"tgl_lahir" => parse_excel_date($worksheet->getCellByColumnAndRow(23, $row)),
						"nisn" => (empty($worksheet->getCellByColumnAndRow(24, $row)->getValue())) ? "" : $worksheet->getCellByColumnAndRow(24, $row)->getValue(),
						'no_peserta' => '',
						'foto_peserta' => '',
						'akte_lahir' => '',
						'kartu_keluarga' => '',
						'no_transaksi' => '',
						'va_number' => '',
						"password" => jacos_hash_password($pw_excel),
						"password_ortu" => jacos_hash_password($pw_ortu_excel),
					"is_login_app" => 1, 
					"is_login_app_ortu" => 1,
					);
					$nis=$worksheet->getCellByColumnAndRow(25, $row)->getValue();
					//check null
					foreach ($data_pendaftaran as $key => $item) {
							// Skip field yang boleh kosong
							if(in_array($key, array('no_peserta'))) continue;
						if(!$item){
							/* $this->db->trans_rollback();
							$this->load->library("session");
							$this->session->set_flashdata('error', "Data ada yang kosong baris ".$row." : $key");
							redirect($_SERVER['HTTP_REFERER']); */
						}
					}
				
					// check data pendaftaran
					$check = $this->mymodel->withquery("select * from siswa_sd where nama_lengkap like '%".ucwords($worksheet->getCellByColumnAndRow(0, $row)->getValue())."%'", 'row');
					
					if($check){
						// saat update data lama, kolom excel password kosong tidak menimpa password tersimpan
						if ($pw_excel === null || trim((string)$pw_excel) === '') {
							unset($data_pendaftaran['password']);
						}
						if ($pw_ortu_excel === null || trim((string)$pw_ortu_excel) === '') {
							unset($data_pendaftaran['password_ortu']);
						}
						$insertId = $this->mymodel->update("siswa_sd", $data_pendaftaran, 'id_siswa_sd', $check->id_siswa_sd);
						$insertId = $check->id_siswa_sd;
					}else{
						$insertId = $this->mymodel->insertid("siswa_sd", $data_pendaftaran);
					}
					
					// dd($data_pendaftaran);
					if ($insertId == 0) {
						$this->db->trans_rollback();
						$this->load->library("session");
						$this->session->set_flashdata('error', 'Import siswa gagal atas nama ' . $data_pendaftaran["nama_lengkap"] . " " . $this->db->last_query());
						redirect($_SERVER['HTTP_REFERER']);
					}

					//tingkatan / kelas jika kosong
					$kelas_excel = $worksheet->getCellByColumnAndRow(26, $row)->getValue();
					if(empty($kelas_excel)){
						$get_kelas = $this->mymodel->withquery("select id_kelas_sd, label from kelas_sd where label like '%".$kelas_excel."%'","row");
					}

					//insert siswa aktif
					$data_siswa_aktif = [
						"id_siswa_sd" => $insertId,
						"nama_lengkap" => $data_pendaftaran["nama_lengkap"],
						"nis" => $nis,
						"id_tahun_ajaran" => $this->input->post('tahun_ajaran'),
						"id_kelas" => (empty($this->input->post('kelas_sd'))) ? $get_kelas->id_kelas_sd : $this->input->post('kelas_sd'),
						"acc_ujian" => 0,
						"is_active" => 1,
						"spp_custom" => 0
					];
				
					$insertAktif = $this->mymodel->insertid("siswa_sd_aktif", $data_siswa_aktif);
					// dd($insertAktif);
					if ($insertAktif == 0) {
						$this->db->trans_rollback();
						$this->load->library("session");
						$this->session->set_flashdata('error', 'Import siswa aktif gagal atas nama ' . $data_siswa_aktif["nama_lengkap"]." ". $this->db->last_query());
						redirect($_SERVER['HTTP_REFERER']);
					}
					
					if(!$check){
						//CREATE TRANSAKSI LUNAS
						$no_transaksi = "JI-SD-" . date("Ymd") . "-" . $insertId;
						//get biaya pendaftaran
						$get_biaya = $this->mymodel->getbywhere("biaya_pendaftaran", "jenjang", "SD", "row");
						$total_biaya = reg_fee_bayar($get_biaya)["nominal_bayar"]; // Fase 1: helper reg fee (diskon hanya SD)
						$data_transaksi = array(
							"no_transaksi" => $no_transaksi,
							"nama_bank" => 'BNI',
							"user_email" => $data_pendaftaran['email'],
							"user_name" => $data_pendaftaran['nama_lengkap'],
							"user_phone" => "",
							"description" => "Tagihan Pendaftaran SD a.n " . strtoupper($data_pendaftaran['nama_lengkap']),
							"id_biaya_pendaftaran" => $get_biaya->id_biaya_pendaftaran,
							"total_biaya" => $total_biaya,
							"status_transaksi" => "1",
							"created_at" => date("Y-m-d H:i:s"),
							"expired_datetime" => date("Y-m-d H:i:s", strtotime("+3 days")),
							"is_show" => 1,
							"payment_amount" => 0
						);
						$id_transaksi = $this->mymodel->insertid("transaksi", $data_transaksi);
						$this->mymodel->update("siswa_sd", array("no_transaksi" => $no_transaksi), "id_siswa_sd", $insertId);
					}
				}
			}
			$this->db->trans_commit();
			$this->load->library("session");
			$this->session->set_flashdata('success', 'Import siswa berhasil');
			redirect($_SERVER['HTTP_REFERER']);
		} else {
			redirect($_SERVER['HTTP_REFERER']);
		}
	}

	public function validateDate($date, $format = 'Y-m-d')
	{
		$d = DateTime::createFromFormat($format, $date);
		return $d && $d->format($format) == $date;
	}

	public function update_status_daftar_ulang($id = null)
	{
		$this->db->trans_begin();
		$validate_date = $this->validateDate($this->input->get('tgl_du'));
		if ($validate_date == false) {
			set_message('Format tanggal tidak sesuai', 'error');
			redirect_back();
		}
		$arr_id = $this->input->get('id');
		foreach ($arr_id as $id) {
			$get_siswa = $this->mymodel->withquery("select id_siswa_sd, no_peserta, nama_lengkap, va_number_bri from siswa_sd where id_siswa_sd = '" . $id ."'" ,"row");
			$data_daftar_ulang = array(
				"id_siswa_sd" => $id,
				"tanggal_lulus" =>  date("Y-m-d H:i:s"),
				"tgl_daftar_ulang" =>  $this->input->get('tgl_du'),
				"va_bri" => $get_siswa->va_number_bri
			);

			$check_exist_daftar_ulang = $this->mymodel->getbywhere("status_daftar_ulang_sd", "id_siswa_sd", $id, "row");
			if ($check_exist_daftar_ulang) {
				$this->db->trans_rollback();
				set_message('Siswa sudah terdaftar pada daftar ulang', 'error');
				redirect_back();
			}
			$this->mymodel->update('siswa_sd', array('status_lulus' => $this->input->get('st')), 'id_siswa_sd', $id);
			$insert = $this->mymodel->insertid("status_daftar_ulang_sd", $data_daftar_ulang);
			// dd(!$insert);
			if (!$insert) {
				$this->db->trans_rollback();
				set_message('Update status gagal', 'error');
				redirect_back();
			}
		}

		$this->db->trans_commit();
		set_message('Update status berhasil', 'success');

		redirect_back();
	}

	public function update_status($id = null)
	{
		$this->db->trans_begin();

		$arr_id = $this->input->get('id');
		foreach ($arr_id as $id) {
			$get_siswa = $this->mymodel->getbywhere("siswa_sd", "id_siswa_sd", $id, "row");
			if ($get_siswa->status_lulus == 2) {
				$get_status_du = $this->mymodel->getbywhere("status_daftar_ulang_sd", "id_siswa_sd", $id, "row");
				if ($get_status_du->status == 2 || $get_status_du->status == 1) {
					$this->db->trans_rollback();
					set_message('Siswa sudah terdaftar pada daftar ulang', 'error');
					redirect_back();
				}
			}
			$this->mymodel->update('siswa_sd', array('status_lulus' => $this->input->get('st')), 'id_siswa_sd', $id);
		}

		$this->db->trans_commit();
		set_message('Update status berhasil', 'success');

		redirect_back();
	}

	public function download_file($id = null)
	{
		$arr_id = $this->input->get('id');

		$this->load->library('zip');

		$data = [];
		foreach ($arr_id as $id) {
			$get_siswa = $this->mymodel->getbywhere("siswa_sd", "id_siswa_sd", $id, "row");
			$data[] = [
				"file_foto_path" => FCPATH . 'uploads/siswa_sd/' . $get_siswa->foto_peserta,
				"file_foto" => $get_siswa->foto_peserta,
				"file_kk_path" => FCPATH . 'uploads/siswa_sd/' . $get_siswa->kartu_keluarga,
				"file_kk" => $get_siswa->kartu_keluarga,
				"file_akte_path" => FCPATH . 'uploads/siswa_sd/' . $get_siswa->akte_lahir,
				"file_akte" => $get_siswa->akte_lahir,
				"nama_folder" => $get_siswa->id_siswa_sd . "_" . str_replace(" ", "_", $get_siswa->nama_lengkap)
			];
		}
		// dd($data);
		foreach ($data as $item) {

			$this->zip->read_file($item['file_foto_path'], $item['nama_folder'] . "/foto_siswa/" . $item['file_foto']);
			$this->zip->read_file($item['file_kk_path'], $item['nama_folder'] . "/kartu_keluarga/" . $item['file_kk']);
			$this->zip->read_file($item['file_akte_path'], $item['nama_folder'] . "/akte_kelahiran/" . $item['file_akte']);
		}

		// Download
		$filename = "export_sd_" . rand(10, 100) . "_" . date('YmdHis') . ".zip";
		$this->zip->download($filename);
	}

	public function download_kartu_peserta($id = null)
	{
		$arr_id = $this->input->get('id');

		$this->load->library('zip');
		$data = [];
		foreach ($arr_id as $id) {
			$get_siswa = $this->mymodel->getbywhere("siswa_sd", "id_siswa_sd", $id, "row");
			$kartu_peserta = 'sd' . '-' . $get_siswa->no_peserta . '-' . $get_siswa->nama_lengkap . ".pdf";

			$data[] = [
				"file_kartu_path" => FCPATH . 'uploads/kartu_peserta/'  . $kartu_peserta,
				"file_kartu" => $kartu_peserta,
				"nama_folder" => $get_siswa->id_siswa_sd . "_" . str_replace(" ", "_", $get_siswa->nama_lengkap)
			];
		}

		foreach ($data as $item) {
			$this->zip->read_file($item['file_kartu_path'], $item['nama_folder'] . "/" . $item['file_kartu']);
		}

		// Download
		$filename = "export-kartu_sd_" . rand(10, 100) . "_" . date('YmdHis') . ".zip";
		$this->zip->download($filename);
	}
	/**
	 * View view Siswa Sds
	 *
	 * @var $id String
	 */
	public function view($id)
	{
		$this->is_allowed('siswa_sd_view');

		$this->data['siswa_sd'] = $this->model_siswa_sd->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Siswa SD Detail');
		$this->render('backend/standart/administrator/siswa_sd/siswa_sd_view', $this->data);
	}
	public function view_no_peserta($no_peserta)
	{
		$this->is_allowed('siswa_sd_view');

		$this->data['siswa_sd'] = $this->mymodel->getbywhere("siswa_sd", "no_peserta", $no_peserta, "row");

		$this->template->title('Siswa SD Detail');
		$this->render('backend/standart/administrator/siswa_sd/siswa_sd_view', $this->data);
	}

	/**
	 * delete Siswa Sds
	 *
	 * @var $id String
	 */
	private function _remove($id)
	{
		$siswa_sd = $this->model_siswa_sd->find($id);

		if (!empty($siswa_sd->foto_peserta)) {
			$path = FCPATH . '/uploads/siswa_sd/' . $siswa_sd->foto_peserta;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		if (!empty($siswa_sd->akte_lahir)) {
			$path = FCPATH . '/uploads/siswa_sd/' . $siswa_sd->akte_lahir;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		if (!empty($siswa_sd->kartu_keluarga)) {
			$path = FCPATH . '/uploads/siswa_sd/' . $siswa_sd->kartu_keluarga;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}

		return $this->model_siswa_sd->remove($id);
	}

	/**
	 * Upload Image Siswa Sd	* 
	 * @return JSON
	 */
	public function upload_foto_peserta_file()
	{
		if (!$this->is_allowed('siswa_sd_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
			]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'siswa_sd',
		]);
	}

	/**
	 * Delete Image Siswa Sd	* 
	 * @return JSON
	 */
	public function delete_foto_peserta_file($uuid)
	{
		if (!$this->is_allowed('siswa_sd_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
			]);
			exit;
		}

		echo $this->delete_file([
			'uuid'              => $uuid,
			'delete_by'         => $this->input->get('by'),
			'field_name'        => 'foto_peserta',
			'upload_path_tmp'   => './uploads/tmp/',
			'table_name'        => 'siswa_sd',
			'primary_key'       => 'id_siswa_sd',
			'upload_path'       => 'uploads/siswa_sd/'
		]);
	}

	/**
	 * Get Image Siswa Sd	* 
	 * @return JSON
	 */
	public function get_foto_peserta_file($id)
	{
		// ponytail: fineUploader session hanya paham array, error object membuat thumbnail tidak dirender
		if (!$this->is_allowed('siswa_sd_update', false)) {
			echo '[]';
			exit;
		}

		$siswa_sd = $this->model_siswa_sd->find($id);

		if (!$siswa_sd || empty($siswa_sd->foto_peserta) || !is_file(FCPATH . 'uploads/siswa_sd/' . $siswa_sd->foto_peserta)) {
			echo '[]';
			exit;
		}

		echo $this->get_file([
			'uuid'              => $id,
			'delete_by'         => 'id',
			'field_name'        => 'foto_peserta',
			'table_name'        => 'siswa_sd',
			'primary_key'       => 'id_siswa_sd',
			'upload_path'       => 'uploads/siswa_sd/',
			'delete_endpoint'   => 'administrator/siswa_sd/delete_foto_peserta_file'
		]);
	}

	/**
	 * Upload Image Siswa Sd	* 
	 * @return JSON
	 */
	public function upload_akte_lahir_file()
	{
		if (!$this->is_allowed('siswa_sd_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
			]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'siswa_sd',
		]);
	}

	/**
	 * Delete Image Siswa Sd	* 
	 * @return JSON
	 */
	public function delete_akte_lahir_file($uuid)
	{
		if (!$this->is_allowed('siswa_sd_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
			]);
			exit;
		}

		echo $this->delete_file([
			'uuid'              => $uuid,
			'delete_by'         => $this->input->get('by'),
			'field_name'        => 'akte_lahir',
			'upload_path_tmp'   => './uploads/tmp/',
			'table_name'        => 'siswa_sd',
			'primary_key'       => 'id_siswa_sd',
			'upload_path'       => 'uploads/siswa_sd/'
		]);
	}

	/**
	 * Get Image Siswa Sd	* 
	 * @return JSON
	 */
	public function get_akte_lahir_file($id)
	{
		// ponytail: fineUploader session hanya paham array, error object membuat thumbnail tidak dirender
		if (!$this->is_allowed('siswa_sd_update', false)) {
			echo '[]';
			exit;
		}

		$siswa_sd = $this->model_siswa_sd->find($id);

		if (!$siswa_sd || empty($siswa_sd->akte_lahir) || !is_file(FCPATH . 'uploads/siswa_sd/' . $siswa_sd->akte_lahir)) {
			echo '[]';
			exit;
		}

		echo $this->get_file([
			'uuid'              => $id,
			'delete_by'         => 'id',
			'field_name'        => 'akte_lahir',
			'table_name'        => 'siswa_sd',
			'primary_key'       => 'id_siswa_sd',
			'upload_path'       => 'uploads/siswa_sd/',
			'delete_endpoint'   => 'administrator/siswa_sd/delete_akte_lahir_file'
		]);
	}

	/**
	 * Upload Image Siswa Sd	* 
	 * @return JSON
	 */
	public function upload_kartu_keluarga_file()
	{
		if (!$this->is_allowed('siswa_sd_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
			]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'siswa_sd',
		]);
	}

	/**
	 * Delete Image Siswa Sd	* 
	 * @return JSON
	 */
	public function delete_kartu_keluarga_file($uuid)
	{
		if (!$this->is_allowed('siswa_sd_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
			]);
			exit;
		}

		echo $this->delete_file([
			'uuid'              => $uuid,
			'delete_by'         => $this->input->get('by'),
			'field_name'        => 'kartu_keluarga',
			'upload_path_tmp'   => './uploads/tmp/',
			'table_name'        => 'siswa_sd',
			'primary_key'       => 'id_siswa_sd',
			'upload_path'       => 'uploads/siswa_sd/'
		]);
	}

	/**
	 * Get Image Siswa Sd	* 
	 * @return JSON
	 */
	public function get_kartu_keluarga_file($id)
	{
		// ponytail: fineUploader session hanya paham array, error object membuat thumbnail tidak dirender
		if (!$this->is_allowed('siswa_sd_update', false)) {
			echo '[]';
			exit;
		}

		$siswa_sd = $this->model_siswa_sd->find($id);

		if (!$siswa_sd || empty($siswa_sd->kartu_keluarga) || !is_file(FCPATH . 'uploads/siswa_sd/' . $siswa_sd->kartu_keluarga)) {
			echo '[]';
			exit;
		}

		echo $this->get_file([
			'uuid'              => $id,
			'delete_by'         => 'id',
			'field_name'        => 'kartu_keluarga',
			'table_name'        => 'siswa_sd',
			'primary_key'       => 'id_siswa_sd',
			'upload_path'       => 'uploads/siswa_sd/',
			'delete_endpoint'   => 'administrator/siswa_sd/delete_kartu_keluarga_file'
		]);
	}

	/**
	 * Export to excel
	 *
	 * @return Files Excel .xls
	 */
	public function export()
	{
		$this->is_allowed('siswa_sd_export');
		$value 	= $this->input->get('q');
		$col 	= $this->input->get('f');
		// dd($field);
		$this->model_siswa_sd->export_siswa('siswa_sd', 'siswa_sd', $value, $col);
	}

	/**
	 * Export to PDF
	 *
	 * @return Files PDF .pdf
	 */
	public function export_pdf()
	{
		$this->is_allowed('siswa_sd_export');

		$this->model_siswa_sd->export_siswa_pdf('siswa_sd', 'siswa_sd');
	}

	public function single_pdf($id = null)
	{
		$this->is_allowed('siswa_sd_export');

		$table = $title = 'siswa_sd';
		$this->load->library('HtmlPdf');

		$config = array(
			'orientation' => 'p',
			'format' => 'a4',
			'marges' => array(5, 5, 5, 5)
		);

		$this->pdf = new HtmlPdf($config);
		$this->pdf->setDefaultFont('stsongstdlight');

		$result = $this->db->get($table);

		$data = $this->model_siswa_sd->find($id);
		$fields = array_diff($result->list_fields(), array('password', 'password_ortu'));
        unset($data->password);
        unset($data->password_ortu);

		$content = $this->pdf->loadHtmlPdf('core_template/pdf/pdf_single', [
			'data' => $data,
			'fields' => $fields,
			'title' => $title
		], TRUE);

		$this->pdf->initialize($config);
		$this->pdf->pdf->SetDisplayMode('fullpage');
		$this->pdf->writeHTML($content);
		$this->pdf->Output($table . '.pdf', 'H');
	}

	function get_content($url, $post = '')
	{
		//$usecookie = __DIR__ . "/cookie.txt";
		$header[] = 'Content-Type: application/json';
		$header[] = "Accept-Encoding: gzip, deflate";
		$header[] = "Cache-Control: max-age=0";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		// curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");

		if ($post) {
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		}

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		$rs = curl_exec($ch);

		if (empty($rs)) {
			var_dump($rs, curl_error($ch));
			curl_close($ch);
			return false;
		}
		curl_close($ch);
		return $rs;
	}

	function create_billing($production, $total, $no_transaksi, $data_user)
	{
		$this->load->library('BniEnc');
		// FROM BNI
		$get_setting = $this->mymodel->getall("pengaturan_akun");
		foreach ($get_setting as $key => $value) {
			if ($value->name_setting == "bni_client_id") {
				$client_id = $value->value;
			}
			if ($value->name_setting == "bni_secret_key") {
				$secret_key = $value->value;
			}
			if ($value->name_setting == "bni_prefix") {
				$prefix = $value->value;
			}
			if ($production == "production") {
				if ($value->name_setting == "bni_api_prod_url") {
					$url = $value->value;
				}
			} else if ($production == "development" || $production == "testing") {
				if ($value->name_setting == "bni_api_dev_url") {
					$url = $value->value;
				}
			}
		}

		$get_pengaturan_masa_aktif = $this->mymodel->getall("pengaturan_masa_aktif_va");
		foreach ($get_pengaturan_masa_aktif as $key => $item) {
			if ($item->label == 'daftar_ulang') {
				if ($item->tipe_date == 'day') {
					$date_va = ($item->value * 24) * 3600;
				} else {
					$date_va = ($item->value) * 3600;
				}
			}
		}

		$data_asli = array(
			'type' => "createbilling",
			'client_id' => $client_id,
			'trx_id' => $no_transaksi,
			'trx_amount' => $total,
			'billing_type' => 'c',
			'datetime_expired' => date('c', time() + $date_va), // billing will be expired in 6 hours
			'virtual_account' => $data_user['va_number'],
			'customer_name' => $data_user['nama'],
			'customer_email' => $data_user['email'],
			//'customer_phone' => $data_user['notelp'],
		);

		$hashed_string = BniEnc::encrypt(
			$data_asli,
			$client_id,
			$secret_key
		);

		$data = array(
			'client_id' => $client_id,
			'data' => $hashed_string,
		);

		$response = $this->get_content($url, json_encode($data));
		$response_json = json_decode($response, true);

		if ($response_json['status'] !== '000') {
			// handling jika gagal
			return ($response_json);
		} else {
			$data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
			return ($data_response);
		}
	}

	function inquiry_billing($production, $no_transaksi)
	{
		$this->load->library('BniEnc');
		// FROM BNI
		$get_setting = $this->mymodel->getall("pengaturan_akun");
		foreach ($get_setting as $key => $value) {
			if ($value->name_setting == "bni_client_id") {
				$client_id = $value->value;
			}
			if ($value->name_setting == "bni_secret_key") {
				$secret_key = $value->value;
			}
			if ($value->name_setting == "bni_prefix") {
				$prefix = $value->value;
			}
			if ($production == "production") {
				if ($value->name_setting == "bni_api_prod_url") {
					$url = $value->value;
				}
			} else if ($production == "development" || $production == "testing") {
				if ($value->name_setting == "bni_api_dev_url") {
					$url = $value->value;
				}
			}
		}

		$data_asli = array(
			'type' => "inquirybilling",
			'client_id' => $client_id,
			'trx_id' => $no_transaksi
		);

		$hashed_string = BniEnc::encrypt(
			$data_asli,
			$client_id,
			$secret_key
		);

		$data = array(
			'client_id' => $client_id,
			'data' => $hashed_string,
		);

		$response = $this->get_content($url, json_encode($data));
		$response_json = json_decode($response, true);

		if ($response_json['status'] !== '000') {
			// handling jika gagal
			return ($response_json);
		} else {
			$data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
			return ($data_response);
		}
	}

	function cetak_slip($get = '')
	{
		//$usecookie = __DIR__ . "/cookie.txt";
		$header[] = 'Content-Type: application/json';
		$header[] = "Accept-Encoding: gzip, deflate";
		$header[] = "Cache-Control: max-age=0";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

		$ch = curl_init();
		//curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		// curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");

		if ($get) {
			//export pdf slip
			$endpoint = site_url('/apiapp/siswa/export_pdf_slip_pembayaran');
			$params = array('id_siswa' => $get['id_siswa'], 'tipe_siswa' => $get['tipe_siswa']);
			$url = $endpoint . '?' . http_build_query($params);
			curl_setopt($ch, CURLOPT_URL, $url);
		}
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		$rs = curl_exec($ch);

		if (empty($rs)) {
			// var_dump($rs, curl_error($ch));
			curl_close($ch);
			return false;
		}
		curl_close($ch);
		//return $rs;
	}

	function cetak_kartu($get = '')
	{
		//$usecookie = __DIR__ . "/cookie.txt";
		$header[] = 'Content-Type: application/json';
		$header[] = "Accept-Encoding: gzip, deflate";
		$header[] = "Cache-Control: max-age=0";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

		$ch = curl_init();
		//curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		// curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");

		if ($get) {
			$endpoint = site_url('/apiapp/siswa/export_pdf_siswa');
			$params = array('id_siswa' => $get['id_siswa'], 'tipe_siswa' => $get['tipe_siswa']);
			$url = $endpoint . '?id_siswa=' . $get['id_siswa'] . '&tipe_siswa=' . $get['tipe_siswa'];
			curl_setopt($ch, CURLOPT_URL, $url);
		}
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		$rs = curl_exec($ch);

		if (empty($rs)) {
			var_dump($rs, curl_error($ch));
			curl_close($ch);
			return false;
		}
		curl_close($ch);
		//return $rs;
	}

	function cetak_kartu_siswa_sementara($get = '')
	{
		//$usecookie = __DIR__ . "/cookie.txt";
		$header[] = 'Content-Type: application/json';
		$header[] = "Accept-Encoding: gzip, deflate";
		$header[] = "Cache-Control: max-age=0";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

		$ch = curl_init();
		//curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		// curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");

		if ($get) {
			$endpoint = site_url('/apiapp/siswa/export_kartu_siswa_sementara');
			$params = array('id_siswa' => $get['id_siswa'], 'tipe_siswa' => $get['tipe_siswa']);
			$url = $endpoint . '?id_siswa=' . $get['id_siswa'] . '&tipe_siswa=' . $get['tipe_siswa'];
			curl_setopt($ch, CURLOPT_URL, $url);
		}
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		$rs = curl_exec($ch);

		if (empty($rs)) {
			var_dump($rs, curl_error($ch));
			curl_close($ch);
			return false;
		}
		curl_close($ch);
		//return $rs;
	}

	function cetak_kwitansi($get = '')
	{
		//$usecookie = __DIR__ . "/cookie.txt";
		$header[] = 'Content-Type: application/json';
		$header[] = "Accept-Encoding: gzip, deflate";
		$header[] = "Cache-Control: max-age=0";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

		$ch = curl_init();
		//curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		// curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");

		if ($get) {
			$endpoint = site_url('/apiapp/siswa/export_pdf_kwitansi');
			//$params = array('id_siswa' => $get['id_siswa'], 'tipe_siswa' => $get['tipe_siswa']);
			$url = $endpoint . '?id_siswa=' . urlencode($get['id_siswa']) . '&tipe_siswa=' . urlencode($get['tipe_siswa']) . '&jenjang=' . urlencode($get['jenjang']) . '&nama_lengkap=' . urlencode($get['nama_lengkap']) . '&nama_ortu=' . urlencode($get['nama_ortu']) . '&total_biaya=' . urlencode($get['total_biaya']) . '&total_biaya_terbilang=' . urlencode($get['total_biaya_terbilang']) . '&va_number=' . urlencode($get['va_number']) . '&jalur=' . urlencode($get['jalur']) . '&no_transaksi=' . urlencode($get['no_transaksi']) . '&jenis_kwitansi=' . urlencode($get['jenis_kwitansi']);
			curl_setopt($ch, CURLOPT_URL, $url);
		}
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		$rs = curl_exec($ch);

		if (empty($rs)) {
			var_dump($rs, curl_error($ch));
			curl_close($ch);
			return false;
		}
		curl_close($ch);
		return $rs;
	}

	public function send_email_file($file = "", $to = '', $data)
	{
		$to = urldecode($to);
		$mail = new PHPMailer;
		// Konfigurasi SMTP
		$mail->isSMTP();
		$mail->SMTPDebug = 0;
		// $mail->Host = 'mail.namagz.com';
		$mail->Host = 'smtp.office365.com';
		$mail->SMTPOptions = array(
			'ssl' => array(
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true
			)
		);
		$mail->SMTPAuth = true;
		$mail->Username = 'noreply@jacos.sch.id';
		$mail->Password = ''; // [JACOS] TODO(manual): password SMTP Jacos — kredensial lama dihapus
		$mail->SMTPSecure = 'tls';
		$mail->Port = 587;

		$mail->addReplyTo('noreply@jacos.sch.id', 'Labschool Cibubur');
		$mail->setFrom('noreply@jacos.sch.id', 'Labschool Cibubur');

		// Menambahkan penerima
		$mail->addAddress($to);

		// Menambahkan beberapa penerima

		// Subjek email
		$mail->Subject = '[No Reply] SLIP PEMBAYARAN PENDAFTARAN ULANG SISWA BARU';

		// Mengatur format email ke HTML
		$mail->isHTML(true);
		//$mail->AddEmbeddedImage('./assets/image/admin/bg_footer_mail_black.png', 'bg_footer_mail_black'); //ini yg dipakai utk
		//$mail->addStringAttachment(file_get_contents(base_url("assets/image/admin/")."bg_footer_mail"), "bg_footer_mail");
		if (!empty($data['slip_pembayaran'])) {
			$mail->AddAttachment('./uploads/slip_pembayaran/' . $data['slip_pembayaran']);
			//$mail->AddEmbeddedImage('./uploads/slip_pembayaran/'.$data->slip_pembayaran, 'slip_pembayaran');
		}
		// Konten/isi
		$data_['to'] = $to;
		$data_['nama_lengkap'] = $data['nama_lengkap'];
		$data_['jenjang'] = $data['jenjang'];
		$data_['nama_panitia'] = $data['nama_panitia'];
		$data_['tipe_pendaftaran'] = $data['tipe_pendaftaran'];
		$data_['transaksi'] = $data['transaksi'];
		$data_['daftar_ulang'] = "1";
		$mailContent = $this->load->view('template_email_pendaftaran', $data_, true);
		$mail->Body = $mailContent;
		// Menambahakn lampiran

		// Kirim email
		if (!$mail->send()) {
			//echo 'Pesan tidak dapat dikirim.';
			//echo 'Mailer Error: ' . $mail->ErrorInfo;
		} else {
			//echo 'Pesan telah terkirim ';
		}
	}

}

/* End of file siswa_sd.php */
/* Location: ./application/controllers/administrator/Siswa Sd.php */
