<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Buku Tamu Controller
*| --------------------------------------------------------------------------
*| Halaman admin modul Buku Tamu: dashboard + daftar tamu + detail.
*| Logika bisnis di Model_buku_tamu (application/models) — pola W1.
*|
*/
class Buku_tamu extends Admin
{

	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_buku_tamu');
	}

	/**
	 * Halaman utama modul: DAFTAR tamu (dengan filter + pagination).
	 *
	 */
	public function index()
	{
		$this->tamu(0);
	}

	/**
	 * Dashboard: kartu statistik + grafik.
	 *
	 */
	public function dashboard()
	{
		$this->is_allowed('bukutamu_view');

		$this->data['stats']          = $this->model_buku_tamu->stats();
		$this->data['followup_count'] = $this->model_buku_tamu->followup_count();
		$this->data['grafik']         = $this->model_buku_tamu->grafik();
		$this->data['badge']          = $this->_badge_map();

		$this->template->title('Buku Tamu Dashboard');
		$this->render('backend/standart/administrator/buku_tamu/buku_tamu_dashboard', $this->data);
	}

	/**
	 * Daftar tamu dengan filter + pagination.
	 *
	 * @var $offset String
	 */
	public function tamu($offset = 0)
	{
		$this->is_allowed('bukutamu_view');

		$flt = $this->_build_filter();

		$this->data['flt']       = $flt;
		$this->data['options']   = $this->model_buku_tamu->options();
		$this->data['statuses']  = $this->model_buku_tamu->statuses();
		$this->data['badge']     = $this->_badge_map();
		$this->data['total']     = $this->model_buku_tamu->count_q($flt);
		$this->data['rows']      = $this->model_buku_tamu->list_q($flt, $this->limit_page, $offset);

		$config = array(
			'base_url'    => 'administrator/buku_tamu/tamu/',
			'total_rows'  => $this->data['total'],
			'per_page'    => $this->limit_page,
			'uri_segment' => 4,
		);

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Buku Tamu List');
		$this->render('backend/standart/administrator/buku_tamu/buku_tamu_list', $this->data);
	}

	/**
	 * Detail satu tamu.
	 *
	 * @var $id String
	 */
	public function view($id)
	{
		$this->is_allowed('bukutamu_view');

		$row = $this->model_buku_tamu->detail($id);
		if ($row === NULL)
		{
			show_404();
		}

		$this->data['row']       = $row;
		$this->data['badge']     = $this->_badge_map();
		$this->data['transisi']  = $this->model_buku_tamu->transisi($row['status']);
		$this->data['options']   = $this->model_buku_tamu->options();
		$this->data['statuses']  = $this->model_buku_tamu->statuses();

		$this->template->title('Buku Tamu Detail');
		$this->render('backend/standart/administrator/buku_tamu/buku_tamu_view', $this->data);
	}

	/**
	 * Filter GET → array $flt (kunci sama dengan kontrak Model_buku_tamu::_apply).
	 */
	private function _build_filter()
	{
		$flt = array();
		$get = $this->input->get();

		// Rentang tanggal (validasi format Y-m-d)
		foreach (array('tanggal_dibuat_awal', 'tanggal_dibuat_akhir', 'kunjungan_awal', 'kunjungan_akhir') as $f)
		{
			if ( ! empty($get[$f]) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $get[$f]))
			{
				$flt[$f] = $get[$f];
			}
		}

		// Dropdown filter
		foreach (array('jenjang_minat', 'tahun_ajaran', 'sumber_info', 'status') as $f)
		{
			if ( ! empty($get[$f]))
			{
				$flt[$f] = trim((string) $get[$f]);
			}
		}

		if ( ! empty($get['q']))
		{
			$flt['q'] = trim((string) $get['q']);
		}

		return $flt;
	}

	/**
	 * Map status → kelas badge AdminLTE.
	 */
	private function _badge_map()
	{
		return array(
			'baru'        => 'primary',
			'terjadwal'   => 'warning',
			'hadir'       => 'success',
			'selesai'     => 'teal',
			'batal'       => 'danger',
			'tidak_hadir' => 'orange',
		);
	}

	/**
	 * Guard aksi ubah data: wajib POST + perm bukutamu_update.
	 * Pemanggilan di awal tiap method POST.
	 */
	private function _post_guard()
	{
		if ($this->input->method(TRUE) !== 'POST')
		{
			show_404();
		}
		if ( ! $this->is_allowed('bukutamu_update', false))
		{
			show_error('Anda tidak memiliki izin untuk melakukan aksi ini.', 403);
		}
		return (int) $this->aauth->get_user_id();
	}

	/**
	 * Ubah status tamu (POST id + status).
	 */
	public function status_save()
	{
		$admin_id = $this->_post_guard();

		$id  = (int) $this->input->post('id');
		$res = $this->model_buku_tamu->set_status($id, $this->input->post('status'), $admin_id);

		set_message($res['msg'], ! empty($res['ok']) ? 'success' : 'error');
		redirect('administrator/buku_tamu/view/' . $id, 'refresh');
	}

	/**
	 * Ubah catatan admin (POST id + catatan_admin).
	 */
	public function catatan_save()
	{
		$admin_id = $this->_post_guard();

		$id     = (int) $this->input->post('id');
		$catatan = mb_substr(strip_tags(trim((string) $this->input->post('catatan_admin'))), 0, 2000);

		$res = $this->model_buku_tamu->set_catatan($id, $catatan);

		set_message($res['msg'], ! empty($res['ok']) ? 'success' : 'error');
		redirect('administrator/buku_tamu/view/' . $id, 'refresh');
	}

	/**
	 * Check-in tamu (POST id) — via kode_tiket.
	 */
	public function checkin_save()
	{
		$admin_id = $this->_post_guard();

		$id  = (int) $this->input->post('id');
		$row = $this->model_buku_tamu->detail($id);

		$res = ($row === NULL)
			? array('ok' => FALSE, 'msg' => 'Tamu tidak ditemukan.')
			: $this->model_buku_tamu->checkin($row['kode_tiket'], $admin_id);

		set_message($res['msg'], ! empty($res['ok']) ? 'success' : 'error');
		redirect('administrator/buku_tamu/view/' . $id, 'refresh');
	}

	/**
	 * Check-out tamu (POST id) — via kode_tiket.
	 */
	public function checkout_save()
	{
		$admin_id = $this->_post_guard();

		$id  = (int) $this->input->post('id');
		$row = $this->model_buku_tamu->detail($id);

		$res = ($row === NULL)
			? array('ok' => FALSE, 'msg' => 'Tamu tidak ditemukan.')
			: $this->model_buku_tamu->checkout($row['kode_tiket'], $admin_id);

		set_message($res['msg'], ! empty($res['ok']) ? 'success' : 'error');
		redirect('administrator/buku_tamu/view/' . $id, 'refresh');
	}

	/**
	 * Hapus tamu — soft delete (POST id).
	 */
	public function delete()
	{
		$admin_id = $this->_post_guard();

		$id  = (int) $this->input->post('id');
		$res = $this->model_buku_tamu->soft_delete($id, $admin_id);

		set_message($res['msg'], ! empty($res['ok']) ? 'success' : 'error');
		redirect('administrator/buku_tamu/tamu', 'refresh');
	}
}


/* End of file Buku_tamu.php */
/* Location: ./modules/buku_tamu/controllers/backend/Buku_tamu.php */
