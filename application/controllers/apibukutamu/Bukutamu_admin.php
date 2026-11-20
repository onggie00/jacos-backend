<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin — endpoint REST admin modul buku_tamu (auth = session Aauth).
 *
 * GET    /apibukutamu/admin/index          → daftar (perm bukutamu_view)
 * GET    /apibukutamu/admin/detail/<id>    → detail (perm bukutamu_view)
 * GET    /apibukutamu/admin/stats          → statistik (perm bukutamu_view)
 * GET    /apibukutamu/admin/export         → export xlsx (perm bukutamu_export)
 * PUT    /apibukutamu/admin/status/<id>    → ubah status (perm bukutamu_update)
 * PUT    /apibukutamu/admin/catatan/<id>   → ubah catatan_admin (perm bukutamu_update)
 * POST   /apibukutamu/admin/checkin        → check-in by kode_tiket (perm bukutamu_update)
 * POST   /apibukutamu/admin/checkout       → check-out by kode_tiket (perm bukutamu_update)
 * DELETE /apibukutamu/admin/detail/<id>    → soft delete (perm bukutamu_update)
 *
 * Logika bisnis didelegasikan ke Model_buku_tamu; controller hanya HTTP layer
 * (auth, parsing body/filter, mapping array('ok','msg') model → respons HTTP).
 */

class Bukutamu_admin extends Bukutamu_base {

	/** Semua endpoint admin: tanpa API key (auth via session Aauth). */
	protected $methods = array(
		'index_get'     => array('key' => FALSE),
		'detail_get'    => array('key' => FALSE),
		'stats_get'     => array('key' => FALSE),
		'export_get'    => array('key' => FALSE),
		'status_put'    => array('key' => FALSE),
		'catatan_put'   => array('key' => FALSE),
		'checkin_post'  => array('key' => FALSE),
		'checkout_post' => array('key' => FALSE),
		'detail_delete' => array('key' => FALSE),
	);

	protected $admin_id = 0;

	public function __construct()
	{
		parent::__construct();

		// REST_Controller extends CI_Controller — lib panel tidak ter-autoload
		// (MY_Controller.php:50 memuat aauth + cc_* saat installation_complete).
		// aauth->is_allowed() butuh cc_app (eventListen) — muat keduanya.
		$this->load->library(array('aauth', 'cc_app'));

		// Sumber tunggal logika bisnis buku tamu.
		$this->load->model('model_buku_tamu');
	}

	/**
	 * Auth guard semua endpoint admin.
	 * Return TRUE bila lolos (lanjut), FALSE bila gagal (respons error sudah dikirim; pemanggil wajib return).
	 * Pemanggilan: if ( ! $this->_admin_require('bukutamu_view')) return;
	 */
	protected function _admin_require($perm)
	{
		if ( ! $this->aauth->is_loggedin())
		{
			$this->_err('Belum login.', 401);
			return FALSE;
		}
		if ( ! $this->aauth->is_allowed($perm))
		{
			$this->_err('Tidak ada hak akses.', 403);
			return FALSE;
		}
		$this->admin_id = (int) $this->aauth->get_user_id();
		return TRUE;
	}

	/**
	 * Parsing hasil mutasi model (array('ok','msg')) → respons HTTP.
	 * Kode gagal dari teks pesan; $fallback_code dipakai bila tidak match.
	 */
	protected function _act($res, $ok_code, $ok_data = NULL, $fallback_code = 400)
	{
		if ( ! empty($res['ok']))
		{
			return $this->_ok($ok_data, isset($res['msg']) ? $res['msg'] : 'OK', $ok_code);
		}

		$msg = isset($res['msg']) ? (string) $res['msg'] : 'Gagal.';
		$low = strtolower($msg);
		if (strpos($low, 'tidak ditemukan') !== FALSE)
		{
			return $this->_err($msg, 404);
		}
		if (strpos($low, 'tidak valid') !== FALSE)
		{
			return $this->_err($msg, 422);
		}
		if (strpos($low, 'tidak diizinkan') !== FALSE)
		{
			return $this->_err($msg, 409);
		}
		return $this->_err($msg, $fallback_code);
	}

	/**
	 * Body request: JSON → form-encoded → $_POST.
	 * PUT/DELETE tidak mengisi $_POST (curl -d), maka baca raw stream dulu.
	 */
	protected function _body()
	{
		$raw = (string) $this->input->raw_input_stream;
		if ($raw !== '')
		{
			$json = json_decode($raw, TRUE);
			if (is_array($json)) return $json;
			parse_str($raw, $form);
			if (is_array($form) AND $form !== array()) return $form;
		}
		$post = $this->input->post();
		return is_array($post) ? $post : array();
	}

