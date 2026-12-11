<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
*| --------------------------------------------------------------------------
*| Biaya Cicilan Admission Controller
*| --------------------------------------------------------------------------
*| Model cicilan admission 3 term per jenjang & tipe (internal/eksternal).
*| Validasi: jumlah Term1+Term2+Term3 = total admission pada basis diskon pilihan.
*| P/K INTERNAL belum boleh diisi (tidak ada di dokumen — menunggu sekolah #12).
*/
class Biaya_cicilan_admission extends Admin
{

	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_biaya_cicilan_admission');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/** pasangan jenjang+tipe yang boleh dikonfigurasi (seed dokumen + SD);
	*  P/K internal tertahan menunggu keputusan sekolah (#12) */
	private $pairs_allowed = [
		'SD' => ['internal', 'eksternal'],
		'P1' => ['eksternal'],
		'P2' => ['eksternal'],
		'K1' => ['eksternal'],
		'K2' => ['eksternal'],
	];

	public function index($offset = 0)
	{
		$this->is_allowed('biaya_cicilan_admission_list');

		$filter = $this->input->get('q');
		$field  = $this->input->get('f');

		$rows = $this->model_biaya_cicilan_admission->get($filter, $field, 1000, $offset);

		// kelompokkan per jenjang+tipe
		$groups = [];
		foreach ($rows as $row) {
			$key = $row->jenjang.'|'.$row->tipe;
			if (!isset($groups[$key])) {
				$groups[$key] = (object) ['jenjang' => $row->jenjang, 'tipe' => $row->tipe, 'basis_diskon' => $row->basis_diskon, 'terms' => []];
			}
			$groups[$key]->terms[$row->term] = $row;
		}
		foreach ($groups as $key => $g) {
			$tot = $this->model_biaya_cicilan_admission->total_admission($g->jenjang, $g->tipe);
			$g->total_raw = $tot ? $tot['total_raw'] : null;
			$g->total_sesudah_diskon = $tot ? $tot['total_sesudah_diskon'] : null;
			$sum = 0;
			foreach ($g->terms as $t) { $sum += (int) $t->nominal; }
			$g->sum_terms = $sum;
			$basis_total = ($g->basis_diskon === 'sebelum_diskon') ? $g->total_raw : $g->total_sesudah_diskon;
			$g->valid = ($basis_total !== null && $basis_total > 0 && $sum === (int) $basis_total);
		}

		$this->data['groups'] = $groups;
		$this->data['jenjangs'] = $this->model_biaya_cicilan_admission->jenjang_labels();
		$this->data['pairs_allowed'] = $this->pairs_allowed;

		$this->template->title('Biaya Cicilan Admission List');
		$this->render('backend/standart/administrator/biaya_cicilan_admission/biaya_cicilan_admission_list', $this->data);
	}

	public function add()
	{
		$this->is_allowed('biaya_cicilan_admission_add');

		$this->template->title('Biaya Cicilan Admission New');
		$this->render('backend/standart/administrator/biaya_cicilan_admission/biaya_cicilan_admission_add', $this->data);
	}

	/** pasangan yang dipilih tersedia? (P/K internal ditolak s/d sekolah menjawab) */
	private function pair_allowed($jenjang, $tipe)
	{
		return isset($this->pairs_allowed[$jenjang]) && in_array($tipe, $this->pairs_allowed[$jenjang], true);
	}

	private function _save_pair($jenjang, $tipe)
	{
		if (!$this->pair_allowed($jenjang, $tipe)) {
			return ['success' => false, 'message' => 'Cicilan '.$jenjang.' internal belum ada di dokumen — menunggu konfirmasi sekolah (poin #12)'];
		}

		$tot = $this->model_biaya_cicilan_admission->total_admission($jenjang, $tipe);
		if (!$tot || $tot['total_raw'] <= 0) {
			return ['success' => false, 'message' => 'Total admission utk '.$jenjang.' ('.$tipe.') belum dikonfigurasi di biaya_pendaftaran'];
		}

		$basis = ($this->input->post('basis_diskon') === 'sebelum_diskon') ? 'sebelum_diskon' : 'sesudah_diskon';
		$basis_total = ($basis === 'sebelum_diskon') ? $tot['total_raw'] : $tot['total_sesudah_diskon'];

		$terms = [];
		$sum = 0;
		for ($i = 1; $i <= 3; $i++) {
			$nominal = (int) str_replace(['.', ',', ' '], '', (string) $this->input->post('term'.$i));
			if ($nominal < 0) {
				return ['success' => false, 'message' => 'Nominal Term'.$i.' tidak boleh negatif'];
			}
			$terms[$i] = $nominal;
			$sum += $nominal;
		}

		// VALIDASI: jumlah term = total admission pada basis pilihan
		if ($sum !== (int) $basis_total) {
			return ['success' => false,
				'message' => 'Jumlah Term 1-3 ('.number_format($sum, 0, ',', '.').') harus sama dengan total admission '.number_format($basis_total, 0, ',', '.').' (basis: '.str_replace('_', ' ', $basis).')'];
		}

		$this->db->trans_start();
		$this->db->query("delete from biaya_cicilan_admission where jenjang = '".$jenjang."' and tipe = '".$tipe."'");
		foreach ($terms as $term => $nominal) {
			$this->db->query("insert into biaya_cicilan_admission (jenjang, tipe, term, nominal, basis_diskon, updated_by, updated_at) values ('".$jenjang."', '".$tipe."', ".(int) $term.", ".(int) $nominal.", '".$basis."', '".$this->db->escape_str($this->aauth->get_user() ? $this->aauth->get_user()->email : '')."', now())");
		}
		$this->db->trans_complete();

		return ['success' => true, 'message' => 'Cicilan '.$jenjang.' ('.$tipe.') tersimpan'];
	}

	public function add_save()
	{
		if (!$this->is_allowed('biaya_cicilan_admission_add', false)) {
			echo json_encode(['success' => false, 'message' => cclang('sorry_you_do_not_have_permission_to_access')]);
			exit;
		}

		$jenjang = strtoupper($this->input->post('jenjang'));
		$tipe    = $this->input->post('tipe');

		if (!$jenjang || !in_array($tipe, ['internal', 'eksternal'], true)) {
			echo json_encode(['success' => false, 'message' => 'Jenjang & tipe wajib dipilih']);
			exit;
		}

		// cegah duplikat pair
		$exist = $this->db->query("select count(*) c from biaya_cicilan_admission where jenjang = '".$jenjang."' and tipe = '".$tipe."'")->row();
		if ($exist && (int) $exist->c > 0) {
			echo json_encode(['success' => false, 'message' => 'Cicilan '.$jenjang.' ('.$tipe.') sudah ada — gunakan Edit']);
			exit;
		}

		$res = $this->_save_pair($jenjang, $tipe);
		if ($res['success']) {
			$this->data['success'] = true;
			$this->data['message'] = $res['message'];
			$this->data['redirect'] = base_url('administrator/biaya_cicilan_admission');
		} else {
			$this->data['success'] = false;
			$this->data['message'] = $res['message'];
		}

		echo json_encode($this->data);
	}

	/** pair dikirim satu segment 'JENJANG_tipe' — routing admin punya bug
	*  utk 4 segment (routes.php:140 '$3/$3'), jangan kirim 2 argumen */
	private function _parse_pair($pair)
	{
		list($jenjang, $tipe) = array_pad(explode('_', $pair, 2), 2, null);
		return [strtoupper((string) $jenjang), (string) $tipe];
	}

	public function edit($pair)
	{
		$this->is_allowed('biaya_cicilan_admission_update');

		list($jenjang, $tipe) = $this->_parse_pair($pair);

		$this->data['jenjang'] = strtoupper($jenjang);
		$this->data['tipe'] = $tipe;
		$this->data['terms'] = $this->model_biaya_cicilan_admission->terms(strtoupper($jenjang), $tipe);
		$this->data['tot'] = $this->model_biaya_cicilan_admission->total_admission(strtoupper($jenjang), $tipe);

		$this->template->title('Biaya Cicilan Admission Update');
		$this->render('backend/standart/administrator/biaya_cicilan_admission/biaya_cicilan_admission_update', $this->data);
	}

	public function edit_save($pair)
	{
		if (!$this->is_allowed('biaya_cicilan_admission_update', false)) {
			echo json_encode(['success' => false, 'message' => cclang('sorry_you_do_not_have_permission_to_access')]);
			exit;
		}

		list($jenjang, $tipe) = $this->_parse_pair($pair);
		$res = $this->_save_pair(strtoupper($jenjang), $tipe);
		if ($res['success']) {
			$this->data['success'] = true;
			$this->data['message'] = $res['message'];
			$this->data['redirect'] = base_url('administrator/biaya_cicilan_admission');
		} else {
			$this->data['success'] = false;
			$this->data['message'] = $res['message'];
		}

		echo json_encode($this->data);
	}

	/** hapus satu pair jenjang+tipe */
	public function delete($pair)
	{
		$this->is_allowed('biaya_cicilan_admission_delete');

		list($jenjang, $tipe) = $this->_parse_pair($pair);
		$this->db->query("delete from biaya_cicilan_admission where jenjang = '".$this->db->escape_str(strtoupper($jenjang))."' and tipe = '".$this->db->escape_str($tipe)."'");

		set_message(cclang('has_been_deleted', 'biaya_cicilan_admission'), 'success');
		redirect_back();
	}

}

/* End of file Biaya_cicilan_admission.php */
/* Location: ./modules/biaya_cicilan_admission/controllers/backend/Biaya_cicilan_admission.php */
