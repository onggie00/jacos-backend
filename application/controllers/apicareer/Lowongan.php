<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Lowongan (publik, tanpa login).
 * Hanya is_published=1 dan dalam jendela buka/tutup masing-masing.
 */

class Lowongan extends Career_base {

	// GET apicareer/Lowongan
	public function index_get()
	{
		// L10: filter jendela buka/tutup di SQL (pemakaian kolom tanggal).
		$today = date('Y-m-d');
		$rows = $this->db->select('id_job_posting, title, description, opening_date, closing_date, job_type')
			->where('is_published', 1)
			->group_start()
				->where('opening_date IS NULL', NULL, FALSE)
				->or_where('opening_date <=', $today)
			->group_end()
			->group_start()
				->where('closing_date IS NULL', NULL, FALSE)
				->or_where('closing_date >=', $today)
			->group_end()
			->order_by('id_job_posting', 'DESC')
			->get('career_job_postings')
			->result_array();

		$this->_ok($rows, 'OK');
	}

	// GET apicareer/Lowongan/detail/<id>  (+ daftar persyaratan lowongan)
	public function detail_get($id = 0)
	{
		$posting = $this->db->where('id_job_posting', (int) $id)->where('is_published', 1)->get('career_job_postings')->row();

		if ($posting === NULL OR ! $this->_posting_is_open($posting))
		{
return $this->_err('Lowongan tidak ditemukan atau sudah ditutup.', 404);
		}

		$requirements = $this->db->select('id_job_posting_requirement, requirement_name, requirement_type, input_type, allowed_formats, max_file_size_kb, display_order')
			->where('id_job_posting', (int) $posting->id_job_posting)
			->order_by('display_order, id_job_posting_requirement')
			->get('career_job_posting_requirements')
			->result_array();

		$ret = array(
			'id_job_posting' => (int) $posting->id_job_posting,
			'title'          => $posting->title,
			'description'    => $posting->description,
			'opening_date'   => $posting->opening_date,
			'closing_date'   => $posting->closing_date,
			'job_type'       => $posting->job_type,
			'requirements'   => $requirements,
		);

		$this->_ok($ret, 'OK');
	}
}