	// ------------------------------------------------------------------
	// 1. GET index — daftar tamu
	// ------------------------------------------------------------------
	public function index_get()
	{
		if ( ! $this->_admin_require('bukutamu_view')) return;

		$flt = $this->_apply_filters();
		if (isset($flt['error']))
		{
			return $this->_err($flt['error'], 422);
		}

		// Pagination.
		$per_page = (int) $this->input->get('per_page');
		if ($per_page < 1) $per_page = 20;
		if ($per_page > 100) $per_page = 100;
		$offset = max(0, (int) $this->input->get('offset'));

		// Sort whitelist — divalidasi di model (list_q).
		$sort = $this->input->get('sort');
		$dir = (strtolower((string) $this->input->get('dir')) === 'asc') ? 'ASC' : 'DESC';

		$total = $this->model_buku_tamu->count_q($flt);
		$rows  = $this->model_buku_tamu->list_q($flt, $per_page, $offset, $sort, $dir);

		$items = array();
		foreach ($rows as $r)
		{
			$items[] = $this->_row_ringkas($r);
		}

		$this->_ok(array(
			'items'   => $items,
			'total'   => $total,
			'per_page'=> $per_page,
			'offset'  => $offset,
		));
	}

	// ------------------------------------------------------------------
	// 2. GET detail/<id> — row penuh
	// ------------------------------------------------------------------
	public function detail_get($id)
	{
		if ( ! $this->_admin_require('bukutamu_view')) return;

		$row = $this->model_buku_tamu->detail($id);
		if ($row === NULL)
		{
			return $this->_err('Tamu tidak ditemukan.', 404);
		}
		$this->_ok($row);
	}

	// ------------------------------------------------------------------
	// 3. PUT status/<id>
	// ------------------------------------------------------------------
	public function status_put($id)
	{
		if ( ! $this->_admin_require('bukutamu_update')) return;

		if ($this->model_buku_tamu->detail($id) === NULL)
		{
			return $this->_err('Tamu tidak ditemukan.', 404);
		}

		$body = $this->_body();
		$target = isset($body['status']) ? trim((string) $body['status']) : '';
		if ( ! in_array($target, $this->model_buku_tamu->statuses(), TRUE))
		{
			return $this->_err('Status tidak valid.', 422);
		}

		$res   = $this->model_buku_tamu->set_status((int) $id, $target, $this->admin_id);
		$fresh = $this->model_buku_tamu->detail($id);
		return $this->_act($res, 200, $this->_row_ringkas($fresh));
	}

	// ------------------------------------------------------------------
	// 4. PUT catatan/<id>
	// ------------------------------------------------------------------
	public function catatan_put($id)
	{
		if ( ! $this->_admin_require('bukutamu_update')) return;

		if ($this->model_buku_tamu->detail($id) === NULL)
		{
			return $this->_err('Tamu tidak ditemukan.', 404);
		}

		$body = $this->_body();
		if ( ! array_key_exists('catatan_admin', $body))
		{
			return $this->_err('catatan_admin wajib dikirim.', 422);
		}

		$catatan = trim(strip_tags((string) $body['catatan_admin']));
		if (mb_strlen($catatan) > 2000)
		{
			return $this->_err('catatan_admin maksimal 2000 karakter.', 422);
		}

		$res   = $this->model_buku_tamu->set_catatan((int) $id, $catatan);
		$fresh = $this->model_buku_tamu->detail($id);
		return $this->_act($res, 200, $this->_row_ringkas($fresh));
	}

	// ------------------------------------------------------------------
	// 5. POST checkin
	// ------------------------------------------------------------------
	public function checkin_post()
	{
		if ( ! $this->_admin_require('bukutamu_update')) return;

		$kode = $this->_tiket_kode();
		if ($kode === NULL) return;

		$res = $this->model_buku_tamu->checkin($kode, $this->admin_id);
		if ( ! $res['ok'])
		{
			return $this->_act($res, 200, NULL, 409);
		}
		$row = $res['row'];

		$this->_ok(array(
			'kode_tiket'           => $row['kode_tiket'],
			'nama_orangtua'        => $row['nama_orangtua'],
			'nama_panggilan_anak'  => $row['nama_panggilan_anak'],
			'checkin_at'           => $row['checkin_at'],
		), 'Check-in berhasil.');
	}

