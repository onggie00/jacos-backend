<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model_buku_tamu — sumber tunggal logika bisnis modul buku_tamu.
 *
 * Dipakai oleh:
 * - application/libraries/Bukutamu_base.php (options)
 * - application/controllers/apibukutamu/Bukutamu_admin.php (list/detail/mutasi)
 *
 * Kontrak: semua method query builder (tanpa concat string input),
 * row aktif = deleted_at IS NULL.
 */
class Model_buku_tamu extends CI_Model {

	/** Daftar status tamu. */
	public $status_list = array('baru', 'terjadwal', 'hadir', 'selesai', 'batal', 'tidak_hadir');

	/** Transisi legal (PRD §8). Terminal: selesai/batal/tidak_hadir. */
	protected $_transisi_map = array(
		'baru'        => array('terjadwal', 'batal'),
		'terjadwal'   => array('hadir', 'batal', 'tidak_hadir'),
		'hadir'       => array('selesai', 'terjadwal'), // terjadwal = koreksi salah tandai
		'selesai'     => array(),
		'batal'       => array(),
		'tidak_hadir' => array(),
	);

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// ------------------------------------------------------------------
	// Status
	// ------------------------------------------------------------------

	/** Daftar status valid. */
	public function statuses()
	{
		return $this->status_list;
	}

	/** Transisi legal dari satu status (array kosong bila tidak dikenal/terminal). */
	public function transisi($dari)
	{
		return isset($this->_transisi_map[$dari]) ? $this->_transisi_map[$dari] : array();
	}

	/** TRUE bila transisi $dari → $ke legal. FALSE bila $dari tidak dikenal. */
	public function bisa_transisi($dari, $ke)
	{
		if ( ! isset($this->_transisi_map[$dari])) return FALSE;
		return in_array($ke, $this->_transisi_map[$dari], TRUE);
	}

	// ------------------------------------------------------------------
	// Opsi dropdown/validasi (sumber tunggal Bukutamu_base::_options)
	// ------------------------------------------------------------------

	public function options()
	{
		return array(
			'jenjang_minat' => array('KB', 'TK_A', 'TK_B', 'KONSULTASI'),
			'tahun_ajaran'  => array('2027/2028', 'TAHUN_BERIKUTNYA', 'BELUM_MENENTUKAN'),
			'topik'         => array('kurikulum', 'biaya', 'jadwal', 'fasilitas', 'psb', 'lainnya'),
			'sesi'          => array('PAGI', 'SIANG'),
			'sumber_info'   => array('SOSIAL_MEDIA', 'WEBSITE', 'POMG', 'BROSUR', 'IKLAN', 'GOOGLE', 'LAINNYA'),
		);
	}

	// ------------------------------------------------------------------
	// Counter
	// ------------------------------------------------------------------

	/** Jumlah tamu berstatus 'baru' (belum difollowup). */
	public function followup_count()
	{
		return (int) $this->db->where('status', 'baru')
			->where('deleted_at IS NULL', NULL, FALSE)
			->count_all_results('buku_tamu');
	}

	/**
	 * Statistik dashboard:
	 * hari_ini (tanggal_kunjungan = hari ini), mendatang (tanggal_kunjungan >=
	 * hari ini AND status terjadwal), bulan_ini + per_jenjang (created_at
	 * bulan berjalan, 1 query group_by).
	 */
	public function stats()
	{
		$today       = date('Y-m-d');
		$month_start = date('Y-m-01 00:00:00');

		$hari_ini = (int) $this->db->where('deleted_at IS NULL', NULL, FALSE)
			->where('tanggal_kunjungan', $today)
			->count_all_results('buku_tamu');

		$mendatang = (int) $this->db->where('deleted_at IS NULL', NULL, FALSE)
			->where('tanggal_kunjungan >=', $today)
			->where('status', 'terjadwal')
			->count_all_results('buku_tamu');

		// 1 query untuk bulan_ini + per_jenjang (group_by).
		$this->db->select('jenjang_minat, COUNT(*) AS total', FALSE)
			->where('deleted_at IS NULL', NULL, FALSE)
			->where('created_at >=', $month_start)
			->group_by('jenjang_minat');
		$per_jenjang = array();
		$bulan_ini   = 0;
		foreach ($this->db->get('buku_tamu')->result_array() as $r)
		{
			$per_jenjang[$r['jenjang_minat']] = (int) $r['total'];
			$bulan_ini += (int) $r['total'];
		}

		return array(
			'hari_ini'    => $hari_ini,
			'mendatang'   => $mendatang,
			'bulan_ini'   => $bulan_ini,
			'per_jenjang' => $per_jenjang,
		);
	}

	// ------------------------------------------------------------------
	// Daftar + filter
	// ------------------------------------------------------------------

	/**
	 * Terapkan filter $flt pada builder aktif. Kunci:
	 * tanggal_dibuat_awal/akhir, kunjungan_awal/akhir (YYYY-MM-DD),
	 * jenjang_minat, status, tahun_ajaran, sumber_info, q.
	 */
	protected function _apply($flt)
	{
		$flt = is_array($flt) ? $flt : array();

		$this->db->where('deleted_at IS NULL', NULL, FALSE);

		if ( ! empty($flt['tanggal_dibuat_awal']))
		{
			$this->db->where('created_at >=', $flt['tanggal_dibuat_awal'] . ' 00:00:00');
		}
		if ( ! empty($flt['tanggal_dibuat_akhir']))
		{
			$this->db->where('created_at <=', $flt['tanggal_dibuat_akhir'] . ' 23:59:59');
		}
		if ( ! empty($flt['kunjungan_awal']))
		{
			$this->db->where('tanggal_kunjungan >=', $flt['kunjungan_awal']);
		}
		if ( ! empty($flt['kunjungan_akhir']))
		{
			$this->db->where('tanggal_kunjungan <=', $flt['kunjungan_akhir']);
		}
		if ( ! empty($flt['jenjang_minat']))
		{
			$this->db->where('jenjang_minat', (string) $flt['jenjang_minat']);
		}
		if ( ! empty($flt['status']))
		{
			$this->db->where('status', (string) $flt['status']);
		}
		if ( ! empty($flt['tahun_ajaran']))
		{
			$this->db->where('tahun_ajaran', (string) $flt['tahun_ajaran']);
		}
		if ( ! empty($flt['sumber_info']))
		{
			$this->db->where('sumber_info', (string) $flt['sumber_info']);
		}
		if ( ! empty($flt['q']))
		{
			$this->db->group_start()
				->like('nama_orangtua', (string) $flt['q'])
				->or_like('nama_panggilan_anak', (string) $flt['q'])
				->or_like('kode_tiket', (string) $flt['q'])
				->group_end();
		}
	}

	/**
	 * Rows daftar tamu (result_array). Sort whitelist:
	 * id/created_at/tanggal_kunjungan/status; di luar whitelist → id DESC.
	 */
	public function list_q($flt, $per_page = 0, $offset = 0, $sort = 'id', $dir = 'DESC')
	{
		$whitelist = array('id', 'created_at', 'tanggal_kunjungan', 'status');
		if ( ! in_array((string) $sort, $whitelist, TRUE)) $sort = 'id';
		$dir = (strtoupper((string) $dir) === 'ASC') ? 'ASC' : 'DESC';

		$this->_apply($flt);
		$this->db->order_by($sort, $dir);
		if ((int) $per_page > 0)
		{
			$this->db->limit((int) $per_page, max(0, (int) $offset));
		}
		return $this->db->get('buku_tamu')->result_array();
	}

	/** Jumlah baris sesuai filter $flt. */
	public function count_q($flt)
	{
		$this->_apply($flt);
		return (int) $this->db->count_all_results('buku_tamu');
	}

	// ------------------------------------------------------------------
	// Row
	// ------------------------------------------------------------------

	/** Row aktif by id (array) atau NULL. */
	public function detail($id)
	{
		$row = $this->db->where('id', (int) $id)
			->where('deleted_at IS NULL', NULL, FALSE)
			->get('buku_tamu')->row_array();
		return ($row === NULL OR ! isset($row['id'])) ? NULL : $row;
	}