	// ------------------------------------------------------------------
	// 6. POST checkout
	// ------------------------------------------------------------------
	public function checkout_post()
	{
		if ( ! $this->_admin_require('bukutamu_update')) return;

		$kode = $this->_tiket_kode();
		if ($kode === NULL) return;

		$res = $this->model_buku_tamu->checkout($kode, $this->admin_id);
		if ( ! $res['ok'])
		{
			return $this->_act($res, 200, NULL, 409);
		}
		$row = $res['row'];

		$this->_ok(array(
			'kode_tiket'           => $row['kode_tiket'],
			'nama_orangtua'        => $row['nama_orangtua'],
			'nama_panggilan_anak'  => $row['nama_panggilan_anak'],
			'checkout_at'          => $row['checkout_at'],
		), 'Check-out berhasil.');
	}

	// ------------------------------------------------------------------
	// 7. DELETE detail/<id> — soft delete
	// ------------------------------------------------------------------
	public function detail_delete($id)
	{
		if ( ! $this->_admin_require('bukutamu_update')) return;

		$res = $this->model_buku_tamu->soft_delete((int) $id, $this->admin_id);
		return $this->_act($res, 200, array('id' => (int) $id));
	}

	// ------------------------------------------------------------------
	// 8. GET stats
	// ------------------------------------------------------------------
	public function stats_get()
	{
		if ( ! $this->_admin_require('bukutamu_view')) return;

		$this->_ok($this->model_buku_tamu->stats());
	}

	// ------------------------------------------------------------------
	// 9. GET export — xlsx 2 sheet (PHPExcel bundel, pola Dashboard_psb)
	// ------------------------------------------------------------------
	public function export_get()
	{
		if ( ! $this->_admin_require('bukutamu_export')) return;

		$flt = $this->_apply_filters();
		if (isset($flt['error']))
		{
			return $this->_err($flt['error'], 422);
		}

		// Tanpa pagination — semua baris lolos filter, sort id desc.
		$rows = $this->model_buku_tamu->list_q($flt, 0, 0, 'id', 'DESC');

		// PHPExcel bundel (2015) men-trigger deprecation notice PHP 7.4
		// (curly-brace offset di Shared/String.php:526) yang CI cetak ke output
		// dan merusak stream xlsx — matikan reporting deprecated/notice khusus export.
		$old_level = error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
		$this->load->library('Excel/PHPExcel');
		$objPHPExcel = new PHPExcel();

		$this->_export_ringkasan($objPHPExcel, $rows);
		$this->_export_detail($objPHPExcel, $rows);

		$objPHPExcel->setActiveSheetIndex(0);

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="buku-tamu-' . date('Ymd-Hi') . '.xlsx"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
		error_reporting($old_level);
	}

	// ------------------------------------------------------------------
	// Helpers internal
	// ------------------------------------------------------------------

	/** Kode tiket dari body; error respons (422/404) bila kosong/tak ada. Return NULL bila gagal. */
	protected function _tiket_kode()
	{
		$body = $this->_body();
		$kode = isset($body['kode_tiket']) ? trim((string) $body['kode_tiket']) : '';
		if ($kode === '')
		{
			$this->_err('kode_tiket wajib dikirim.', 422);
			return NULL;
		}
		if ($this->model_buku_tamu->by_kode($kode) === NULL)
		{
			$this->_err('Tiket tidak ditemukan.', 404);
			return NULL;
		}
		return $kode;
	}

	/**
	 * Terapkan filter query-string ke builder aktif (index_get + export_get).
	 * @return array('error' => pesan 422) bila filter invalid, else array().
	 */
	protected function _apply_filters()
	{
		$opts = Bukutamu_base::_options();
		$get  = $this->input->get();

		// Rentang tanggal (YYYY-MM-DD).
		foreach (array('tanggal_dibuat_awal', 'tanggal_dibuat_akhir', 'kunjungan_awal', 'kunjungan_akhir') as $f)
		{
			$v = isset($get[$f]) ? trim((string) $get[$f]) : '';
			if ($v === '') continue;
			$dt = DateTime::createFromFormat('Y-m-d', $v);
			if ($dt === FALSE OR $dt->format('Y-m-d') !== $v)
			{
				return array('error' => 'Format tanggal tidak valid (YYYY-MM-DD): ' . $f . '.');
			}
		}

		$jenjang = isset($get['jenjang_minat']) ? trim((string) $get['jenjang_minat']) : '';
		if ($jenjang !== '' AND ! in_array($jenjang, $opts['jenjang_minat'], TRUE))
		{
			return array('error' => 'jenjang_minat tidak ada dalam daftar.');
		}

		$status = isset($get['status']) ? trim((string) $get['status']) : '';
		if ($status !== '' AND ! in_array($status, $this->model_buku_tamu->statuses(), TRUE))
		{
			return array('error' => 'status tidak ada dalam daftar.');
		}

		$sumber = isset($get['sumber_info']) ? trim((string) $get['sumber_info']) : '';
		if ($sumber !== '' AND ! in_array($sumber, $opts['sumber_info'], TRUE))
		{
			return array('error' => 'sumber_info tidak ada dalam daftar.');
		}

		return array();
	}