	/** Row aktif by kode_tiket (array) atau NULL. */
	public function by_kode($kode)
	{
		$row = $this->db->where('kode_tiket', (string) $kode)
			->where('deleted_at IS NULL', NULL, FALSE)
			->get('buku_tamu')->row_array();
		return ($row === NULL OR ! isset($row['id'])) ? NULL : $row;
	}

	// ------------------------------------------------------------------
	// Mutasi (return array('ok'=>bool,'msg'=>string[,'row'=>array]))
	// ------------------------------------------------------------------

	/**
	 * Ubah status (status sama = no-op legal, seperti perilaku controller lama).
	 * msg gagal: 'Tamu tidak ditemukan.' / 'Status tidak valid.' /
	 * 'Perubahan status tidak diizinkan (dari X ke Y).'
	 */
	public function set_status($id, $status, $admin_id)
	{
		$row = $this->detail($id);
		if ($row === NULL)
		{
			return array('ok' => FALSE, 'msg' => 'Tamu tidak ditemukan.');
		}

		$target = trim((string) $status);
		if ( ! in_array($target, $this->status_list, TRUE))
		{
			return array('ok' => FALSE, 'msg' => 'Status tidak valid.');
		}

		$asal = $row['status'];
		if ($target !== $asal AND ! $this->bisa_transisi($asal, $target))
		{
			return array('ok' => FALSE, 'msg' => 'Perubahan status tidak diizinkan (dari ' . $asal . ' ke ' . $target . ').');
		}

		$this->db->where('id', (int) $id)->update('buku_tamu', array(
			'status'            => $target,
			'status_changed_at' => date('Y-m-d H:i:s'),
			'status_changed_by' => (int) $admin_id,
		));

		return array('ok' => TRUE, 'msg' => 'Status diperbarui.');
	}

	/** Update hanya catatan_admin. */
	public function set_catatan($id, $catatan)
	{
		$row = $this->detail($id);
		if ($row === NULL)
		{
			return array('ok' => FALSE, 'msg' => 'Tamu tidak ditemukan.');
		}

		$this->db->where('id', (int) $id)->update('buku_tamu', array(
			'catatan_admin' => ($catatan === '') ? NULL : (string) $catatan,
		));

		return array('ok' => TRUE, 'msg' => 'Catatan diperbarui.');
	}

	/**
	 * Check-in by kode_tiket: hanya status terjadwal → hadir.
	 * msg gagal: 'Tiket tidak ditemukan.' / 'Check-in hanya untuk tamu berstatus terjadwal.'
	 */
	public function checkin($kode, $admin_id)
	{
		$row = $this->by_kode($kode);
		if ($row === NULL)
		{
			return array('ok' => FALSE, 'msg' => 'Tiket tidak ditemukan.');
		}
		if ($row['status'] !== 'terjadwal')
		{
			return array('ok' => FALSE, 'msg' => 'Check-in hanya untuk tamu berstatus terjadwal.');
		}

		$now = date('Y-m-d H:i:s');
		$this->db->where('id', (int) $row['id'])->update('buku_tamu', array(
			'status'            => 'hadir',
			'checkin_at'        => $now,
			'status_changed_at' => $now,
			'status_changed_by' => (int) $admin_id,
		));
		$row = $this->detail($row['id']);
		$row['checkin_at'] = $now;

		return array('ok' => TRUE, 'msg' => 'Check-in berhasil.', 'row' => $row);
	}

	/**
	 * Check-out by kode_tiket: hanya status hadir → selesai.
	 * msg gagal: 'Tiket tidak ditemukan.' / 'Check-out hanya untuk tamu berstatus hadir.'
	 */
	public function checkout($kode, $admin_id)
	{
		$row = $this->by_kode($kode);
		if ($row === NULL)
		{
			return array('ok' => FALSE, 'msg' => 'Tiket tidak ditemukan.');
		}
		if ($row['status'] !== 'hadir')
		{
			return array('ok' => FALSE, 'msg' => 'Check-out hanya untuk tamu berstatus hadir.');
		}

		$now = date('Y-m-d H:i:s');
		$this->db->where('id', (int) $row['id'])->update('buku_tamu', array(
			'status'            => 'selesai',
			'checkout_at'       => $now,
			'status_changed_at' => $now,
			'status_changed_by' => (int) $admin_id,
		));
		$row = $this->detail($row['id']);
		$row['checkout_at'] = $now;

		return array('ok' => TRUE, 'msg' => 'Check-out berhasil.', 'row' => $row);
	}