	/** Field ringkas untuk list / hasil mutasi. */
	protected function _row_ringkas($r)
	{
		return array(
			'id'                  => (int) $r['id'],
			'kode_tiket'          => $r['kode_tiket'],
			'nama_orangtua'       => $r['nama_orangtua'],
			'nama_panggilan_anak' => $r['nama_panggilan_anak'],
			'jenjang_minat'       => $r['jenjang_minat'],
			'tahun_ajaran'        => $r['tahun_ajaran'],
			'no_whatsapp'         => $r['no_whatsapp'],
			'tanggal_kunjungan'   => $r['tanggal_kunjungan'],
			'sesi_kunjungan'      => $r['sesi_kunjungan'],
			'status'              => $r['status'],
			'created_at'          => $r['created_at'],
			'updated_at'          => $r['updated_at'],
		);
	}

	// ------------------------------------------------------------------
	// Export — Sheet 1 Ringkasan
	// ------------------------------------------------------------------

	/**
	 * Ringkasan dihitung dari $rows (result_array detail yang sama, sudah
	 * lolos filter) — konsisten: sumber tunggal untuk kedua sheet.
	 */
	protected function _export_ringkasan($objPHPExcel, $rows)
	{
		$sheet = $objPHPExcel->setActiveSheetIndex(0);
		$sheet->setTitle('Ringkasan');

		$per_status = array();
		$per_jenjang = array();
		$per_sumber = array();
		$per_bulan = array();
		foreach ($rows as $r)
		{
			$st = ($r['status'] === '') ? '-' : $r['status'];
			$per_status[$st] = (isset($per_status[$st])) ? $per_status[$st] + 1 : 1;

			$jn = ($r['jenjang_minat'] === '') ? '-' : $r['jenjang_minat'];
			$per_jenjang[$jn] = (isset($per_jenjang[$jn])) ? $per_jenjang[$jn] + 1 : 1;

			$sm = ($r['sumber_info'] === NULL OR $r['sumber_info'] === '') ? '(kosong)' : $r['sumber_info'];
			$per_sumber[$sm] = (isset($per_sumber[$sm])) ? $per_sumber[$sm] + 1 : 1;

			$bl = substr((string) $r['created_at'], 0, 7); // YYYY-MM
			$per_bulan[$bl] = (isset($per_bulan[$bl])) ? $per_bulan[$bl] + 1 : 1;
		}

		$sheet->setCellValue('A1', 'LAPORAN BUKU TAMU');
		$sheet->setCellValue('A2', 'Diekspor: ' . date('d-m-Y H:i') . '  |  Jumlah baris (lolos filter): ' . count($rows));
		$sheet->getStyle('A1')->getFont()->setBold(TRUE)->setSize(14);

		$r = 4;
		$r = $this->_ringkasan_blok($sheet, $r, 'TOTAL PER STATUS', $per_status);
		$r = $this->_ringkasan_blok($sheet, $r, 'TOTAL PER JENJANG', $per_jenjang);
		$r = $this->_ringkasan_blok($sheet, $r, 'TOTAL PER SUMBER INFO', $per_sumber);
		$r = $this->_ringkasan_blok($sheet, $r, 'TOTAL PER BULAN', $per_bulan);

		$sheet->getColumnDimension('A')->setWidth(32);
		$sheet->getColumnDimension('B')->setWidth(12);
	}

	/** Cetak 1 blok ringkasan (judul + pasangan label/angka). Return baris berikutnya. */
	protected function _ringkasan_blok($sheet, $startRow, $judul, $data)
	{
		ksort($data);
		$sheet->setCellValue('A' . $startRow, $judul);
		$sheet->getStyle('A' . $startRow)->getFont()->setBold(TRUE);
		$sheet->getStyle('A' . $startRow . ':B' . $startRow)->applyFromArray(array(
			'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
		));
		$row = $startRow + 1;
		foreach ($data as $k => $v)
		{
			$sheet->setCellValue('A' . $row, $k);
			$sheet->setCellValue('B' . $row, (int) $v);
			$sheet->getStyle('A' . $row . ':B' . $row)->applyFromArray(array(
				'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
			));
			$row++;
		}
		if ($data === array())
		{
			$sheet->setCellValue('A' . $row, '(tidak ada data)');
			$row++;
		}
		return $row + 1;
	}