	// ------------------------------------------------------------------
	// Grafik dashboard (backend Buku_tamu)
	// ------------------------------------------------------------------

	/**
	 * Data grafik dashboard. Semua aktif (deleted_at IS NULL), query builder.
	 * - per_jenjang/sumber: count created_at bulan berjalan (group_by kolom).
	 * - topik: decode JSON topik_ditanyakan rows bulan berjalan (PHP json_decode),
	 *   loop frekuensi tiap topik.
	 * - tren: array of array('tanggal','total') 14 hari terakhir created_at
	 *   (group_by tanggal, hari kosong diisi 0).
	 */
	public function grafik()
	{
		$month_start = date('Y-m-01 00:00:00');

		$per_jenjang = array();
		$this->db->select('jenjang_minat, COUNT(*) AS total', FALSE)
			->where('deleted_at IS NULL', NULL, FALSE)
			->where('created_at >=', $month_start)
			->group_by('jenjang_minat');
		foreach ($this->db->get('buku_tamu')->result_array() as $r)
		{
			$per_jenjang[$r['jenjang_minat']] = (int) $r['total'];
		}

		$sumber = array();
		$this->db->select('sumber_info, COUNT(*) AS total', FALSE)
			->where('deleted_at IS NULL', NULL, FALSE)
			->where('created_at >=', $month_start)
			->group_by('sumber_info');
		foreach ($this->db->get('buku_tamu')->result_array() as $r)
		{
			$per_key = ($r['sumber_info'] === NULL OR $r['sumber_info'] === '') ? '(kosong)' : $r['sumber_info'];
			$sumber[$per_key] = (int) $r['total'];
		}

		$topik = array();
		$this->db->select('topik_ditanyakan')
			->where('deleted_at IS NULL', NULL, FALSE)
			->where('created_at >=', $month_start)
			->where('topik_ditanyakan IS NOT NULL', NULL, FALSE);
		foreach ($this->db->get('buku_tamu')->result_array() as $r)
		{
			$arr = json_decode((string) $r['topik_ditanyakan'], TRUE);
			if ( ! is_array($arr)) continue;
			foreach ($arr as $t)
			{
				$t = trim((string) $t);
				if ($t === '') continue;
				$topik[$t] = isset($topik[$t]) ? $topik[$t] + 1 : 1;
			}
		}
		arsort($topik);

		$tren = array();
		$by_date = array();
		$start = date('Y-m-d 00:00:00', strtotime('-13 days'));
		$this->db->select('DATE(created_at) AS tanggal, COUNT(*) AS total', FALSE)
			->where('deleted_at IS NULL', NULL, FALSE)
			->where('created_at >=', $start)
			->group_by('DATE(created_at)');
		foreach ($this->db->get('buku_tamu')->result_array() as $r)
		{
			$by_date[$r['tanggal']] = (int) $r['total'];
		}
		for ($i = 13; $i >= 0; $i--)
		{
			$d = date('Y-m-d', strtotime('-' . $i . ' days'));
			$tren[] = array('tanggal' => $d, 'total' => isset($by_date[$d]) ? $by_date[$d] : 0);
		}

		return array(
			'per_jenjang' => $per_jenjang,
			'sumber'      => $sumber,
			'topik'       => $topik,
			'tren'        => $tren,
		);
	}

	/** Soft delete (set deleted_at). */
	public function soft_delete($id, $admin_id)
	{
		$row = $this->detail($id);
		if ($row === NULL)
		{
			return array('ok' => FALSE, 'msg' => 'Tamu tidak ditemukan.');
		}

		$this->db->where('id', (int) $id)->update('buku_tamu', array(
			'deleted_at' => date('Y-m-d H:i:s'),
		));

		return array('ok' => TRUE, 'msg' => 'Tamu dihapus (soft delete).');
	}
}