	// ------------------------------------------------------------------
	// Export — Sheet 2 Detail
	// ------------------------------------------------------------------

	/** Kolom Detail persis PRD §9. */
	protected function _export_detail($objPHPExcel, $rows)
	{
		$objPHPExcel->createSheet();
		$sheet = $objPHPExcel->setActiveSheetIndex(1);
		$sheet->setTitle('Detail');

		$headers = array(
			'NOMOR KUNJUNGAN', 'TANGGAL DIBUAT', 'NAMA ORANGTUA', 'NAMA PANGGILAN ANAK',
			'USIA ANAK', 'JENJANG MINAT', 'TAHUN AJARAN', 'NO WHATSAPP', 'EMAIL', 'TOPIK',
			'INGIN TOUR', 'TANGGAL KUNJUNGAN', 'SESI', 'JUMLAH PESERTA', 'ANAK IKUT',
			'SUMBER INFORMASI', 'PESAN', 'STATUS', 'TERAKHIR DIUBAH',
		);
		foreach ($headers as $i => $h)
		{
			$col = PHPExcel_Cell::stringFromColumnIndex($i);
			$sheet->setCellValue($col . '1', $h);
		}

		// Header: bold + background abu + border tipis.
		$lastCol = PHPExcel_Cell::stringFromColumnIndex(count($headers) - 1);
		$sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray(array(
			'font'     => array('bold' => TRUE),
			'fill'     => array(
				'type'  => PHPExcel_Style_Fill::FILL_SOLID,
				'color' => array('rgb' => 'DDDDDD'),
			),
			'borders'  => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
		));

		// Lebar kolom eksplisit (autoSize tersedia di bundel ini, tapi eksplisit lebih stabil).
		$widths = array(16, 14, 24, 20, 10, 14, 16, 16, 24, 22, 10, 16, 8, 14, 10, 20, 40, 12, 16);
		foreach ($widths as $i => $w)
		{
			$sheet->getColumnDimension(PHPExcel_Cell::stringFromColumnIndex($i))->setWidth($w);
		}

		$rowNum = 2;
		foreach ($rows as $r)
		{
			$vals = array(
				$r['kode_tiket'],
				date('d-m-Y H:i:s', strtotime($r['created_at'])),
				$r['nama_orangtua'],
				$r['nama_panggilan_anak'],
				$this->_usia_label($r['usia_anak_tahun'], $r['usia_anak_bulan']),
				$r['jenjang_minat'],
				$r['tahun_ajaran'],
				$r['no_whatsapp'],
				$r['email'],
				$this->_topik_label($r['topik_ditanyakan']),
				((int) $r['ingin_tour'] === 1) ? 'Ya' : 'Tidak',
				($r['tanggal_kunjungan'] !== NULL AND $r['tanggal_kunjungan'] !== '') ? date('d-m-Y', strtotime($r['tanggal_kunjungan'])) : '',
				$r['sesi_kunjungan'],
				$r['jumlah_peserta'],
				($r['anak_ikut'] === NULL) ? 'Tidak' : (((int) $r['anak_ikut'] === 1) ? 'Ya' : 'Tidak'),
				$this->_sumber_label($r['sumber_info'], $r['sumber_info_lainnya']),
				($r['pesan'] !== NULL) ? strip_tags($r['pesan']) : '',
				$r['status'],
				($r['updated_at'] !== NULL) ? date('d-m-Y H:i:s', strtotime($r['updated_at'])) : '',
			);
			foreach ($vals as $i => $v)
			{
				$sheet->setCellValueByColumnAndRow($i, $rowNum, $v);
			}
			$rowNum++;
		}
	}

	/** "5 th 3 bln" / "5 th" bila bulan 0. */
	protected function _usia_label($tahun, $bulan)
	{
		$tahun = (int) $tahun;
		$bulan = (int) $bulan;
		$out = $tahun . ' th';
		if ($bulan > 0) $out .= ' ' . $bulan . ' bln';
		return $out;
	}

	/** Decode JSON topik → "kurikulum, biaya". */
	protected function _topik_label($json)
	{
		$arr = ($json !== NULL AND $json !== '') ? json_decode($json, TRUE) : NULL;
		if ( ! is_array($arr) OR $arr === array()) return '';
		return implode(', ', $arr);
	}

	/** sumber_info (+ " - " lainnya bila ada). */
	protected function _sumber_label($sumber, $lainnya)
	{
		if ($sumber === NULL OR $sumber === '') return '';
		$out = $sumber;
		if ($lainnya !== NULL AND $lainnya !== '') $out .= ' - ' . $lainnya;
		return $out;
	}
}
