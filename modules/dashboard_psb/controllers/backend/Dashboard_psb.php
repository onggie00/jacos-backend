<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Dashboard Controller
*| --------------------------------------------------------------------------
*| For see your board
*|
*/
class Dashboard_psb extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();
	}

	/**
	* Mapping value jenjang dashboard ke tabel/kolom aktual.
	* ppsbbft: pendaftar PPSBB France Track, duduk di siswa_ft dengan flag ppsbb = 1.
	* ft: exclude ppsbb = 1 supaya dashboard FT & PPSBB FT terpisah.
	*/
	private function jenjang_map($jenjang)
	{
		$j = ($jenjang == 'ppsbbft') ? 'ft' : $jenjang;
		$extra = "";
		if ($jenjang == 'ppsbbft') {
			$extra = " and s.ppsbb = 1";
		}
		else if ($jenjang == 'ft') {
			$extra = " and (s.ppsbb is null or s.ppsbb = 0)";
		}
		return array('j' => $j, 'extra' => $extra);
	}

	public function index()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}
		$data = [];
		$this->render('backend/standart/dashboard', $data);
	}

	public function grafik_sd()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/','refresh');
		}

		$data = [];
		$data['jenjang'] = "sd";
		$this->template->title('Grafik PSB SD');
		$this->render('backend/standart/administrator/grafik_psb', $data);
	}

	public function grafik_kb()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/','refresh');
		}

		$data = [];
		$data['jenjang'] = "kb";
		$this->template->title('Grafik PSB KB');
		$this->render('backend/standart/administrator/grafik_psb', $data);
	}

	public function grafik_tk()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/','refresh');
		}

		$data = [];
		$data['jenjang'] = "tk";
		$this->template->title('Grafik PSB TK');
		$this->render('backend/standart/administrator/grafik_psb', $data);
	}

	public function grafik_ft()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/','refresh');
		}

		$data = [];
		$data['jenjang'] = "ft";
		$this->template->title('Grafik PSB FRANCE TRACK');
		$this->render('backend/standart/administrator/grafik_psb', $data);
	}

	public function grafik_ppsbbft()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/','refresh');
		}

		$data = [];
		$data['jenjang'] = "ppsbbft";
		$this->template->title('Grafik PPSBB FRANCE TRACK');
		$this->render('backend/standart/administrator/grafik_psb', $data);
	}

	public function grafik_smp()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/','refresh');
		}

		$data = [];
		$data['jenjang'] = "smp";
		$this->template->title('Grafik PSB SMP');
		$this->render('backend/standart/administrator/grafik_psb', $data);
	}

	public function grafik_sma()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/','refresh');
		}

		$data = [];
		$data['jenjang'] = "sma";
		$this->template->title('Grafik PSB SMA');
		$this->render('backend/standart/administrator/grafik_psb', $data);
	}

	public function chart_psb(){
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$jenjang = strtolower((string) $this->input->post("jenjang"));
		$allowed_jenjang = array('sd', 'smp', 'sma', 'ft', 'ppsbbft', 'kb', 'tk');
		if (!in_array($jenjang, $allowed_jenjang, true)) {
			echo json_encode(array());
			return;
		}

		$m = $this->jenjang_map($jenjang);
		$j = $m['j'];
		$extra_where = $m['extra'];
		$tr_extra = ($jenjang == 'ft') ? " and tr.no_transaksi not like '%PPSBB%'" : "";

		$start_date = (string) $this->input->post("start_date");
		if (!empty($start_date) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date)) {
			echo json_encode(array());
			return;
		}
		$start_date = (empty($start_date)) ? date("Y-m-d", strtotime("-1 month"))." 00:00:00" : $start_date." 00:00:00";

		$end_date = (string) $this->input->post("end_date");
		if (!empty($end_date) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date)) {
			echo json_encode(array());
			return;
		}
		$end_date = (empty($end_date)) ? date("Y-m-d")." 23:59:59" : $end_date." 23:59:59";

		$table_name = "siswa_".$j;
		$table_status = "status_daftar_ulang_".$j;
		$kelas = "kelas_".$jenjang;
		$where = "";
		$where_sdh_bayar = "";
		$data = array();
		$data_tahun_ajaran = array();

		if (!empty($start_date) && !empty($end_date)) {
			//pakai filter start date dan end date
			if($where == ""){
				$where .= "where s.created_at >= '".$start_date."' and s.created_at <= '".$end_date."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where s.created_at >= '".$start_date."' and s.created_at <= '".$end_date."'";
			}
		}
		else if(!empty($start_date) && empty($end_date)){
			//pakai filter start date saja hingga tahun ini
			if($where == ""){
				$where .= "where s.created_at >= '".$start_date."' and s.created_at <= '".$end_date."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where s.created_at >= '".$start_date."' and s.created_at <= '".$end_date."'";
			}
		}
		else{
			//tanpa filter
			if($where == ""){
				$where .= "where s.created_at <= '".$end_date."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where s.created_at <= '".$end_date."'";
			}
		}
		if (strtotime($start_date) > strtotime($end_date)) {
			echo json_encode(array());
			return;
		}
		$where .= $extra_where;
		$where_sdh_bayar .= $extra_where;
		//opsi B (senada detail_table): match transaksi↔siswa via ekor id no_transaksi.
		//card DU pakai window tgl bayar (updated_at LDUI lunas)
		$tail = "cast(substring_index(tr.no_transaksi, '-', -1) as signed) = s.id_siswa_".strtolower($j);
		$where_dui_bayar   = "where exists (select 1 from transaksi tr where ".$tail." and tr.no_transaksi like '%LDUI-".strtoupper($jenjang)."%'".$tr_extra." and tr.status_transaksi = '1' and tr.is_show = '1' and tr.updated_at >= '".$start_date."' and tr.updated_at <= '".$end_date."')";
		//samakan filter dengan sisanya: exclude siswa tanpa tahun_ajaran/gelombang (mis. mutasi)
		$where_dui_bayar  .= " and s.tahun_ajaran is not null and s.gelombang is not null".$extra_where;
		//"Calon Siswa (Lolos)" dari status_lulus = 2 (Lulus), bukan keberadaan transaksi VA
		$get_data = $this->mymodel->withquery("select (select count(*) from ".$table_name." s ".$where." and s.tahun_ajaran is not null and s.gelombang is not null) as total_siswa, 
			(select count(*) from ".$table_name." s ".$where." and s.tahun_ajaran is not null and s.gelombang is not null and exists (select 1 from transaksi tr where ".$tail." and tr.no_transaksi like '%LI-".strtoupper($jenjang)."%' and tr.status_transaksi = '1' and tr.is_show = '1')) as total_siswa_daftar, 
			(select count(*) from ".$table_name." s ".$where." and s.tahun_ajaran is not null and s.gelombang is not null and s.status_lulus = '2') as total_siswa_daftar_ulang, 
			(select count(*) from ".$table_name." s ".$where_dui_bayar.") as total_sudah_daftar_ulang 
			from transaksi t group by total_siswa","result");
		if (!empty($get_data)) {
			foreach ($get_data as $key => $value) {
				$in_array = array(
					"keterangan" => "Total Pendaftar ".date("d/m/Y", strtotime($start_date))." - ".date("d/m/Y", strtotime($end_date)), //"Total Siswa Daftar", "Total Siswa Daftar Ulang",
					"total_siswa" => $value->total_siswa,
					"total_siswa_daftar" => $value->total_siswa_daftar,
					"total_siswa_daftar_ulang" => $value->total_siswa_daftar_ulang,
					"total_sudah_daftar_ulang" => $value->total_sudah_daftar_ulang,
				);
				array_push($data, $in_array);
			}
		}

		echo json_encode($data);
	}

	public function export_chart_psb(){
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$jenjang = strtolower((string) $this->input->get("jenjang"));
		$allowed_jenjang = array('sd', 'smp', 'sma', 'ft', 'ppsbbft', 'kb', 'tk');
		if (!in_array($jenjang, $allowed_jenjang, true)) {
			return;
		}

		$m = $this->jenjang_map($jenjang);
		$j = $m['j'];
		$extra_where = $m['extra'];
		$tr_extra = ($jenjang == 'ft') ? " and tr.no_transaksi not like '%PPSBB%'" : "";

		$start_date = (string) $this->input->get("start_date");
		if (!empty($start_date) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date)) {
			return;
		}
		$start_date = (empty($start_date)) ? date("Y-m-d", strtotime("-1 month"))." 00:00:00" : $start_date." 00:00:00";

		$end_date = (string) $this->input->get("end_date");
		if (!empty($end_date) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date)) {
			return;
		}
		$end_date = (empty($end_date)) ? date("Y-m-d")." 23:59:59" : $end_date." 23:59:59";

		$table_name = "siswa_".$j;
		$where = "";
		$where_sdh_bayar = "";
		if (!empty($start_date) && !empty($end_date)) {
			//pakai filter start date dan end date
			if($where == ""){
				$where .= "where tr.created_at >= '".$start_date."' and tr.created_at <= '".$end_date."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where tr.updated_at >= '".$start_date."' and tr.updated_at <= '".$end_date."'";
			}
		}
		else if(!empty($start_date) && empty($end_date)){
			//pakai filter start date saja hingga tahun ini
			if($where == ""){
				$where .= "where tr.created_at >= '".$start_date."' and tr.created_at <= '".$end_date."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where tr.updated_at >= '".$start_date."' and tr.updated_at <= '".$end_date."'";
			}
		}
		else{
			//tanpa filter
			if($where == ""){
				$where .= "where tr.created_at <= '".$end_date."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where tr.updated_at <= '".$end_date."'";
			}
		}
		$where .= $tr_extra;
		$where_sdh_bayar .= $tr_extra;

		if (strtotime($start_date) > strtotime($end_date)) {
			return;
		}

		$field_search   = ['no_transaksi', 'nama_bank', 'va_number', 'user_email', 'user_name', 'nisn', 'description', 'total_biaya', 'status_transaksi', 'no_peserta', 'tgl_lahir', 'tempat_lahir', 'jenis_kelamin', 'agama', 'nama_ayah', 'notelp_ayah', 'nama_ibu' , 'notelp_ibu', 'alamat', 'sekolah_asal', 'sumber_informasi', 'alasan_tertarik', 'expired_datetime', 'created_at', 'updated_at'];
		
		//export all data based on input where all field
			$iterasi = 1;
	        $get_data = $this->mymodel->withquery("select tr.*, s.no_peserta, s.tgl_lahir, s.tempat_lahir, s.jenis_kelamin, s.agama, s.nama_ayah, s.notelp_ayah, s.nama_ibu, s.notelp_ibu, s.alamat, s.sekolah_asal, s.sumber_informasi, s.alasan_tertarik, s.nisn from transaksi tr left join ".$table_name." s on cast(substring_index(tr.no_transaksi,'-',-1) as signed) = s.id_siswa_".strtolower($j)." ".$where." and (tr.no_transaksi like '%LI-".strtoupper($jenjang)."%' or tr.no_transaksi like '%LDUI-".strtoupper($jenjang)."%') and tr.is_show = '1'  order by created_at ASC","result");
	        $get_data2 = $this->mymodel->withquery("select tr.*, s.no_peserta, s.tgl_lahir, s.tempat_lahir, s.jenis_kelamin, s.agama, s.nama_ayah, s.notelp_ayah, s.nama_ibu, s.notelp_ibu, s.alamat, s.sekolah_asal, s.sumber_informasi, s.alasan_tertarik, s.nisn from transaksi tr left join ".$table_name." s on cast(substring_index(tr.no_transaksi,'-',-1) as signed) = s.id_siswa_".strtolower($j)." ".$where_sdh_bayar." and ((tr.no_transaksi like '%LI-".strtoupper($jenjang)."%' and tr.status_transaksi = '1') or tr.no_transaksi like '%LDUI-".strtoupper($jenjang)."%') and tr.is_show = '1' order by created_at ASC","result");
	        $get_data3 = $this->mymodel->withquery("select tr.*, s.no_peserta, s.tgl_lahir, s.tempat_lahir, s.jenis_kelamin, s.agama, s.nama_ayah, s.notelp_ayah, s.nama_ibu, s.notelp_ibu, s.alamat, s.sekolah_asal, s.sumber_informasi, s.alasan_tertarik, s.nisn from transaksi tr left join ".$table_name." s on cast(substring_index(tr.no_transaksi,'-',-1) as signed) = s.id_siswa_".strtolower($j)." ".$where_sdh_bayar." and tr.no_transaksi like '%LDUI-".strtoupper($jenjang)."%' and tr.status_transaksi = '1' and tr.is_show = '1' order by created_at ASC","result");

		//opsi dedupe sheet "Total Siswa Daftar": satu baris per siswa (ekor id no_transaksi)
		//— group by SQL dihapus (only_full_group_by); pool query-nya sama, unik di sini
		$data2_uniq = array();
		if (!empty($get_data2)) {
			foreach ($get_data2 as $value_i) {
				$idx2 = (int) substr($value_i->no_transaksi, strrpos($value_i->no_transaksi, "-") + 1);
				if (!isset($data2_uniq[$idx2])) { $data2_uniq[$idx2] = $value_i; }
			}
			$get_data2 = array_values($data2_uniq);
		}

		$extra_headers = array();
		$extra_map_siswa = array();
		$extra_map_kuesioner = array();
		$extra_map_raport = array();
		$extra_pertanyaan = array();
		if ($jenjang == 'ppsbbft') {
			$extra_headers = $this->ppsbbft_extra_headers();
			$extra_pertanyaan = $this->ppsbbft_pertanyaan();
			$extra_map_siswa = $this->ppsbbft_siswa_map();
			$extra_map_kuesioner = $this->ppsbbft_kuesioner_map();
			$extra_map_raport = $this->ppsbbft_raport_map();
		}
		//export excel
		$this->load->library('Excel/PHPExcel');
		// Instantiate a new PHPExcel object 
		$objPHPExcel = new PHPExcel();  
		// Set the active Excel worksheet to sheet 0 
		$objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->getActiveSheet()->setTitle("Total Siswa");
		// Initialise the Excel row number 
		$rowCount = 1;

		//start of printing column names as names of MySQL fields  
		$column = 'A';
		for ($i = 0; $i < count($field_search); $i++)  
		{
			if (strpos($field_search[$i], "created_at") !== false) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBUAT'));
			}
			else if(strpos($field_search[$i], "updated_at") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBAYAR'));
			}
			else if(strpos($field_search[$i], "expired_datetime") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TRANSAKSI KADALUARSA'));
			}
			else{
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper(str_replace("_", " ", $field_search[$i])));
			}
		    
		    $column++;
		}
		//end of adding column names  
		if ($jenjang == 'ppsbbft') {
			foreach ($extra_headers as $h) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $h);
				$column++;
			}
		}

		//start while loop to get data  
		$rowCount = 2;
		foreach ($get_data as $key => $value) {
			$column = 'A';
			for ($j=0; $j < count($field_search); $j++) {
				$kolom = $field_search[$j];
				if(!isset($value->$kolom)) { 
		            $value_data = NULL;  
		        }
		        elseif ($value->$kolom != "")  {
		            $value_data = strip_tags($value->$kolom);  
		        }
		        else  {
		            $value_data = "";  
		        }
		        if (strpos($kolom, "status_transaksi") !== false && !empty($value_data)) {
		        	$value_data = "Lunas";
		        }
		        else if(strpos($kolom, "status_transaksi") !== false && empty($value_data)){
		        	$value_data = "Belum Dibayar";
		        }
		        else if(strpos($kolom, "created_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "updated_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false && $value_data > 0){
		        	$value_data = $this->mymodel->getbywhere("list_sekolah_".strtolower($j), "id_list_sekolah_".strtolower($j), $value_data ,"row")->nama_sekolah;
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false){
		        	$value_data = $value_data;
		        }
		        $objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $value_data);
		        //echo "(".$column.$rowCount." - ".$field_search[$j].":".$value_data.") _ ";
				$column++;
			}
			if ($jenjang == 'ppsbbft') {
				$extra = $this->ppsbbft_extra_row_values($value, $extra_map_siswa, $extra_map_kuesioner, $extra_map_raport);
				foreach ($extra as $v) {
					$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $v);
					$column++;
				}
			}
			$rowCount++;
		}

		$objPHPExcel->createSheet();
		// Set the active Excel worksheet to sheet 1
		$objPHPExcel->setActiveSheetIndex(1);
		$objPHPExcel->getActiveSheet()->setTitle("Total Siswa Daftar");
		// Initialise the Excel row number 
		$rowCount = 1;

		//start of printing column names as names of MySQL fields  
		$column = 'A';
		for ($i = 0; $i < count($field_search); $i++)  
		{
			if (strpos($field_search[$i], "created_at") !== false) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBUAT'));
			}
			else if(strpos($field_search[$i], "updated_at") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBAYAR'));
			}
			else if(strpos($field_search[$i], "expired_datetime") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TRANSAKSI KADALUARSA'));
			}
			else{
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper(str_replace("_", " ", $field_search[$i])));
			}
		    
		    $column++;
		}
		//end of adding column names  
		if ($jenjang == 'ppsbbft') {
			foreach ($extra_headers as $h) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $h);
				$column++;
			}
		}

		//start while loop to get data  
		$rowCount = 2;
		foreach ($get_data2 as $key => $value) {
			$column = 'A';
			for ($j=0; $j < count($field_search); $j++) {
				$kolom = $field_search[$j];
				if(!isset($value->$kolom)) { 
		            $value_data = NULL;  
		        }
		        elseif ($value->$kolom != "")  {
		            $value_data = strip_tags($value->$kolom);  
		        }
		        else  {
		            $value_data = "";  
		        }
		        if (strpos($kolom, "status_transaksi") !== false && !empty($value_data)) {
		        	$value_data = "Lunas";
		        }
		        else if(strpos($kolom, "status_transaksi") !== false && empty($value_data)){
		        	$value_data = "Belum Dibayar";
		        }
		        else if(strpos($kolom, "created_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "updated_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false && $value_data > 0){
		        	$value_data = $this->mymodel->getbywhere("list_sekolah_".strtolower($j), "id_list_sekolah_".strtolower($j), $value_data ,"row")->nama_sekolah;
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false){
		        	$value_data = $value_data;
		        }
		        $objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $value_data);
		        //echo "(".$column.$rowCount." - ".$field_search[$j].":".$value_data.") _ ";
				$column++;
			}
			if ($jenjang == 'ppsbbft') {
				$extra = $this->ppsbbft_extra_row_values($value, $extra_map_siswa, $extra_map_kuesioner, $extra_map_raport);
				foreach ($extra as $v) {
					$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $v);
					$column++;
				}
			}
			$rowCount++;
		}

		$objPHPExcel->createSheet();
		// Set the active Excel worksheet to sheet 0 
		$objPHPExcel->setActiveSheetIndex(2);  
		$objPHPExcel->getActiveSheet()->setTitle("Total Siswa Daftar Ulang");
		// Initialise the Excel row number 
		$rowCount = 1;

		//start of printing column names as names of MySQL fields  
		$column = 'A';
		for ($i = 0; $i < count($field_search); $i++)  
		{
			if (strpos($field_search[$i], "created_at") !== false) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBUAT'));
			}
			else if(strpos($field_search[$i], "updated_at") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBAYAR'));
			}
			else if(strpos($field_search[$i], "expired_datetime") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TRANSAKSI KADALUARSA'));
			}
			else{
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper(str_replace("_", " ", $field_search[$i])));
			}
		    
		    $column++;
		}
		//end of adding column names  
		if ($jenjang == 'ppsbbft') {
			foreach ($extra_headers as $h) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $h);
				$column++;
			}
		}

		//start while loop to get data  
		$rowCount = 2;
		foreach ($get_data3 as $key => $value) {
			$column = 'A';
			for ($j=0; $j < count($field_search); $j++) {
				$kolom = $field_search[$j];
				if(!isset($value->$kolom)) { 
		            $value_data = NULL;  
		        }
		        elseif ($value->$kolom != "")  {
		            $value_data = strip_tags($value->$kolom);  
		        }
		        else  {
		            $value_data = "";  
		        }
		        if (strpos($kolom, "status_transaksi") !== false && !empty($value_data)) {
		        	$value_data = "Lunas";
		        }
		        else if(strpos($kolom, "status_transaksi") !== false && empty($value_data)){
		        	$value_data = "Belum Dibayar";
		        }
		        else if(strpos($kolom, "created_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "updated_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false && $value_data > 0){
		        	$value_data = $this->mymodel->getbywhere("list_sekolah_".strtolower($j), "id_list_sekolah_".strtolower($j), $value_data ,"row")->nama_sekolah;
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false){
		        	$value_data = $value_data;
		        }
		        $objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $value_data);
		        //echo "(".$column.$rowCount." - ".$field_search[$j].":".$value_data.") _ ";
				$column++;
			}
			if ($jenjang == 'ppsbbft') {
				$extra = $this->ppsbbft_extra_row_values($value, $extra_map_siswa, $extra_map_kuesioner, $extra_map_raport);
				foreach ($extra as $v) {
					$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $v);
					$column++;
				}
			}
			$rowCount++;
		}

		if ($jenjang == 'ppsbbft') {
			$objPHPExcel->createSheet();
			$objPHPExcel->setActiveSheetIndex(3);
			$objPHPExcel->getActiveSheet()->setTitle("Pertanyaan Kuesioner");
			$objPHPExcel->getActiveSheet()->setCellValue('A1', 'KODE');
			$objPHPExcel->getActiveSheet()->setCellValue('B1', 'PERTANYAAN');
			$rowCount = 2;
			foreach ($extra_pertanyaan as $p) {
				$objPHPExcel->getActiveSheet()->setCellValue('A'.$rowCount, 'KUESIONER '.$p->no_urut);
				$objPHPExcel->getActiveSheet()->setCellValue('B'.$rowCount, $p->pertanyaan);
				$rowCount++;
			}
		}

		// Redirect output to a client’s web browser (Excel5) 
		header('Content-Type: application/vnd.ms-excel'); 
		header('Content-Disposition: attachment;filename="Grafik PSB_'.$jenjang.'_'.date("Y-m-d Hi").'.xls"'); 
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5'); 
		$objWriter->save('php://output');
		//echo json_encode("success");
	}

	public function chart_psb_gelombang(){
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$jenjang = strtolower((string) $this->input->post("jenjang"));
		$allowed_jenjang = array('sd', 'smp', 'sma', 'ft', 'ppsbbft', 'kb', 'tk');
		if (!in_array($jenjang, $allowed_jenjang, true)) {
			echo json_encode(array());
			return;
		}

		$m = $this->jenjang_map($jenjang);
		$j = $m['j'];
		$extra_where = $m['extra'];
		$tr_extra = ($jenjang == 'ft') ? " and tr.no_transaksi not like '%PPSBB%'" : "";

		$gelombang = (string) $this->input->post("gelombang");
		if (!in_array($gelombang, array('', '1', '2', '3'), true)) {
			echo json_encode(array());
			return;
		}
		$gelombang = (empty($gelombang)) ? null : $gelombang;

		$tahun_ajaran_raw = (string) $this->input->post("tahun_ajaran");
		$tahun_ajaran = str_replace("_", "/", $tahun_ajaran_raw);
		if (!empty($tahun_ajaran) && !preg_match('/^\d{4}\/\d{4}$/', $tahun_ajaran)) {
			echo json_encode(array());
			return;
		}
		$tahun_ajaran = (empty($tahun_ajaran)) ? null : $tahun_ajaran;

		$table_name = "siswa_".$j;
		$table_status = "status_daftar_ulang_".$j;
		$kelas = "kelas_".$jenjang;
		$where = "";
		$where_sdh_bayar = "";
		$data = array();
		$data_tahun_ajaran = array();

		if (!empty($gelombang) && !empty($tahun_ajaran)) {
			if($where == ""){
				$where .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
			}
		}
		else if(!empty($gelombang) && empty($tahun_ajaran)){
			if($where == ""){
				$where .= "where s.gelombang = '".$gelombang."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where s.gelombang = '".$gelombang."'";
			}
		}
		else{
			//tanpa filter
			if($where == ""){
				$where .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
			}
		}
		$where .= $extra_where;
		$where_sdh_bayar .= $extra_where;
		//match transaksi <-> siswa via ekor id siswa pada no_transaksi (nama+email unreliable utk keluarga dgn email sama)
		$tail = "cast(substring_index(tr.no_transaksi, '-', -1) as signed) = s.id_siswa_".strtolower($j);
		//"Calon Siswa (Lolos)" dari status_lulus = 2 (Lulus), bukan keberadaan transaksi VA
		$get_data = $this->mymodel->withquery("select (select count(*) from ".$table_name." s ".$where." and s.tahun_ajaran is not null and s.gelombang is not null) as total_siswa, 
		(select count(*) from ".$table_name." s ".$where_sdh_bayar." and s.tahun_ajaran is not null and s.gelombang is not null and exists (select 1 from transaksi tr where ".$tail." and tr.no_transaksi like '%LI-".strtoupper($jenjang)."%' and tr.status_transaksi = '1' and tr.is_show = '1')) as total_siswa_daftar, 
		(select count(*) from ".$table_name." s ".$where." and s.tahun_ajaran is not null and s.gelombang is not null and s.status_lulus = '2') as total_siswa_daftar_ulang, 
		(select count(*) from ".$table_name." s ".$where_sdh_bayar." and s.tahun_ajaran is not null and s.gelombang is not null and exists (select 1 from transaksi tr where ".$tail." and tr.no_transaksi like '%LDUI-".strtoupper($jenjang)."%' and tr.status_transaksi = '1' and tr.is_show = '1')) as total_sudah_daftar_ulang 
		from transaksi t group by total_siswa","result");
		//echo $this->db->last_query();
		if (!empty($get_data)) {
			foreach ($get_data as $key => $value) {
				$in_array = array(
					"keterangan" => "Total Pendaftar ".strtoupper($jenjang)." Gelombang ".$gelombang." Tahun Ajaran ".$tahun_ajaran, //"Total Siswa Daftar", "Total Siswa Daftar Ulang",
					"total_siswa" => $value->total_siswa,
					"total_siswa_daftar" => $value->total_siswa_daftar,
					"total_siswa_daftar_ulang" => $value->total_siswa_daftar_ulang,
					"total_sudah_daftar_ulang" => $value->total_sudah_daftar_ulang,
				);
				array_push($data, $in_array);
			}
		}

		echo json_encode($data);
	}

	public function export_chart_psb_gelombang(){
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$jenjang = strtolower((string) $this->input->get("jenjang"));
		$allowed_jenjang = array('sd', 'smp', 'sma', 'ft', 'ppsbbft', 'kb', 'tk');
		if (!in_array($jenjang, $allowed_jenjang, true)) {
			return;
		}

		$m = $this->jenjang_map($jenjang);
		$j = $m['j'];
		$extra_where = $m['extra'];
		$tr_extra = ($jenjang == 'ft') ? " and tr.no_transaksi not like '%PPSBB%'" : "";

		$gelombang = (string) $this->input->get("gelombang");
		if (!in_array($gelombang, array('', '1', '2', '3'), true)) {
			return;
		}
		$gelombang = (empty($gelombang)) ? null : $gelombang;

		$tahun_ajaran_raw = (string) $this->input->get("tahun_ajaran");
		$tahun_ajaran = str_replace("_", "/", $tahun_ajaran_raw);
		if (!empty($tahun_ajaran) && !preg_match('/^\d{4}\/\d{4}$/', $tahun_ajaran)) {
			return;
		}
		$tahun_ajaran = (empty($tahun_ajaran)) ? null : $tahun_ajaran;

		$table_name = "siswa_".$j;
		$where = "";
		$where_sdh_bayar = "";
		if (!empty($gelombang) && !empty($tahun_ajaran)) {
			if($where == ""){
				$where .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
			}
		}
		else if(!empty($gelombang) && empty($tahun_ajaran)){
			if($where == ""){
				$where .= "where s.gelombang = '".$gelombang."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where s.gelombang = '".$gelombang."'";
			}
		}
		else{
			//tanpa filter
			if($where == ""){
				$where .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
			}
			if($where_sdh_bayar == ""){
				$where_sdh_bayar .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
			}
		}
		$where .= $tr_extra;
		$where_sdh_bayar .= $tr_extra;

		$field_search   = ['no_transaksi', 'nama_bank', 'va_number', 'user_email', 'user_name', 'nisn', 'description', 'total_biaya', 'status_transaksi', 'no_peserta', 'tgl_lahir', 'tempat_lahir', 'jenis_kelamin', 'agama', 'nama_ayah', 'notelp_ayah', 'nama_ibu', 'notelp_ibu', 'alamat', 'sekolah_asal', 'sumber_informasi', 'alasan_tertarik', 'expired_datetime', 'created_at', 'updated_at'];
		
		//export all data based on input where all field
			$iterasi = 1;
	        $get_data = $this->mymodel->withquery("select tr.*, s.no_peserta, s.tgl_lahir, s.tempat_lahir, s.jenis_kelamin, s.agama, s.nama_ayah, s.notelp_ayah, s.nama_ibu, s.notelp_ibu, s.alamat, s.sekolah_asal, s.sumber_informasi, s.alasan_tertarik, s.nisn from transaksi tr left join ".$table_name." s on cast(substring_index(tr.no_transaksi,'-',-1) as signed) = s.id_siswa_".strtolower($j)." ".$where." and (tr.no_transaksi like '%LI-".strtoupper($jenjang)."%' or tr.no_transaksi like '%LDUI-".strtoupper($jenjang)."%') and tr.is_show = '1'  order by created_at ASC","result");
	        $get_data2 = $this->mymodel->withquery("select tr.*, s.no_peserta, s.tgl_lahir, s.tempat_lahir, s.jenis_kelamin, s.agama, s.nama_ayah, s.notelp_ayah, s.nama_ibu, s.notelp_ibu, s.alamat, s.sekolah_asal, s.sumber_informasi, s.alasan_tertarik, s.nisn from transaksi tr left join ".$table_name." s on cast(substring_index(tr.no_transaksi,'-',-1) as signed) = s.id_siswa_".strtolower($j)." ".$where_sdh_bayar." and ((tr.no_transaksi like '%LI-".strtoupper($jenjang)."%' and tr.status_transaksi = '1') or tr.no_transaksi like '%LDUI-".strtoupper($jenjang)."%') and tr.is_show = '1' order by created_at ASC","result");
	        $get_data3 = $this->mymodel->withquery("select tr.*, s.no_peserta, s.tgl_lahir, s.tempat_lahir, s.jenis_kelamin, s.agama, s.nama_ayah, s.notelp_ayah, s.nama_ibu, s.notelp_ibu, s.alamat, s.sekolah_asal, s.sumber_informasi, s.alasan_tertarik, s.nisn from transaksi tr left join ".$table_name." s on cast(substring_index(tr.no_transaksi,'-',-1) as signed) = s.id_siswa_".strtolower($j)." ".$where_sdh_bayar." and tr.no_transaksi like '%LDUI-".strtoupper($jenjang)."%' and tr.status_transaksi = '1' and tr.is_show = '1' order by created_at ASC","result");

		//opsi dedupe sheet "Total Siswa Daftar": satu baris per siswa (ekor id no_transaksi)
		//— group by SQL dihapus (only_full_group_by); pool query-nya sama, unik di sini
		$data2_uniq = array();
		if (!empty($get_data2)) {
			foreach ($get_data2 as $value_i) {
				$idx2 = (int) substr($value_i->no_transaksi, strrpos($value_i->no_transaksi, "-") + 1);
				if (!isset($data2_uniq[$idx2])) { $data2_uniq[$idx2] = $value_i; }
			}
			$get_data2 = array_values($data2_uniq);
		}

		$extra_headers = array();
		$extra_map_siswa = array();
		$extra_map_kuesioner = array();
		$extra_map_raport = array();
		$extra_pertanyaan = array();
		if ($jenjang == 'ppsbbft') {
			$extra_headers = $this->ppsbbft_extra_headers();
			$extra_pertanyaan = $this->ppsbbft_pertanyaan();
			$extra_map_siswa = $this->ppsbbft_siswa_map();
			$extra_map_kuesioner = $this->ppsbbft_kuesioner_map();
			$extra_map_raport = $this->ppsbbft_raport_map();
		}
		//export excel
		$this->load->library('Excel/PHPExcel');
		// Instantiate a new PHPExcel object 
		$objPHPExcel = new PHPExcel();  
		// Set the active Excel worksheet to sheet 0 
		$objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->getActiveSheet()->setTitle("Total Siswa");
		// Initialise the Excel row number 
		$rowCount = 1;

		//start of printing column names as names of MySQL fields  
		$column = 'A';
		for ($i = 0; $i < count($field_search); $i++)  
		{
			if (strpos($field_search[$i], "created_at") !== false) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBUAT'));
			}
			else if(strpos($field_search[$i], "updated_at") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBAYAR'));
			}
			else if(strpos($field_search[$i], "expired_datetime") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TRANSAKSI KADALUARSA'));
			}
			else{
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper(str_replace("_", " ", $field_search[$i])));
			}
		    
		    $column++;
		}
		//end of adding column names  
		if ($jenjang == 'ppsbbft') {
			foreach ($extra_headers as $h) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $h);
				$column++;
			}
		}

		//start while loop to get data  
		$rowCount = 2;
		foreach ($get_data as $key => $value) {
			$column = 'A';
			for ($j=0; $j < count($field_search); $j++) {
				$kolom = $field_search[$j];
				if(!isset($value->$kolom)) { 
		            $value_data = NULL;  
		        }
		        elseif ($value->$kolom != "")  {
		            $value_data = strip_tags($value->$kolom);  
		        }
		        else  {
		            $value_data = "";  
		        }
		        if (strpos($kolom, "status_transaksi") !== false && !empty($value_data)) {
		        	$value_data = "Lunas";
		        }
		        else if(strpos($kolom, "status_transaksi") !== false && empty($value_data)){
		        	$value_data = "Belum Dibayar";
		        }
		        else if(strpos($kolom, "created_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "updated_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false && $value_data > 0){
		        	$value_data = $this->mymodel->getbywhere("list_sekolah_".strtolower($j), "id_list_sekolah_".strtolower($j), $value_data ,"row")->nama_sekolah;
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false){
		        	$value_data = $value_data;
		        }
		        $objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $value_data);
		        //echo "(".$column.$rowCount." - ".$field_search[$j].":".$value_data.") _ ";
				$column++;
			}
			if ($jenjang == 'ppsbbft') {
				$extra = $this->ppsbbft_extra_row_values($value, $extra_map_siswa, $extra_map_kuesioner, $extra_map_raport);
				foreach ($extra as $v) {
					$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $v);
					$column++;
				}
			}
			$rowCount++;
		}

		$objPHPExcel->createSheet();
		// Set the active Excel worksheet to sheet 1
		$objPHPExcel->setActiveSheetIndex(1);
		$objPHPExcel->getActiveSheet()->setTitle("Total Siswa Daftar");
		// Initialise the Excel row number 
		$rowCount = 1;

		//start of printing column names as names of MySQL fields  
		$column = 'A';
		for ($i = 0; $i < count($field_search); $i++)  
		{
			if (strpos($field_search[$i], "created_at") !== false) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBUAT'));
			}
			else if(strpos($field_search[$i], "updated_at") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBAYAR'));
			}
			else if(strpos($field_search[$i], "expired_datetime") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TRANSAKSI KADALUARSA'));
			}
			else{
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper(str_replace("_", " ", $field_search[$i])));
			}
		    
		    $column++;
		}
		//end of adding column names  
		if ($jenjang == 'ppsbbft') {
			foreach ($extra_headers as $h) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $h);
				$column++;
			}
		}

		//start while loop to get data  
		$rowCount = 2;
		foreach ($get_data2 as $key => $value) {
			$column = 'A';
			for ($j=0; $j < count($field_search); $j++) {
				$kolom = $field_search[$j];
				if(!isset($value->$kolom)) { 
		            $value_data = NULL;  
		        }
		        elseif ($value->$kolom != "")  {
		            $value_data = strip_tags($value->$kolom);  
		        }
		        else  {
		            $value_data = "";  
		        }
		        if (strpos($kolom, "status_transaksi") !== false && !empty($value_data)) {
		        	$value_data = "Lunas";
		        }
		        else if(strpos($kolom, "status_transaksi") !== false && empty($value_data)){
		        	$value_data = "Belum Dibayar";
		        }
		        else if(strpos($kolom, "created_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "updated_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false && $value_data > 0){
		        	$value_data = $this->mymodel->getbywhere("list_sekolah_".strtolower($j), "id_list_sekolah_".strtolower($j), $value_data ,"row")->nama_sekolah;
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false){
		        	$value_data = $value_data;
		        }
		        $objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $value_data);
		        //echo "(".$column.$rowCount." - ".$field_search[$j].":".$value_data.") _ ";
				$column++;
			}
			if ($jenjang == 'ppsbbft') {
				$extra = $this->ppsbbft_extra_row_values($value, $extra_map_siswa, $extra_map_kuesioner, $extra_map_raport);
				foreach ($extra as $v) {
					$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $v);
					$column++;
				}
			}
			$rowCount++;
		}

		$objPHPExcel->createSheet();
		// Set the active Excel worksheet to sheet 0 
		$objPHPExcel->setActiveSheetIndex(2);  
		$objPHPExcel->getActiveSheet()->setTitle("Total Siswa Daftar Ulang");
		// Initialise the Excel row number 
		$rowCount = 1;

		//start of printing column names as names of MySQL fields  
		$column = 'A';
		for ($i = 0; $i < count($field_search); $i++)  
		{
			if (strpos($field_search[$i], "created_at") !== false) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBUAT'));
			}
			else if(strpos($field_search[$i], "updated_at") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TANGGAL TRANSAKSI DIBAYAR'));
			}
			else if(strpos($field_search[$i], "expired_datetime") !== false){
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper('TRANSAKSI KADALUARSA'));
			}
			else{
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, strtoupper(str_replace("_", " ", $field_search[$i])));
			}
		    
		    $column++;
		}
		//end of adding column names  
		if ($jenjang == 'ppsbbft') {
			foreach ($extra_headers as $h) {
				$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $h);
				$column++;
			}
		}

		//start while loop to get data  
		$rowCount = 2;
		foreach ($get_data3 as $key => $value) {
			$column = 'A';
			for ($j=0; $j < count($field_search); $j++) {
				$kolom = $field_search[$j];
				if(!isset($value->$kolom)) { 
		            $value_data = NULL;  
		        }
		        elseif ($value->$kolom != "")  {
		            $value_data = strip_tags($value->$kolom);  
		        }
		        else  {
		            $value_data = "";  
		        }
		        if (strpos($kolom, "status_transaksi") !== false && !empty($value_data)) {
		        	$value_data = "Lunas";
		        }
		        else if(strpos($kolom, "status_transaksi") !== false && empty($value_data)){
		        	$value_data = "Belum Dibayar";
		        }
		        else if(strpos($kolom, "created_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "updated_at") !== false ){
		        	$value_data = date("d-m-Y H:i:s", strtotime($value_data));
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false && $value_data > 0){
		        	$value_data = $this->mymodel->getbywhere("list_sekolah_".strtolower($j), "id_list_sekolah_".strtolower($j), $value_data ,"row")->nama_sekolah;
		        }
		        else if(strpos($kolom, "sekolah_asal") !== false){
		        	$value_data = $value_data;
		        }
		        $objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $value_data);
		        //echo "(".$column.$rowCount." - ".$field_search[$j].":".$value_data.") _ ";
				$column++;
			}
			if ($jenjang == 'ppsbbft') {
				$extra = $this->ppsbbft_extra_row_values($value, $extra_map_siswa, $extra_map_kuesioner, $extra_map_raport);
				foreach ($extra as $v) {
					$objPHPExcel->getActiveSheet()->setCellValue($column.$rowCount, $v);
					$column++;
				}
			}
			$rowCount++;
		}

		if ($jenjang == 'ppsbbft') {
			$objPHPExcel->createSheet();
			$objPHPExcel->setActiveSheetIndex(3);
			$objPHPExcel->getActiveSheet()->setTitle("Pertanyaan Kuesioner");
			$objPHPExcel->getActiveSheet()->setCellValue('A1', 'KODE');
			$objPHPExcel->getActiveSheet()->setCellValue('B1', 'PERTANYAAN');
			$rowCount = 2;
			foreach ($extra_pertanyaan as $p) {
				$objPHPExcel->getActiveSheet()->setCellValue('A'.$rowCount, 'KUESIONER '.$p->no_urut);
				$objPHPExcel->getActiveSheet()->setCellValue('B'.$rowCount, $p->pertanyaan);
				$rowCount++;
			}
		}

		// Redirect output to a client’s web browser (Excel5) 
		header('Content-Type: application/vnd.ms-excel'); 
		header('Content-Disposition: attachment;filename="Grafik PSB_'.$jenjang.' '.$tahun_ajaran.' Gelombang '.$gelombang.'.xls"'); 
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5'); 
		$objWriter->save('php://output');
		//echo json_encode("success");
	}

	public function detail_table(){
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$post = $this->input->post();
		$jenjang = strtolower((string) $post['jenjang']);
		$allowed_jenjang = array('sd', 'smp', 'sma', 'ft', 'ppsbbft', 'kb', 'tk');
		if (!in_array($jenjang, $allowed_jenjang, true)) {
			echo json_encode(array("status" => false, "message" => "Jenjang tidak valid"));
			return;
		}
		$m = $this->jenjang_map($jenjang);
		$j = $m['j'];
		$extra_where = $m['extra'];
		$tr_extra = ($jenjang == 'ft') ? " and tr.no_transaksi not like '%PPSBB%'" : "";

		$tipe_grafik = (string) $post['tipe'];
		if (!in_array($tipe_grafik, array('tanggal', 'gelombang'), true)) {
			echo json_encode(array("status" => false, "message" => "Tipe grafik tidak valid"));
			return;
		}

		if($tipe_grafik == "tanggal"){
			$start_date = (string) $this->input->post("start_date");
			if (!empty($start_date) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date)) {
				echo json_encode(array("status" => false, "message" => "Start date tidak valid"));
				return;
			}
			$start_date = (empty($start_date)) ? date("Y-m-d", strtotime("-1 month"))." 00:00:00" : $start_date." 00:00:00";

			$end_date = (string) $this->input->post("end_date");
			if (!empty($end_date) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date)) {
				echo json_encode(array("status" => false, "message" => "End date tidak valid"));
				return;
			}
			$end_date = (empty($end_date)) ? date("Y-m-d")." 23:59:59" : $end_date." 23:59:59";

			if (strtotime($start_date) > strtotime($end_date)) {
				echo json_encode(array("status" => false, "message" => "Start date tidak boleh melebihi end date"));
				return;
			}

			//Opsi B: filter tanggal = TANGGAL BAYAR DAFTAR ULANG (LDUI terbayar),
			//bukan tanggal pendaftaran — tabel khusus menampilkan yang MBAYAR DU di rentang itu.
			//plain: transaksi pool (dibawah) tetap tanpa window untuk hitung semua status.
			$tr2_extra = ($jenjang == 'ft') ? " and tr2.no_transaksi not like '%PPSBB%'" : "";
			$where = "where exists (select 1 from transaksi tr2 where tr2.no_transaksi like '%LDUI-".strtoupper($j)."%'".$tr2_extra." and tr2.status_transaksi = 1 and tr2.is_show = '1' and tr2.updated_at >= '".$start_date."' and tr2.updated_at <= '".$end_date."' and cast(substring_index(tr2.no_transaksi,'-',-1) as signed) = s.id_siswa_".strtolower($j).")";
			//samakan filter dengan chart_psb: exclude siswa tanpa tahun_ajaran/gelombang (mis. mutasi)
			$where .= " and s.tahun_ajaran is not null and s.gelombang is not null";
			$where .= $extra_where;
		}
		else if($tipe_grafik == "gelombang"){
			$tahun_ajaran = (string) (isset($post['tahun_ajaran']) ? $post['tahun_ajaran'] : '');
			$tahun_ajaran = str_replace("_", "/", $tahun_ajaran);
			if (!empty($tahun_ajaran) && !preg_match('/^\d{4}\/\d{4}$/', $tahun_ajaran)) {
				echo json_encode(array("status" => false, "message" => "Tahun ajaran tidak valid"));
				return;
			}

			$gelombang = (string) $post['gelombang'];
			if (!in_array($gelombang, array('', '1', '2', '3'), true)) {
				echo json_encode(array("status" => false, "message" => "Gelombang tidak valid"));
				return;
			}
			$where = "";
			$where_sdh_bayar = "";
			if (!empty($gelombang) && !empty($tahun_ajaran)) {
				if($where == ""){
					$where .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
				}
				if($where_sdh_bayar == ""){
					$where_sdh_bayar .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
				}
			}
			else if(!empty($gelombang) && empty($tahun_ajaran)){
				if($where == ""){
					$where .= "where s.gelombang = '".$gelombang."'";
				}
				if($where_sdh_bayar == ""){
					$where_sdh_bayar .= "where s.gelombang = '".$gelombang."'";
				}
			}
			else{
				//tanpa filter
				/* if($where == ""){
					$where .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
				}
				if($where_sdh_bayar == ""){
					$where_sdh_bayar .= "where s.gelombang = '".$gelombang."' and s.tahun_ajaran = '".$tahun_ajaran."'";
				} */
			}
			$where .= ($where == "") ? "where 1=1" . $extra_where : $extra_where;
		}
		//pool transaksi di luar filter tanggal (sama utk mode tanggal & gelombang; 
		//batas periode web_periode_daftar dihapus — lookup kelas LIKE '%sd%' bisa salah
		//match (mis. 'SD MUTASI') dan mengecualikan pembayar awal)
		$get_transaksi = $this->mymodel->withquery("select * from transaksi tr where tr.no_transaksi like '%".strtoupper($jenjang)."%'".$tr_extra." and tr.is_show = '1' order by created_at DESC","result");
// echo $this->db->last_query();
		$table_name = "siswa_".$j;
		if($jenjang == "sd"){
			$get_data = $this->mymodel->withquery("select s.id_siswa_".strtolower($j)." as id_siswa, s.no_peserta, s.nama_lengkap, s.jenis_kelamin, s.notelp_ibu, s.notelp_ayah, s.email, s.sekolah_asal, s.status_lulus, s.tahun_ajaran, s.gelombang, is_mutasi 
		from ".$table_name." s ".$where." order by created_at DESC","result");
		}
		else{
			$get_data = $this->mymodel->withquery("select s.id_siswa_".strtolower($j)." as id_siswa, s.no_peserta, s.nama_lengkap, s.jenis_kelamin, s.notelp_ibu, s.notelp_ayah, s.email, s.sekolah_asal, s.status_lulus, s.tahun_ajaran, s.gelombang 
		from ".$table_name." s ".$where." order by created_at DESC","result");
		}

		if(!empty($get_transaksi) && !empty($get_data)){
			$no = 1;
			//print_r($get_transaksi);
			foreach ($get_data as $key => $value) {
				$value->no = $no;
				$value->status_pendaftaran = "Belum";
				$value->status_daftar_ulang = "Belum";
				$value->tgl_bayar = "";
				foreach ($get_transaksi as $key2 => $value2) {
					//match transaksi <-> siswa via ekor id siswa pada no_transaksi
					//(format LI-SD-...-<id> / LDUI-SD-...-<id>). Match nama+email dihapus:
					//user_name pada data lama bisa terisi nama saudara (kejadian siswa cadangan
					//Bilge dianggap Lunas DU Sirikit transaksi kakaknya).
					$trx_siswa_id = (int) substr($value2->no_transaksi, strrpos($value2->no_transaksi, "-") + 1);
					if ($trx_siswa_id != (int) $value->id_siswa) { continue; }
					$jenis_transaksi = substr($value2->no_transaksi, 0, strpos($value2->no_transaksi, strtoupper($jenjang)));
					if ($jenis_transaksi != "LI-" && $jenis_transaksi != "LDUI-") { continue; }
					if ($jenis_transaksi == "LDUI-") {
						if($value2->status_transaksi == 1){
							$value->status_daftar_ulang = "Lunas";
							if (strtotime($value2->updated_at) > strtotime($value->tgl_bayar)) {
								$value->tgl_bayar = $value2->updated_at;
							}
						}
						//LDUI dibuat hanya setelah pembayaran pendaftaran dianggap lunas
						$value->status_pendaftaran = "Lunas";
					}
					else if($value2->status_transaksi == 1){
						$value->status_pendaftaran = "Lunas";
					}
				}
				if ($value->status_lulus == 2) {
					$value->status_lulus = "Lulus";
				}
				else if ($value->status_lulus == 4) {
					$value->status_lulus = "Cadangan";
				}
				else if ($value->status_lulus == 3) {
					$value->status_lulus = "Tidak Lulus";
				}
				else{
					$value->status_lulus = "Menunggu";
				}
				if ($value->is_mutasi == 1){
					$value->tahun_ajaran = "Mutasi";
					$value->gelombang = "Mutasi";
					$value->status_lulus = "Mutasi";
					$value->status_pendaftaran = "Mutasi";
				}
				else{
					// $value->status_lulus .= " PSB";
					// $value->status_pendaftaran .= " PSB";
				}
				$no++;
			}
		}
		
		$data = array(
			"status" => true,
			"message" => "Loading Data Success",
			// "recordsTotal" => count($get_data),
			// "recordsFiltered" => count($get_data),
			"data" => $get_data,
		);
		echo json_encode($data);
	}

	/**
	* Khusus ppsbbft: kolom tambahan export (kuesioner step 5 + nilai raport).
	* Header 21 kolom: KUESIONER 1..5, NILAI B.INGGRIS/IPA/MATEMATIKA SEM 1..4, RATA-RATA SEM 1..4.
	*/
	private function ppsbbft_extra_headers()
	{
		$h = array('KUESIONER 1', 'KUESIONER 2', 'KUESIONER 3', 'KUESIONER 4', 'KUESIONER 5');
		foreach (array('B.INGGRIS', 'IPA', 'MATEMATIKA') as $f) {
			for ($s = 1; $s <= 4; $s++) {
				$h[] = 'NILAI '.$f.' SEM '.$s;
			}
		}
		for ($s = 1; $s <= 4; $s++) {
			$h[] = 'RATA-RATA SEM '.$s;
		}
		$h[] = 'RATA-RATA KESELURUHAN';
		return $h;
	}

	/**
	* Khusus ppsbbft: daftar pertanyaan kuesioner step 5 (utk sheet "Pertanyaan Kuesioner").
	*/
	private function ppsbbft_pertanyaan()
	{
		return $this->mymodel->withquery("select no_urut, pertanyaan from web_psb_step_pertanyaan where step = '5' and jenjang = 'ft' and is_ppsbb = 1 order by no_urut ASC", "result");
	}

	/**
	* Khusus ppsbbft: map email siswa_ft (lowercase-trim) -> row siswa_ft.
	*/
	private function ppsbbft_siswa_map()
	{
		$rows = $this->mymodel->withquery("select id_siswa_ft, email from siswa_ft where deleted_at is null", "result");
		$map = array();
		foreach ($rows as $r) {
			$map[strtolower(trim($r->email))] = $r;
		}
		return $map;
	}

	/**
	* Khusus ppsbbft: map id_siswa_ft -> array(no_urut => jawaban) kuesioner step 5.
	* Jawaban is_lainnya pakai teks_lainnya.
	*/
	private function ppsbbft_kuesioner_map()
	{
		$rows = $this->mymodel->withquery("select k.id_siswa_ft, k.teks_lainnya, i.jawaban, i.is_lainnya, p.no_urut from siswa_ft_kuesioner k left join web_psb_step_pertanyaan p on p.id_step_pertanyaan = k.id_step_pertanyaan left join web_psb_step_item i on i.id_web_psb_item = k.id_web_psb_item where k.deleted_at is null and p.step = '5' and p.jenjang = 'ft' and p.is_ppsbb = 1 order by k.id_siswa_ft ASC, p.no_urut ASC, i.id_web_psb_item ASC", "result");
		$map = array();
		foreach ($rows as $r) {
			if (!isset($map[$r->id_siswa_ft])) {
				$map[$r->id_siswa_ft] = array();
			}
			$jawaban = ($r->is_lainnya == 1 && !empty($r->teks_lainnya)) ? $r->teks_lainnya : $r->jawaban;
			// satu pertanyaan bisa multi jawaban (check, max 2) — gabung
			if (isset($map[$r->id_siswa_ft][$r->no_urut]) && $map[$r->id_siswa_ft][$r->no_urut] != '') {
				$map[$r->id_siswa_ft][$r->no_urut] .= ', '.$jawaban;
			}
			else {
				$map[$r->id_siswa_ft][$r->no_urut] = $jawaban;
			}
		}
		return $map;
	}

	/**
	* Khusus ppsbbft: map id_siswa_ft -> row nilai_raport_ft.
	*/
	private function ppsbbft_raport_map()
	{
		$rows = $this->mymodel->withquery("select * from nilai_raport_ft", "result");
		$map = array();
		foreach ($rows as $r) {
			$map[$r->id_siswa] = $r;
		}
		return $map;
	}

	/**
	* Khusus ppsbbft: nilai kolom tambahan utk 1 baris export (match via email transaksi).
	* Return array sejajar dengan ppsbbft_extra_headers(): 5 kuesioner + 12 nilai + 4 rata-rata.
	* Nilai 0 / data tidak ada -> kosong.
	*/
	private function ppsbbft_extra_row_values($value, $map_siswa, $map_kuesioner, $map_raport)
	{
		$out = array('', '', '', '', '');
		$id_siswa = 0;
		$key = strtolower(trim($value->user_email));
		if (isset($map_siswa[$key])) {
			$id_siswa = (int) $map_siswa[$key]->id_siswa_ft;
			$k = isset($map_kuesioner[$id_siswa]) ? $map_kuesioner[$id_siswa] : array();
			for ($i = 1; $i <= 5; $i++) {
				$out[$i - 1] = isset($k[$i]) ? $k[$i] : '';
			}
		}
		$subjects = array('b_inggris', 'ipa', 'matematika');
		$nilai = array();
		$rata = array();
		foreach ($subjects as $f) {
			$nilai[$f] = array();
			for ($s = 1; $s <= 4; $s++) {
				$col = ($s == 1) ? $f : $f.$s;
				$v = 0;
				if ($id_siswa > 0 && isset($map_raport[$id_siswa])) {
					$v = (int) $map_raport[$id_siswa]->$col;
				}
				$nilai[$f][$s] = ($v > 0) ? $v : '';
			}
		}
		for ($s = 1; $s <= 4; $s++) {
			$sum = 0;
			$cnt = 0;
			foreach ($subjects as $f) {
				if ($nilai[$f][$s] !== '') {
					$sum += $nilai[$f][$s];
					$cnt++;
				}
			}
			$rata[$s] = ($cnt > 0) ? round($sum / $cnt, 2) : '';
		}
		// rata-rata keseluruhan: semua mapel x semua semester yang terisi
		$tot_sum = 0;
		$tot_cnt = 0;
		foreach ($subjects as $f) {
			for ($s = 1; $s <= 4; $s++) {
				if ($nilai[$f][$s] !== '') {
					$tot_sum += $nilai[$f][$s];
					$tot_cnt++;
				}
			}
		}
		$out = array_merge($out, $nilai['b_inggris'], $nilai['ipa'], $nilai['matematika'], array_values($rata));
		$out[] = ($tot_cnt > 0) ? round($tot_sum / $tot_cnt, 2) : '';
		return $out;
	}

	public function detail_siswa(){
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$jenjang = strtolower((string) $this->input->post('jenjang'));
		$allowed_jenjang = array('sd', 'smp', 'sma', 'ft', 'ppsbbft', 'kb', 'tk');
		if (!in_array($jenjang, $allowed_jenjang, true)) {
			echo json_encode(array("status" => false, "message" => "Jenjang tidak valid"));
			return;
		}

		$m = $this->jenjang_map($jenjang);
		$j = $m['j'];

		$id = (int) $this->input->post('id_siswa');
		if ($id <= 0) {
			echo json_encode(array("status" => false, "message" => "ID siswa tidak valid"));
			return;
		}

		$table_siswa = 'siswa_' . $j;
		$id_col = 'id_siswa_' . $j;

		$siswa = $this->mymodel->withquery(
			"SELECT * FROM {$table_siswa} WHERE {$id_col} = " . $id . " AND deleted_at IS NULL",
			'row'
		);

		if (empty($siswa)) {
			echo json_encode(array("status" => false, "message" => "Siswa tidak ditemukan"));
			return;
		}

		$sekolah_nama = '-';
		if (!empty($siswa->sekolah_asal)) {
			if ($j == 'ft') {
				// ft/ppsbbft: sekolah_asal berisi nama sekolah (teks), bukan ID.
				// ppsbb -> list_sekolah_smp_ppsbb, non-ppsbb -> list_sekolah_smp.
				$tbl_sekolah = ($jenjang == 'ppsbbft' || !empty($siswa->ppsbb)) ? 'list_sekolah_smp_ppsbb' : 'list_sekolah_smp';
				// ponytail: list_sekolah_smp_ppsbb belum ada di jacos_db -> fallback list_sekolah_smp.
				if (!$this->db->table_exists($tbl_sekolah)) {
					$tbl_sekolah = 'list_sekolah_smp';
				}
				$sekolah = $this->mymodel->getbywhere($tbl_sekolah, 'nama_sekolah', $siswa->sekolah_asal, 'row');
				$sekolah_nama = (!empty($sekolah) && !empty($sekolah->nama_sekolah)) ? $sekolah->nama_sekolah : $siswa->sekolah_asal;
			}
			else {
				$tbl_sekolah = 'list_sekolah_' . $j;
				$id_sekolah_col = 'id_list_sekolah_' . $j;
				// ponytail: jenjang kb/tk belum punya tabel list_sekolah -> skip lookup.
				if (!$this->db->table_exists($tbl_sekolah)) {
					$tbl_sekolah = '';
				}
				if ($tbl_sekolah != '') {
					$sekolah = $this->mymodel->getbywhere($tbl_sekolah, $id_sekolah_col, $siswa->sekolah_asal, 'row');
					if (!empty($sekolah) && !empty($sekolah->nama_sekolah)) {
						$sekolah_nama = $sekolah->nama_sekolah;
					}
				}
			}
		}

		// Rapor pendaftar: nilai + 4 file rapor (per jenjang beda tabel)
		$rapor = null;
		$rapor_tables = array(
			'sd'  => array('nilai_raport_sd_mutasi', 'id_nilai_raport_sd'),
			'smp' => array('nilai_raport_smp', 'id_nilai_raport_smp'),
			'sma' => array('nilai_raport_sma', 'id_nilai_raport_sma'),
			'ft'  => array('nilai_raport_ft', 'id_nilai_raport_ft')
		);
		// Ambil row TERBARU per id_siswa (bisa ada duplikat id_siswa dari modul admin)
		// ponytail: kb/tk belum punya tabel nilai_raport -> rapor null.
		$rapor_row = isset($rapor_tables[$j])
			? $this->mymodel->withquery("select * from " . $rapor_tables[$j][0] . " where id_siswa = '" . intval($id) . "' order by " . $rapor_tables[$j][1] . " desc limit 1", "row")
			: null;
		if (!empty($rapor_row)) {
			$rapor = array(
				'nilai' => $rapor_row,
				'file_raport' => array()
			);
			$rapor_dir = './uploads/siswa_' . $j . '/raport/';
			for ($i = 1; $i <= 4; $i++) {
				$f = 'file_raport' . ($i > 1 ? $i : '');
				$fname = !empty($rapor_row->$f) ? $rapor_row->$f : '';
				$rapor['file_raport'][$i] = ($fname !== '' && file_exists($rapor_dir . $fname))
					? base_url('uploads/siswa_' . $j . '/raport/' . $fname) : '';
			}
		}

		// Prestasi pendaftar: hanya FT/PPSBB-FT yang kumpulkan prestasi saat daftar (sertifikat_prestasi_ft)
		$prestasi = array();
		if ($j == 'ft') {
			$rows = $this->mymodel->withquery("select * from sertifikat_prestasi_ft where id_siswa_ft = " . $id . " order by id_sertifikat asc", "result");
			$prestasi_dir = './uploads/siswa_ft/' . $id . '/prestasi/';
			foreach ($rows as $r) {
				$prestasi[] = array(
					'nama_prestasi' => $r->nama_prestasi,
					'jenis_lomba'   => $r->jenis_lomba,
					'tahun'         => $r->tahun_prestasi,
					'file'          => (!empty($r->nama_file_hash) && file_exists($prestasi_dir . $r->nama_file_hash))
						? base_url('uploads/siswa_ft/' . $id . '/prestasi/' . $r->nama_file_hash) : ''
				);
			}
		}

		// URL file siswa (foto/akte/kk) — hanya kalau file-nya benar-benar ada
		$siswa_dir = './uploads/siswa_' . $j . '/';
		$files = array();
		foreach (array('foto_peserta', 'akte_lahir', 'kartu_keluarga') as $fk) {
			$fv = !empty($siswa->$fk) ? $siswa->$fk : '';
			$files[$fk] = ($fv !== '' && file_exists($siswa_dir . $fv))
				? base_url('uploads/siswa_' . $j . '/' . $fv) : '';
		}

		// Nama wilayah (kelurahan/kecamatan/kota/provinsi tersimpan sbg ID)
		$wilayah = array('kelurahan' => '', 'kecamatan' => '', 'kota' => '', 'provinsi' => '');
		$wilayah_map = array(
			'kelurahan' => array('areas', 'id'),
			'kecamatan' => array('districts', 'id'),
			'kota'      => array('regencies', 'id'),
			'provinsi'  => array('provinces', 'id')
		);
		foreach ($wilayah_map as $wk => $wt) {
			if (!empty($siswa->$wk)) {
				$r = $this->mymodel->withquery("select name from " . $wt[0] . " where id = '" . intval($siswa->$wk) . "'", "row");
				if (!empty($r)) { $wilayah[$wk] = $r->name; }
			}
		}

		echo json_encode(array(
			"status" => true,
			"data" => $siswa,
			"sekolah_nama" => $sekolah_nama,
			"wilayah" => $wilayah,
			"files" => $files,
			"rapor" => $rapor,
			"prestasi" => $prestasi,
		));
	}

	/**
	 * ==================== KELULUSAN (menu PSB > Kelulusan) ====================
	 * Halaman kelulusan FT & PPSBB FT + konfirmasi lulus, aktivasi VA daftar ulang,
	 * cetak kartu siswa sementara. Detail: TASKS.md section dashboard_psb.
	 */

	public function kelulusan_ft()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$data = array();
		$data['jenjang'] = "ft";
		$this->template->title('Kelulusan FRANCE TRACK');
		$this->render('backend/standart/administrator/kelulusan_psb', $data);
	}

	public function kelulusan_ppsbbft()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$data = array();
		$data['jenjang'] = "ppsbbft";
		$this->template->title('Kelulusan PPSBB FRANCE TRACK');
		$this->render('backend/standart/administrator/kelulusan_psb', $data);
	}

	/**
	 * Halaman kelulusan SD (+ aktivasi VA daftar ulang via bank BRI / BRIVA lama).
	 */
	public function kelulusan_sd()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$data = array();
		$data['jenjang'] = "sd";
		$this->template->title('Kelulusan SD');
		$this->render('backend/standart/administrator/kelulusan_psb', $data);
	}

	/**
	 * Halaman kelulusan KB (aktivasi VA daftar ulang via bank BNI).
	 */
	public function kelulusan_kb()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$data = array();
		$data['jenjang'] = "kb";
		$this->template->title('Kelulusan KB');
		$this->render('backend/standart/administrator/kelulusan_psb', $data);
	}

	/**
	 * Halaman kelulusan TK (aktivasi VA daftar ulang via bank BNI).
	 */
	public function kelulusan_tk()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			redirect('/', 'refresh');
		}

		$data = array();
		$data['jenjang'] = "tk";
		$this->template->title('Kelulusan TK');
		$this->render('backend/standart/administrator/kelulusan_psb', $data);
	}

	/**
	 * List siswa utk tabel kelulusan (AJAX, JSON).
	 * Filter: tahun_ajaran, gelombang, status_lulus, q (search nama/no_peserta/email).
	 * Sorting client-side (DataTables); search server-side menyaring seluruh data sesuai filter.
	 * status_lulus dikembalikan mentah (1-4) utk badge + form konfirmasi.
	 */
	public function kelulusan_table()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			echo json_encode(array("status" => false, "message" => "No permission"));
			return;
		}

		$jenjang = strtolower((string) $this->input->post('jenjang'));
		if (!in_array($jenjang, array('ft', 'ppsbbft', 'sd', 'kb', 'tk'), true)) {
			echo json_encode(array("status" => false, "message" => "Jenjang tidak valid"));
			return;
		}

		$m = $this->jenjang_map($jenjang);
		$extra_where = $m['extra'];
		// jenjang sd: tabel siswa_sd/status_daftar_ulang_sd, VA dari va_number (BNI)
		if ($jenjang == 'sd') {
			$query = "select s.id_siswa_sd as id_siswa, s.no_peserta, s.nama_lengkap, s.email, s.status_lulus, s.cadangan_no, s.tahun_ajaran, s.gelombang, s.no_transaksi, s.va_number as va_number, du.id_daftar_ulang, du.status as status_du, du.tanggal_lulus, du.tgl_daftar_ulang, du.tgl_aktivasi, du.slip_pembayaran, du.kwitansi, du.kartu_sementara, (select tr.status_transaksi from transaksi tr where tr.no_transaksi = s.no_transaksi and tr.no_transaksi like '%LDUI%' order by tr.id_transaksi DESC limit 1) as status_bayar_du from siswa_sd s left join status_daftar_ulang_sd du on du.id_siswa_sd = s.id_siswa_sd ";
		} elseif ($jenjang == 'kb' || $jenjang == 'tk') {
			// jenjang kb/tk: tabel siswa_kb/siswa_tk, VA BNI dari va_number, tagihan DU pakai prefix JDUI (ref modul Status_daftar_ulang_kb/tk)
			$id_col = ($jenjang == 'kb') ? 'id_siswa_kb' : 'id_siswa_tk';
			$t_siswa = ($jenjang == 'kb') ? 'siswa_kb' : 'siswa_tk';
			$t_du = ($jenjang == 'kb') ? 'status_daftar_ulang_kb' : 'status_daftar_ulang_tk';
			$query = "select s." . $id_col . " as id_siswa, s.no_peserta, s.nama_lengkap, s.email, s.status_lulus, s.cadangan_no, s.tahun_ajaran, s.gelombang, s.no_transaksi, s.va_number, du.id_daftar_ulang, du.status as status_du, du.tanggal_lulus, du.tgl_daftar_ulang, du.tgl_aktivasi, du.slip_pembayaran, du.kwitansi, du.kartu_sementara, (select tr.status_transaksi from transaksi tr where tr.no_transaksi = s.no_transaksi and tr.no_transaksi like '%JDUI%' order by tr.id_transaksi DESC limit 1) as status_bayar_du from " . $t_siswa . " s left join " . $t_du . " du on du." . $id_col . " = s." . $id_col . " ";
		} else {
			$query = "select s.id_siswa_ft as id_siswa, s.no_peserta, s.nama_lengkap, s.email, s.status_lulus, s.tahun_ajaran, s.gelombang, s.ppsbb, s.no_transaksi, s.va_number, s.cadangan_no, du.id_daftar_ulang, du.status as status_du, du.tanggal_lulus, du.tgl_daftar_ulang, du.tgl_aktivasi, du.slip_pembayaran, du.kwitansi, du.kartu_sementara, (select tr.status_transaksi from transaksi tr where tr.no_transaksi = s.no_transaksi and tr.no_transaksi like '%LDUI%' order by tr.id_transaksi DESC limit 1) as status_bayar_du from siswa_ft s left join status_daftar_ulang_ft du on du.id_siswa_ft = s.id_siswa_ft ";
		}

		$tahun_ajaran = (string) $this->input->post('tahun_ajaran');
		$tahun_ajaran = str_replace("_", "/", $tahun_ajaran);
		$gelombang = (string) $this->input->post('gelombang');
		$status_lulus = (string) $this->input->post('status_lulus');
		$q = (string) $this->input->post('q');

		$where = "where s.is_show = '1' and s.deleted_at is null" . $extra_where;
		if (!empty($tahun_ajaran) && preg_match('/^\d{4}\/\d{4}$/', $tahun_ajaran)) {
			$where .= " and s.tahun_ajaran = '" . $tahun_ajaran . "'";
		}
		if (in_array($gelombang, array('1', '2', '3'), true)) {
			$where .= " and s.gelombang = '" . $gelombang . "'";
		}
		if (in_array($status_lulus, array('1', '2', '3', '4', '5'), true)) {
			$where .= " and s.status_lulus = '" . $status_lulus . "'";
		}
		if ($q !== '') {
			$q_esc = $this->db->escape_str($q);
			$where .= " and (s.nama_lengkap like '%" . $q_esc . "%' or s.no_peserta like '%" . $q_esc . "%' or s.email like '%" . $q_esc . "%')";
		}

		$get_data = $this->mymodel->withquery($query . $where . " order by s.created_at DESC", "result");

		$no = 1;
		foreach ($get_data as $key => $value) {
			$value->no = $no++;
			// tagihan daftar ulang lunas? (utk tombol kartu siswa sementara)
			$value->lunas_du = ($value->status_bayar_du == '1');
		}

		echo json_encode(array(
			"status" => true,
			"message" => "Loading Data Success",
			"data" => $get_data,
		));
	}

	/**
	 * Export excel daftar pendaftar kelulusan (filter sama dgn kelulusan_table).
	 * POST: jenjang, tahun_ajaran, gelombang, status_lulus, q.
	 * Kolom: No, Nama, No. Peserta, Email, TA, Gelombang, Status Kelulusan, No. Cadangan, No. Transaksi/VA, Status Daftar Ulang.
	 */
	public function kelulusan_export()
	{
		if (!$this->aauth->is_allowed('dashboard')) {
			show_error('No permission', 403);
			return;
		}

		$jenjang = strtolower((string) $this->input->post('jenjang'));
		if (!in_array($jenjang, array('ft', 'ppsbbft', 'sd', 'kb', 'tk'), true)) {
			show_error('Jenjang tidak valid', 400);
			return;
		}

		$m = $this->jenjang_map($jenjang);
		$extra_where = $m['extra'];
		if ($jenjang == 'sd') {
			$query = "select s.no_peserta, s.nama_lengkap, s.email, s.status_lulus, s.cadangan_no, s.tahun_ajaran, s.gelombang, s.no_transaksi, s.va_number as va_number, du.status as status_du, du.tgl_daftar_ulang, du.tgl_aktivasi, (select tr.status_transaksi from transaksi tr where tr.no_transaksi = s.no_transaksi and tr.no_transaksi like '%LDUI%' order by tr.id_transaksi DESC limit 1) as status_bayar_du from siswa_sd s left join status_daftar_ulang_sd du on du.id_siswa_sd = s.id_siswa_sd ";
		} elseif ($jenjang == 'kb' || $jenjang == 'tk') {
			// jenjang kb/tk: VA BNI dari va_number siswa, tagihan DU pakai prefix JDUI (ref modul Status_daftar_ulang_kb/tk)
			$id_col = ($jenjang == 'kb') ? 'id_siswa_kb' : 'id_siswa_tk';
			$t_siswa = ($jenjang == 'kb') ? 'siswa_kb' : 'siswa_tk';
			$t_du = ($jenjang == 'kb') ? 'status_daftar_ulang_kb' : 'status_daftar_ulang_tk';
			$query = "select s.no_peserta, s.nama_lengkap, s.email, s.status_lulus, s.cadangan_no, s.tahun_ajaran, s.gelombang, s.no_transaksi, s.va_number, du.status as status_du, du.tgl_daftar_ulang, du.tgl_aktivasi, (select tr.status_transaksi from transaksi tr where tr.no_transaksi = s.no_transaksi and tr.no_transaksi like '%JDUI%' order by tr.id_transaksi DESC limit 1) as status_bayar_du from " . $t_siswa . " s left join " . $t_du . " du on du." . $id_col . " = s." . $id_col . " ";
		} else {
			$query = "select s.no_peserta, s.nama_lengkap, s.email, s.status_lulus, s.cadangan_no, s.tahun_ajaran, s.gelombang, s.no_transaksi, s.va_number, du.status as status_du, du.tgl_daftar_ulang, du.tgl_aktivasi, (select tr.status_transaksi from transaksi tr where tr.no_transaksi = s.no_transaksi and tr.no_transaksi like '%LDUI%' order by tr.id_transaksi DESC limit 1) as status_bayar_du from siswa_ft s left join status_daftar_ulang_ft du on du.id_siswa_ft = s.id_siswa_ft ";
		}

		$tahun_ajaran = (string) $this->input->post('tahun_ajaran');
		$tahun_ajaran = str_replace("_", "/", $tahun_ajaran);
		$gelombang = (string) $this->input->post('gelombang');
		$status_lulus = (string) $this->input->post('status_lulus');
		$q = (string) $this->input->post('q');

		$where = "where s.is_show = '1' and s.deleted_at is null" . $extra_where;
		if (!empty($tahun_ajaran) && preg_match('/^\d{4}\/\d{4}$/', $tahun_ajaran)) {
			$where .= " and s.tahun_ajaran = '" . $tahun_ajaran . "'";
		}
		if (in_array($gelombang, array('1', '2', '3'), true)) {
			$where .= " and s.gelombang = '" . $gelombang . "'";
		}
		if (in_array($status_lulus, array('1', '2', '3', '4', '5'), true)) {
			$where .= " and s.status_lulus = '" . $status_lulus . "'";
		}
		if ($q !== '') {
			$q_esc = $this->db->escape_str($q);
			$where .= " and (s.nama_lengkap like '%" . $q_esc . "%' or s.no_peserta like '%" . $q_esc . "%' or s.email like '%" . $q_esc . "%')";
		}

		$get_data = $this->mymodel->withquery($query . $where . " order by s.created_at DESC", "result");

		$lulus_label = array(1 => 'Menunggu Konfirmasi', 2 => 'Lulus', 3 => 'Tidak Lulus', 4 => 'Cadangan', 5 => 'Lulus Seleksi Berkas');

		$this->load->library('Excel/PHPExcel');
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->getActiveSheet()->setTitle('Daftar Pendaftar');

		$headers = array('No', 'Nama', 'No. Peserta', 'Email', 'Tahun Ajaran', 'Gelombang', 'Status Kelulusan', 'No. Cadangan', 'No. Transaksi / VA', 'Status Daftar Ulang');
		$col = 'A';
		foreach ($headers as $h) {
			$objPHPExcel->getActiveSheet()->setCellValue($col . '1', $h);
			$objPHPExcel->getActiveSheet()->getStyle($col . '1')->getFont()->setBold(true);
			$col++;
		}

		$row = 2;
		$no = 1;
		foreach ($get_data as $value) {
			$va = !empty($value->no_transaksi) ? $value->no_transaksi : '';
			if (!empty($value->va_number)) { $va .= ($va !== '' ? "\n" : '') . 'VA: ' . $value->va_number; }
			$st_du = '-';
			if ($value->status_bayar_du == '1') { $st_du = 'Lunas'; }
			else if ($value->status_bayar_du == '0' && $value->status_du >= 1 && !empty($value->tgl_aktivasi)) { $st_du = 'Belum Bayar'; }

			$vals = array(
				$no++,
				$value->nama_lengkap,
				$value->no_peserta,
				$value->email,
				$value->tahun_ajaran,
				$value->gelombang,
				isset($lulus_label[(int) $value->status_lulus]) ? $lulus_label[(int) $value->status_lulus] : '-',
				($value->status_lulus == 4 && !empty($value->cadangan_no)) ? $value->cadangan_no : '',
				$va,
				$st_du,
			);
			$col = 'A';
			foreach ($vals as $v) {
				$objPHPExcel->getActiveSheet()->setCellValueExplicit($col . $row, $v);
				$col++;
			}
			$row++;
		}

		foreach (range('A', 'J') as $c) {
			$objPHPExcel->getActiveSheet()->getColumnDimension($c)->setAutoSize(true);
		}

		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Daftar_Pendaftar_Kelulusan_' . strtoupper($jenjang) . '_' . date('Y-m-d_Hi') . '.xls"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		$objWriter->save('php://output');
	}

	/**
	 * Peta jenjang kelulusan: tabel siswa/du, perm, kolom VA, prefix no_transaksi tagihan DU.
	 * kb/tk: tagihan DU pakai prefix JDUI (ref modul Status_daftar_ulang_kb/tk), lainnya LDUI.
	 */
	private function kelulusan_jenjang_map()
	{
		$jenjang = strtolower((string) $this->input->post('jenjang'));
		if (!in_array($jenjang, array('sd', 'kb', 'tk'), true)) { $jenjang = 'ft'; } // ft + ppsbbft
		if ($jenjang == 'sd') {
			$perm = 'siswa_sd_update';
			$t_siswa = 'siswa_sd'; $id_col = 'id_siswa_sd';
			$t_du = 'status_daftar_ulang_sd'; $id_du_col = 'id_siswa_sd';
		} elseif ($jenjang == 'kb') {
			$perm = 'siswa_kb_update';
			$t_siswa = 'siswa_kb'; $id_col = 'id_siswa_kb';
			$t_du = 'status_daftar_ulang_kb'; $id_du_col = 'id_siswa_kb';
		} elseif ($jenjang == 'tk') {
			$perm = 'siswa_tk_update';
			$t_siswa = 'siswa_tk'; $id_col = 'id_siswa_tk';
			$t_du = 'status_daftar_ulang_tk'; $id_du_col = 'id_siswa_tk';
		} else {
			$perm = 'siswa_ft_update';
			$t_siswa = 'siswa_ft'; $id_col = 'id_siswa_ft';
			$t_du = 'status_daftar_ulang_ft'; $id_du_col = 'id_siswa_ft';
		}
		// kolom VA di tabel status_daftar_ulang_* dan kolom VA di tabel siswa_* (disalin saat kelulusan)
		$va_col = ($jenjang == 'ft') ? 'va_number' : 'va_bri';
		$siswa_va_col = 'va_number';
		$du_prefix = ($jenjang == 'kb' || $jenjang == 'tk') ? 'JDUI' : 'LDUI';
		return array('jenjang' => $jenjang, 'perm' => $perm, 't_siswa' => $t_siswa, 'id_col' => $id_col, 't_du' => $t_du, 'id_du_col' => $id_du_col, 'va_col' => $va_col, 'siswa_va_col' => $siswa_va_col, 'du_prefix' => $du_prefix);
	}

	/**
	 * Update status kelulusan satu siswa (AJAX, JSON).
	 * POST: id_siswa, status_lulus (1-4), tgl_daftar_ulang (opsional, YYYY-MM-DD).
	 * status_lulus: 1=Menunggu Konfirmasi, 2=Lulus, 3=Tidak Lulus, 4=Cadangan.
	 * Downgrade saat tagihan LDUI/JDUI unpaid aktif -> tolak dgn pesan.
	 */
	public function update_status_lulus()
	{
		extract($this->kelulusan_jenjang_map());

		if (!$this->is_allowed($perm, false)) {
			echo json_encode(array('success' => false, 'message' => cclang('sorry_you_do_not_have_permission_to_access')));
			return;
		}

		$id = (int) $this->input->post('id_siswa');
		$status_lulus = (int) $this->input->post('status_lulus');
		$tgl_daftar_ulang = (string) $this->input->post('tgl_daftar_ulang');

		if ($id <= 0) {
			echo json_encode(array('success' => false, 'message' => 'ID siswa tidak valid'));
			return;
		}
		if (!in_array($status_lulus, array(1, 2, 3, 4, 5), true)) {
			echo json_encode(array('success' => false, 'message' => 'Status lulus tidak valid'));
			return;
		}
		if (!empty($tgl_daftar_ulang) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_daftar_ulang)) {
			echo json_encode(array('success' => false, 'message' => 'Tanggal daftar ulang tidak valid'));
			return;
		}
		// nomor urut cadangan: wajib 1-100 saat status Cadangan (4), NULL utk status lain (mirror alur lama Siswa_ft::update_status)
		$cadangan_no = $this->input->post('cadangan_no');
		$cadangan_no = ($cadangan_no === null || $cadangan_no === '') ? null : (int) $cadangan_no;
		if ($status_lulus == 4) {
			if ($cadangan_no === null || $cadangan_no < 1 || $cadangan_no > 100) {
				echo json_encode(array('success' => false, 'message' => 'Nomor Urut Cadangan wajib diisi (1-100) untuk status Cadangan'));
				return;
			}
		} else {
			$cadangan_no = null;
		}

		$siswa = $this->mymodel->getbywhere($t_siswa, $id_col, $id, "row");
		if (empty($siswa)) {
			echo json_encode(array('success' => false, 'message' => 'Siswa tidak ditemukan'));
			return;
		}

		// downgrade guard: dari Lulus (2), padahal tagihan LDUI unpaid aktif
		if ($siswa->status_lulus == 2 && $status_lulus != 2) {
			$tagihan_aktif = $this->mymodel->withquery("select id_transaksi from transaksi where no_transaksi = '" . $siswa->no_transaksi . "' and no_transaksi like '%" . $du_prefix . "%' and status_transaksi = '0' order by id_transaksi DESC limit 1", "row");
			if (!empty($tagihan_aktif)) {
				echo json_encode(array('success' => false, 'message' => 'Tidak dapat mengubah status: siswa memiliki tagihan daftar ulang (VA) aktif yang belum dibayar. Batalkan tagihan terlebih dahulu di modul Status Daftar Ulang ' . strtoupper($jenjang) . '.'));
				return;
			}
		}

		$data_update = array("status_lulus" => $status_lulus, "cadangan_no" => $cadangan_no);
		$this->mymodel->update($t_siswa, $data_update, $id_col, $id);

		// saat set Lulus: insert row daftar ulang jika belum ada (mirror Siswa_ft::edit_save / modul SD)
		// salin juga VA dari tabel siswa agar modul Status Daftar Ulang langsung punya va_bri/va_number
		if ($status_lulus == 2) {
			$check_exist = $this->mymodel->getbywhere($t_du, $id_du_col, $id, "row");
			$va_siswa = (!empty($siswa->{$siswa_va_col})) ? (string) $siswa->{$siswa_va_col} : '';
			if (empty($check_exist)) {
				$new_du = array(
					$id_du_col => $id,
					"status" => 0,
					"tanggal_lulus" => date("Y-m-d H:i:s"),
					"tgl_daftar_ulang" => $tgl_daftar_ulang
				);
				if ($va_siswa !== '' && ctype_digit($va_siswa)) {
					$new_du[$va_col] = $va_siswa;
				}
				$this->mymodel->insertid($t_du, $new_du);
			} elseif (empty($check_exist->{$va_col}) && $va_siswa !== '' && ctype_digit($va_siswa)) {
				// backfill: du row sudah ada tapi VA kosong -> copy dari siswa (mirror data-fix)
				$this->mymodel->update($t_du, array($va_col => $va_siswa), $id_du_col, $id);
			}
		}

		echo json_encode(array('success' => true, 'message' => 'Status kelulusan berhasil diupdate'));
	}

	/**
	 * Bulk update status kelulusan (AJAX, JSON).
	 * POST: ids (JSON array), status_lulus, tgl_daftar_ulang.
	 * Item gagal dicatat, lanjut siswa berikutnya; return ringkasan.
	 */
	public function bulk_update_status_lulus()
	{
		extract($this->kelulusan_jenjang_map());

		if (!$this->is_allowed($perm, false)) {
			echo json_encode(array('success' => false, 'message' => cclang('sorry_you_do_not_have_permission_to_access')));
			return;
		}

		$ids = json_decode((string) $this->input->post('ids'), true);
		$status_lulus = (int) $this->input->post('status_lulus');
		$tgl_daftar_ulang = (string) $this->input->post('tgl_daftar_ulang');

		if (!is_array($ids) || empty($ids)) {
			echo json_encode(array('success' => false, 'message' => 'Tidak ada siswa yang dipilih'));
			return;
		}
		if (!in_array($status_lulus, array(1, 2, 3, 4, 5), true)) {
			echo json_encode(array('success' => false, 'message' => 'Status lulus tidak valid'));
			return;
		}
		if (!empty($tgl_daftar_ulang) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_daftar_ulang)) {
			echo json_encode(array('success' => false, 'message' => 'Tanggal daftar ulang tidak valid'));
			return;
		}
		// nomor urut cadangan (bulk): satu nomor utk semua siswa terpilih (mirror alur lama siswa_ft_list)
		$cadangan_no = $this->input->post('cadangan_no');
		$cadangan_no = ($cadangan_no === null || $cadangan_no === '') ? null : (int) $cadangan_no;
		if ($status_lulus == 4) {
			if ($cadangan_no === null || $cadangan_no < 1 || $cadangan_no > 100) {
				echo json_encode(array('success' => false, 'message' => 'Nomor Urut Cadangan wajib diisi (1-100) untuk status Cadangan'));
				return;
			}
		} else {
			$cadangan_no = null;
		}
		if (count($ids) > 100) {
			echo json_encode(array('success' => false, 'message' => 'Maksimal 100 siswa per batch'));
			return;
		}

		$success = 0;
		$failed = array();
		foreach ($ids as $id) {
			$id = (int) $id;
			if ($id <= 0) { continue; }
			$siswa = $this->mymodel->getbywhere($t_siswa, $id_col, $id, "row");
			if (empty($siswa)) {
				$failed[] = array('id' => $id, 'nama' => '', 'alasan' => 'Siswa tidak ditemukan');
				continue;
			}
			// downgrade guard sama seperti single
			if ($siswa->status_lulus == 2 && $status_lulus != 2) {
				$tagihan_aktif = $this->mymodel->withquery("select id_transaksi from transaksi where no_transaksi = '" . $siswa->no_transaksi . "' and no_transaksi like '%" . $du_prefix . "%' and status_transaksi = '0' order by id_transaksi DESC limit 1", "row");
				if (!empty($tagihan_aktif)) {
					$failed[] = array('id' => $id, 'nama' => $siswa->nama_lengkap, 'alasan' => 'Tagihan VA daftar ulang aktif belum dibayar');
					continue;
				}
			}
			$this->mymodel->update($t_siswa, array("status_lulus" => $status_lulus, "cadangan_no" => $cadangan_no), $id_col, $id);
			if ($status_lulus == 2) {
				$check_exist = $this->mymodel->getbywhere($t_du, $id_du_col, $id, "row");
				$va_siswa = (!empty($siswa->{$siswa_va_col})) ? (string) $siswa->{$siswa_va_col} : '';
				if (empty($check_exist)) {
					$new_du = array(
						$id_du_col => $id,
						"status" => 0,
						"tanggal_lulus" => date("Y-m-d H:i:s"),
						"tgl_daftar_ulang" => $tgl_daftar_ulang
					);
					if ($va_siswa !== '' && ctype_digit($va_siswa)) {
						$new_du[$va_col] = $va_siswa;
					}
					$this->mymodel->insertid($t_du, $new_du);
				} elseif (empty($check_exist->{$va_col}) && $va_siswa !== '' && ctype_digit($va_siswa)) {
					// backfill: du row sudah ada tapi VA kosong -> copy dari siswa (mirror data-fix)
					$this->mymodel->update($t_du, array($va_col => $va_siswa), $id_du_col, $id);
				}
			}
			$success++;
		}

		echo json_encode(array('success' => true, 'total_sukses' => $success, 'total_gagal' => count($failed), 'gagal' => $failed));
	}

	/**
	 * Aktivasi VA tagihan daftar ulang (AJAX, JSON).
	 * POST: id_siswa.
	 * Syarat: status_lulus = 2. Prefix no_transaksi by ppsbb: LDUI-FT- / LDUI-PPSBBFT-.
	 * Flow: cancel billing lama dulu (bni_cancel_billing; gagal -> tolak aktivasi),
	 * create billing BNI (gagal -> tolak; DB tidak disentuh), insert transaksi,
	 * update siswa_ft.no_transaksi + tgl_aktivasi,
	 * generate slip PDF + kirim email.
	 */
	public function aktivasi_va_daftar_ulang()
	{
		// jenjang sd pakai alur BRI (BRIVA lama, non-SNAP) — ref Status_daftar_ulang_sd::edit_save
		$jenjang = strtolower((string) $this->input->post('jenjang'));
		if ($jenjang == 'sd') {
			$this->_aktivasi_va_daftar_ulang_sd();
			return;
		}
		if ($jenjang == 'kb' || $jenjang == 'tk') {
			$this->_aktivasi_va_daftar_ulang_kb_tk($jenjang);
			return;
		}

		if (!$this->is_allowed('status_daftar_ulang_ft_update', false)) {
			echo json_encode(array('success' => false, 'message' => cclang('sorry_you_do_not_have_permission_to_access')));
			return;
		}

		$id = (int) $this->input->post('id_siswa');
		if ($id <= 0) {
			echo json_encode(array('success' => false, 'message' => 'ID siswa tidak valid'));
			return;
		}

		$siswa = $this->mymodel->getbywhere("siswa_ft", "id_siswa_ft", $id, "row");
		if (empty($siswa)) {
			echo json_encode(array('success' => false, 'message' => 'Siswa tidak ditemukan'));
			return;
		}
		if ($siswa->status_lulus != 2) {
			echo json_encode(array('success' => false, 'message' => 'Aktivasi VA hanya untuk siswa berstatus Lulus'));
			return;
		}

		$du = $this->mymodel->getbywhere("status_daftar_ulang_ft", "id_siswa_ft", $id, "row");
		if (empty($du)) {
			echo json_encode(array('success' => false, 'message' => 'Siswa belum terdaftar pada daftar ulang'));
			return;
		}

		$this->load->helper('bni_billing');

		// prefix & biaya by ppsbb
		$prefix = ($siswa->ppsbb == 1) ? "LDUI-PPSBBFT-" : "LDUI-FT-";
		$nama_biaya = ($siswa->ppsbb == 1) ? "PPSBB FRANCE TRACK" : "FRANCE TRACK";
		$tipe_pendaftaran = ($siswa->ppsbb == 1) ? "PSB PPSBB FT" : "PSB FT";
		$no_transaksi = $prefix . date("YmdHi") . "-" . $id;

		$get_biaya = $this->mymodel->getbywhere("biaya_pendaftaran", "jenjang", $nama_biaya, "row");
		$total_biaya = (!empty($du->custom_payment) && $du->custom_payment != '0') ? $du->custom_payment : $get_biaya->nominal_daftar_ulang;

		// batalkan tagihan lama yang masih unpaid via VA ini sebelum create baru.
		// Cek dulu ke BNI via inqva: tagihan lama di-cancel HANYA jika di BNI billing
		// ditemukan dan datetime_expired belum lewat (masih aktif). Jika tidak
		// ditemukan / sudah expired (mis. sudah di-cancel manual), skip cancel dan
		// langsung create tagihan baru.
		$cek_transaksi = $this->mymodel->withquery("select id_transaksi, no_transaksi, status_transaksi, user_name, user_email, total_biaya, va_number from transaksi where va_number = '" . $siswa->va_number . "' and status_transaksi = '0' order by id_transaksi DESC", "result");
		if (!empty($cek_transaksi)) {
			foreach ($cek_transaksi as $key_transaksi => $value_transaksi) {
				$inq_transaksi = bni_inquiry_billing(ENVIRONMENT, $value_transaksi->no_transaksi, $value_transaksi->va_number);
				$aktif_di_bni = (is_array($inq_transaksi)
					&& !empty($inq_transaksi['virtual_account'])
					&& !empty($inq_transaksi['datetime_expired'])
					&& strtotime($inq_transaksi['datetime_expired']) > time());
				if (!$aktif_di_bni) {
					continue; // tidak ditemukan / sudah expired -> skip pembatalan
				}
				$cancel_transaksi = bni_cancel_billing(ENVIRONMENT, $value_transaksi->total_biaya, $value_transaksi->no_transaksi, $value_transaksi->user_name, $value_transaksi->user_email, $value_transaksi->va_number);
				if (!is_array($cancel_transaksi) || empty($cancel_transaksi['virtual_account'])) {
					echo json_encode(array('success' => false,
					'message' => 'Gagal membatalkan tagihan lama ('.$value_transaksi->no_transaksi.') di BNI. Aktivasi dibatalkan.',
					'bni_status' => (is_array($cancel_transaksi) && isset($cancel_transaksi['bni_status'])) ? $cancel_transaksi['bni_status'] : '',
					'bni_message' => (is_array($cancel_transaksi) && isset($cancel_transaksi['bni_message'])) ? $cancel_transaksi['bni_message'] : ''
				));
					return;
				}
				// tandai transaksi lama sebagai kadaluarsa (status 3) setelah cancel di BNI sukses
				$this->mymodel->update("transaksi", array("status_transaksi" => "3", "expired_datetime" => date("Y-m-d H:i:s")), "id_transaksi", $value_transaksi->id_transaksi);
			}
		}

		$payment_response = bni_create_billing(ENVIRONMENT, $total_biaya, $no_transaksi, array("nama" => $siswa->nama_lengkap, "email" => $siswa->email, "va_number" => $siswa->va_number));
		if ($payment_response !== true) {
			echo json_encode(array(
				'success' => false,
				'message' => 'Create billing BNI gagal. Tidak ada tagihan baru yang dibuat, silakan coba lagi.',
				'bni_status' => (is_array($payment_response) && isset($payment_response['bni_status'])) ? $payment_response['bni_status'] : '',
				'bni_message' => (is_array($payment_response) && isset($payment_response['bni_message'])) ? $payment_response['bni_message'] : '',
				'errResponse' => (is_array($payment_response) && isset($payment_response['errResponse'])) ? $payment_response['errResponse'] : '',
				'bni_raw' => (is_array($payment_response) && isset($payment_response['bni_raw'])) ? $payment_response['bni_raw'] : ''
			));
			return;
		}

		$date_va = bni_masa_aktif_va('daftar_ulang');

		$data_transaksi = array(
			"no_transaksi" => $no_transaksi,
			"nama_bank" => "BNI",
			"user_email" => $siswa->email,
			"va_number" => $siswa->va_number,
			"user_name" => $siswa->nama_lengkap,
			"user_phone" => "",
			"description" => "Tagihan Pendaftaran Ulang FT a.n " . strtoupper($siswa->nama_lengkap),
			"id_biaya_pendaftaran" => $get_biaya->id_biaya_pendaftaran,
			"total_biaya" => $total_biaya,
			"status_transaksi" => "0",
			"created_at" => date("Y-m-d H:i:s"),
			"expired_datetime" => date("Y-m-d H:i:s", strtotime($date_va))
		);
		$id_transaksi = $this->mymodel->insertid("transaksi", $data_transaksi);

		$this->mymodel->update("siswa_ft", array("no_transaksi" => $no_transaksi), "id_siswa_ft", $id);
		$this->mymodel->update("status_daftar_ulang_ft", array("status" => "1", "tgl_aktivasi" => date("Y-m-d H:i:s")), "id_siswa_ft", $id);

		// generate slip PDF (curl ke endpoint apiapp, file ditulis ke uploads/slip_pembayaran/)
		bni_cetak_slip_du($id, $no_transaksi);

		$get_transaksi = $this->mymodel->withquery("select id_transaksi, no_transaksi, va_number, nama_bank, total_biaya, expired_datetime from transaksi where id_transaksi = '" . $id_transaksi . "'", "row");

		// kirim email slip (Q3: kirim seperti modul lama)
		$data_email = array(
			"email" => $siswa->email,
			"nama_lengkap" => $siswa->nama_lengkap,
			"tipe_pendaftaran" => $tipe_pendaftaran,
			"jenjang" => "FT",
			"transaksi" => $get_transaksi,
			"nama_panitia" => "Panitia " . $tipe_pendaftaran . " Labschool Cibubur " . date("Y", strtotime("+1 years")) . "-" . date("Y", strtotime("+2 years")),
			"slip_pembayaran" => $no_transaksi . '-' . $siswa->nama_lengkap . '.pdf',
		);
		$this->mymodel->update("status_daftar_ulang_ft", array("slip_pembayaran" => $data_email["slip_pembayaran"]), "id_siswa_ft", $id);
		kirim_email_slip_daftar_ulang($data_email['email'], $data_email);

		echo json_encode(array(
			'success' => true,
			'message' => 'Tagihan daftar ulang berhasil diaktifkan',
			'no_transaksi' => $no_transaksi,
			'va_number' => $siswa->va_number,
			'total_biaya' => $total_biaya
		));
	}

	/**
	 * ==================== KELULUSAN KB/TK (bank BNI) ====================
	 * Aktivasi VA tagihan daftar ulang siswa KB/TK (AJAX, JSON). POST: id_siswa.
	 * Mirror _aktivasi_va_daftar_ulang_sd + modul Status_daftar_ulang_kb/tk:
	 * biaya custom_payment / biaya_pendaftaran "KB"/"TK", prefix JDUI-KB-/JDUI-TK-,
	 * VA BNI dari siswa.va_number (kalau kosong generate urut, suffix "11" KB / "12" TK),
	 * cancel tagihan lama aktif dulu via bni_inquiry/bni_cancel, create billing BNI,
	 * insert transaksi (nama_bank BNI), update siswa + status_daftar_ulang (va_bri),
	 * slip PDF via apiapp/siswa/export_pdf_slip_pembayaran + email.
	 */
	private function _aktivasi_va_daftar_ulang_kb_tk($jenjang)
	{
		$perm = ($jenjang == 'kb') ? 'status_daftar_ulang_kb_update' : 'status_daftar_ulang_tk_update';
		if (!$this->is_allowed($perm, false)) {
			echo json_encode(array('success' => false, 'message' => cclang('sorry_you_do_not_have_permission_to_access')));
			return;
		}

		$t_siswa = ($jenjang == 'kb') ? 'siswa_kb' : 'siswa_tk';
		$t_du = ($jenjang == 'kb') ? 'status_daftar_ulang_kb' : 'status_daftar_ulang_tk';
		$id_col = ($jenjang == 'kb') ? 'id_siswa_kb' : 'id_siswa_tk';
		$va_suffix = ($jenjang == 'kb') ? '11' : '12';
		$tipe_pendaftaran = ($jenjang == 'kb') ? 'PSB KB' : 'PSB TK';
		$nama_biaya = strtoupper($jenjang);
		$judul_jenjang = strtoupper($jenjang);

		$id = (int) $this->input->post('id_siswa');
		if ($id <= 0) {
			echo json_encode(array('success' => false, 'message' => 'ID siswa tidak valid'));
			return;
		}

		$siswa = $this->mymodel->getbywhere($t_siswa, $id_col, $id, "row");
		if (empty($siswa)) {
			echo json_encode(array('success' => false, 'message' => 'Siswa tidak ditemukan'));
			return;
		}
		if ($siswa->status_lulus != 2) {
			echo json_encode(array('success' => false, 'message' => 'Aktivasi VA hanya untuk siswa berstatus Lulus'));
			return;
		}

		$du = $this->mymodel->getbywhere($t_du, $id_col, $id, "row");
		if (empty($du)) {
			echo json_encode(array('success' => false, 'message' => 'Siswa belum terdaftar pada daftar ulang'));
			return;
		}

		$this->load->helper('bni_billing');

		$no_transaksi = "JDUI-" . $judul_jenjang . "-" . date("YmdHi") . "-" . $id;

		// biaya: custom_payment menang, sisanya nominal per jenjang (KB/TK)
		$get_biaya = $this->mymodel->getbywhere("biaya_pendaftaran", "jenjang", $nama_biaya, "row");
		if (empty($get_biaya)) {
			echo json_encode(array('success' => false, 'message' => 'Biaya pendaftaran "' . $nama_biaya . '" tidak ditemukan'));
			return;
		}
		$total_biaya = (!empty($du->custom_payment) && $du->custom_payment != '0') ? $du->custom_payment : $get_biaya->nominal_daftar_ulang;

		// VA BNI siswa: pakai va_number yang sudah ada, kalau belum ada -> generate urut
		// (ref modul Status_daftar_ulang_kb/tk::_bni_va_daftar_ulang)
		$va_number = $siswa->va_number;
		if (empty($va_number)) {
			$client_id = '';
			$prefix = '';
			foreach ($this->mymodel->getall("pengaturan_akun") as $value) {
				if ($value->name_setting == "bni_client_id") {
					$client_id = $value->value;
				}
				if ($value->name_setting == "bni_prefix") {
					$prefix = $value->value;
				}
			}
			$prefix_cari = $prefix . $client_id . date('y', strtotime('+1 years')) . $va_suffix;
			$get_no_urut = $this->mymodel->withquery("select va_number, " . $id_col . " as id_siswa from " . $t_siswa . " where va_number like '" . $prefix_cari . "%' and va_number != '' and is_mutasi = '2' order by " . $id_col . " DESC", "row");
			if (empty($get_no_urut)) {
				$no_urut = "0001";
			} else {
				$no_urut = (int) substr($get_no_urut->va_number, -4);
				$no_urut = $no_urut + 1;
				$no_urut = sprintf("%04d", $no_urut);
			}
			$va_number = $prefix_cari . $no_urut;
		}

		// batalkan tagihan lama yang masih unpaid via VA ini sebelum create baru.
		// Cek dulu ke BNI via inqva: tagihan lama di-cancel HANYA jika di BNI billing
		// ditemukan dan datetime_expired belum lewat (masih aktif). Jika tidak
		// ditemukan / sudah expired (mis. sudah di-cancel manual), skip cancel dan
		// langsung create tagihan baru.
		$cek_transaksi = $this->mymodel->withquery("select id_transaksi, no_transaksi, status_transaksi, user_name, user_email, total_biaya, va_number from transaksi where va_number = '" . $va_number . "' and no_transaksi like '%JDUI%' and status_transaksi = '0' order by id_transaksi DESC", "result");
		if (!empty($cek_transaksi)) {
			foreach ($cek_transaksi as $key_transaksi => $value_transaksi) {
				$inq_transaksi = bni_inquiry_billing(ENVIRONMENT, $value_transaksi->no_transaksi, $value_transaksi->va_number);
				$aktif_di_bni = (is_array($inq_transaksi)
					&& !empty($inq_transaksi['virtual_account'])
					&& !empty($inq_transaksi['datetime_expired'])
					&& strtotime($inq_transaksi['datetime_expired']) > time());
				if (!$aktif_di_bni) {
					continue; // tidak ditemukan / sudah expired -> skip pembatalan
				}
				$cancel_transaksi = bni_cancel_billing(ENVIRONMENT, $value_transaksi->total_biaya, $value_transaksi->no_transaksi, $value_transaksi->user_name, $value_transaksi->user_email, $value_transaksi->va_number);
				if (!is_array($cancel_transaksi) || empty($cancel_transaksi['virtual_account'])) {
					echo json_encode(array('success' => false,
						'message' => 'Gagal membatalkan tagihan lama (' . $value_transaksi->no_transaksi . ') di BNI. Aktivasi dibatalkan.',
						'bni_status' => (is_array($cancel_transaksi) && isset($cancel_transaksi['bni_status'])) ? $cancel_transaksi['bni_status'] : '',
						'bni_message' => (is_array($cancel_transaksi) && isset($cancel_transaksi['bni_message'])) ? $cancel_transaksi['bni_message'] : ''
					));
					return;
				}
				// tandai transaksi lama sebagai kadaluarsa (status 3) setelah cancel di BNI sukses
				$this->mymodel->update("transaksi", array("status_transaksi" => "3", "expired_datetime" => date("Y-m-d H:i:s")), "id_transaksi", $value_transaksi->id_transaksi);
			}
		}

		$payment_response = bni_create_billing(ENVIRONMENT, $total_biaya, $no_transaksi, array("nama" => $siswa->nama_lengkap, "email" => $siswa->email, "va_number" => $va_number));
		if ($payment_response !== true) {
			$this->mymodel->insertid("error_log_bni", array("status" => (is_array($payment_response) && isset($payment_response['bni_status'])) ? $payment_response['bni_status'] : '', "message" => (is_array($payment_response) && isset($payment_response['bni_message'])) ? $payment_response['bni_message'] : '', "va_number" => $va_number));
			echo json_encode(array(
				'success' => false,
				'message' => 'Create billing BNI gagal. Tidak ada tagihan baru yang dibuat, silakan coba lagi.',
				'bni_status' => (is_array($payment_response) && isset($payment_response['bni_status'])) ? $payment_response['bni_status'] : '',
				'bni_message' => (is_array($payment_response) && isset($payment_response['bni_message'])) ? $payment_response['bni_message'] : '',
				'errResponse' => (is_array($payment_response) && isset($payment_response['errResponse'])) ? $payment_response['errResponse'] : '',
				'bni_raw' => (is_array($payment_response) && isset($payment_response['bni_raw'])) ? $payment_response['bni_raw'] : ''
			));
			return;
		}

		$date_va = bni_masa_aktif_va('daftar_ulang');

		$data_transaksi = array(
			"no_transaksi" => $no_transaksi,
			"nama_bank" => "BNI",
			"user_email" => $siswa->email,
			"va_number" => $va_number,
			"user_name" => $siswa->nama_lengkap,
			"user_phone" => "",
			"description" => "Tagihan Pendaftaran Ulang " . $judul_jenjang . " a.n " . strtoupper($siswa->nama_lengkap),
			"id_biaya_pendaftaran" => $get_biaya->id_biaya_pendaftaran,
			"total_biaya" => $total_biaya,
			"status_transaksi" => "0",
			"created_at" => date("Y-m-d H:i:s"),
			"expired_datetime" => date("Y-m-d H:i:s", strtotime($date_va))
		);
		$id_transaksi = $this->mymodel->insertid("transaksi", $data_transaksi);

		$this->mymodel->update($t_siswa, array("no_transaksi" => $no_transaksi, "va_number" => $va_number), $id_col, $id);
		$this->mymodel->update($t_du, array("status" => "1", "va_bri" => $va_number, "tgl_aktivasi" => date("Y-m-d H:i:s")), $id_col, $id);

		// generate slip PDF (curl ke endpoint apiapp, file ditulis ke uploads/slip_pembayaran/)
		$slip_url = site_url('/apiapp/siswa/export_pdf_slip_pembayaran') . '?' . http_build_query(array('id_siswa' => $id, 'tipe_siswa' => $jenjang));
		bni_get_content($slip_url);

		$get_transaksi = $this->mymodel->withquery("select id_transaksi, no_transaksi, va_number, nama_bank, total_biaya, expired_datetime from transaksi where id_transaksi = '" . $id_transaksi . "'", "row");

		// kirim email slip
		$data_email = array(
			"email" => $siswa->email,
			"nama_lengkap" => $siswa->nama_lengkap,
			"tipe_pendaftaran" => $tipe_pendaftaran,
			"jenjang" => $judul_jenjang,
			"transaksi" => $get_transaksi,
			"nama_panitia" => "Panitia " . $tipe_pendaftaran . " Labschool Cibubur " . date("Y", strtotime("+1 years")) . "-" . date("Y", strtotime("+2 years")),
			"slip_pembayaran" => $no_transaksi . '-' . $siswa->nama_lengkap . '.pdf',
		);
		$slip_ok = file_exists(FCPATH . 'uploads/slip_pembayaran/' . $data_email["slip_pembayaran"]);
		if ($slip_ok) {
			$this->mymodel->update($t_du, array("slip_pembayaran" => $data_email["slip_pembayaran"]), $id_col, $id);
			kirim_email_slip_daftar_ulang($data_email['email'], $data_email);
		}

		echo json_encode(array(
			'success' => true,
			'message' => ($slip_ok)
				? 'Tagihan daftar ulang berhasil diaktifkan. Slip pembayaran terkirim via email.'
				: 'Tagihan daftar ulang berhasil diaktifkan, tetapi slip pembayaran gagal dibuat - silakan cetak ulang di modul Status Daftar Ulang ' . $judul_jenjang . ' (email slip tidak terkirim).',
			'no_transaksi' => $no_transaksi,
			'va_number' => $va_number,
			'total_biaya' => $total_biaya
		));
	}

	/**
	 * ==================== KELULUSAN SD (bank BNI) ====================
	 * Aktivasi VA tagihan daftar ulang siswa SD (AJAX, JSON). POST: id_siswa.
	 * Syarat: status_lulus = 2. Mirror Status_daftar_ulang_sd::edit_save (alur aktivasi status 1):
	 * biaya custom_payment / biaya_pendaftaran "SD" (is_mutasi=2) / "SD MUTASI",
	 * brivaNo dari pengaturan_akun (bri_no_briva_prod_close utk fixed), custCode pakai
	 * va_number_bri lama (replace 5 digit depan) atau generate urut 4 digit, delete VA lama
	 * lalu create VA baru via BriApi, insert transaksi (nama_bank BRI), slip PDF + email.
	 */
	private function _aktivasi_va_daftar_ulang_sd()
	{
		if (!$this->is_allowed('status_daftar_ulang_sd_update', false)) {
			echo json_encode(array('success' => false, 'message' => cclang('sorry_you_do_not_have_permission_to_access')));
			return;
		}

		$id = (int) $this->input->post('id_siswa');
		if ($id <= 0) {
			echo json_encode(array('success' => false, 'message' => 'ID siswa tidak valid'));
			return;
		}

		$siswa = $this->mymodel->getbywhere("siswa_sd", "id_siswa_sd", $id, "row");
		if (empty($siswa)) {
			echo json_encode(array('success' => false, 'message' => 'Siswa tidak ditemukan'));
			return;
		}
		if ($siswa->status_lulus != 2) {
			echo json_encode(array('success' => false, 'message' => 'Aktivasi VA hanya untuk siswa berstatus Lulus'));
			return;
		}

		$du = $this->mymodel->getbywhere("status_daftar_ulang_sd", "id_siswa_sd", $id, "row");
		if (empty($du)) {
			echo json_encode(array('success' => false, 'message' => 'Siswa belum terdaftar pada daftar ulang'));
			return;
		}

		$this->load->helper('bni_billing');

		$tipe_pendaftaran = "PSB SD";
		$no_transaksi = "LDUI-SD-" . date("YmdHi") . "-" . $id;

		// biaya: custom_payment menang, sisanya nominal per jalur (PSB utk is_mutasi=2, mutasi selain itu)
		$nama_biaya = ($siswa->is_mutasi == 2) ? "SD" : "SD MUTASI";
		$get_biaya = $this->mymodel->getbywhere("biaya_pendaftaran", "jenjang", $nama_biaya, "row");
		if (empty($get_biaya)) {
			echo json_encode(array('success' => false, 'message' => 'Biaya pendaftaran "' . $nama_biaya . '" tidak ditemukan'));
			return;
		}
		$total_biaya = (!empty($du->custom_payment) && $du->custom_payment != '0') ? $du->custom_payment : $get_biaya->nominal_daftar_ulang;

		// VA BNI siswa: pakai va_number yang sudah ada, kalau belum ada -> generate urut
		// (ref Status_daftar_ulang_sd::_bni_va_daftar_ulang)
		$va_number = $siswa->va_number;
		if (empty($va_number)) {
			$client_id = '';
			$prefix = '';
			foreach ($this->mymodel->getall("pengaturan_akun") as $value) {
				if ($value->name_setting == "bni_client_id") {
					$client_id = $value->value;
				}
				if ($value->name_setting == "bni_prefix") {
					$prefix = $value->value;
				}
			}
			$prefix_cari = $prefix . $client_id . date('y', strtotime('+1 years')) . "01";
			$get_no_urut = $this->mymodel->withquery("select va_number, id_siswa_sd as id_siswa from siswa_sd where va_number like '" . $prefix_cari . "%' and va_number != '' and is_mutasi = '2' order by id_siswa_sd DESC", "row");
			if (empty($get_no_urut)) {
				$no_urut = "0001";
			} else {
				$no_urut = (int) substr($get_no_urut->va_number, -4);
				$no_urut = $no_urut + 1;
				$no_urut = sprintf("%04d", $no_urut);
			}
			$va_number = $prefix_cari . $no_urut;
		}

		// batalkan tagihan lama yang masih unpaid via VA ini sebelum create baru.
		// Cek dulu ke BNI via inqva: tagihan lama di-cancel HANYA jika di BNI billing
		// ditemukan dan datetime_expired belum lewat (masih aktif). Jika tidak
		// ditemukan / sudah expired (mis. sudah di-cancel manual), skip cancel dan
		// langsung create tagihan baru.
		$cek_transaksi = $this->mymodel->withquery("select id_transaksi, no_transaksi, status_transaksi, user_name, user_email, total_biaya, va_number from transaksi where va_number = '" . $va_number . "' and no_transaksi like '%LDUI%' and status_transaksi = '0' order by id_transaksi DESC", "result");
		if (!empty($cek_transaksi)) {
			foreach ($cek_transaksi as $key_transaksi => $value_transaksi) {
				$inq_transaksi = bni_inquiry_billing(ENVIRONMENT, $value_transaksi->no_transaksi, $value_transaksi->va_number);
				$aktif_di_bni = (is_array($inq_transaksi)
					&& !empty($inq_transaksi['virtual_account'])
					&& !empty($inq_transaksi['datetime_expired'])
					&& strtotime($inq_transaksi['datetime_expired']) > time());
				if (!$aktif_di_bni) {
					continue; // tidak ditemukan / sudah expired -> skip pembatalan
				}
				$cancel_transaksi = bni_cancel_billing(ENVIRONMENT, $value_transaksi->total_biaya, $value_transaksi->no_transaksi, $value_transaksi->user_name, $value_transaksi->user_email, $value_transaksi->va_number);
				if (!is_array($cancel_transaksi) || empty($cancel_transaksi['virtual_account'])) {
					echo json_encode(array('success' => false,
						'message' => 'Gagal membatalkan tagihan lama (' . $value_transaksi->no_transaksi . ') di BNI. Aktivasi dibatalkan.',
						'bni_status' => (is_array($cancel_transaksi) && isset($cancel_transaksi['bni_status'])) ? $cancel_transaksi['bni_status'] : '',
						'bni_message' => (is_array($cancel_transaksi) && isset($cancel_transaksi['bni_message'])) ? $cancel_transaksi['bni_message'] : ''
					));
					return;
				}
				// tandai transaksi lama sebagai kadaluarsa (status 3) setelah cancel di BNI sukses
				$this->mymodel->update("transaksi", array("status_transaksi" => "3", "expired_datetime" => date("Y-m-d H:i:s")), "id_transaksi", $value_transaksi->id_transaksi);
			}
		}

		$payment_response = bni_create_billing(ENVIRONMENT, $total_biaya, $no_transaksi, array("nama" => $siswa->nama_lengkap, "email" => $siswa->email, "va_number" => $va_number));
		if ($payment_response !== true) {
			$this->mymodel->insertid("error_log_bni", array("status" => (is_array($payment_response) && isset($payment_response['bni_status'])) ? $payment_response['bni_status'] : '', "message" => (is_array($payment_response) && isset($payment_response['bni_message'])) ? $payment_response['bni_message'] : '', "va_number" => $va_number));
			echo json_encode(array(
				'success' => false,
				'message' => 'Create billing BNI gagal. Tidak ada tagihan baru yang dibuat, silakan coba lagi.',
				'bni_status' => (is_array($payment_response) && isset($payment_response['bni_status'])) ? $payment_response['bni_status'] : '',
				'bni_message' => (is_array($payment_response) && isset($payment_response['bni_message'])) ? $payment_response['bni_message'] : '',
				'errResponse' => (is_array($payment_response) && isset($payment_response['errResponse'])) ? $payment_response['errResponse'] : '',
				'bni_raw' => (is_array($payment_response) && isset($payment_response['bni_raw'])) ? $payment_response['bni_raw'] : ''
			));
			return;
		}

		$date_va = bni_masa_aktif_va('daftar_ulang');

		$data_transaksi = array(
			"no_transaksi" => $no_transaksi,
			"nama_bank" => "BNI",
			"user_email" => $siswa->email,
			"va_number" => $va_number,
			"user_name" => $siswa->nama_lengkap,
			"user_phone" => "",
			"description" => "Tagihan Pendaftaran Ulang SD a.n " . strtoupper($siswa->nama_lengkap),
			"id_biaya_pendaftaran" => $get_biaya->id_biaya_pendaftaran,
			"total_biaya" => $total_biaya,
			"status_transaksi" => "0",
			"created_at" => date("Y-m-d H:i:s"),
			"tipe_tagihan" => "fixed",
			"expired_datetime" => date("Y-m-d H:i:s", strtotime($date_va))
		);
		$id_transaksi = $this->mymodel->insertid("transaksi", $data_transaksi);

		$this->mymodel->update("siswa_sd", array("no_transaksi" => $no_transaksi, "va_number" => $va_number), "id_siswa_sd", $id);
		$this->mymodel->update("status_daftar_ulang_sd", array("status" => "1", "va_bri" => $va_number, "tgl_aktivasi" => date("Y-m-d H:i:s")), "id_siswa_sd", $id);

		// generate slip PDF (curl ke endpoint apiapp, file ditulis ke uploads/slip_pembayaran/)
		$slip_url = site_url('/apiapp/siswa/export_pdf_slip_pembayaran') . '?' . http_build_query(array('id_siswa' => $id, 'tipe_siswa' => 'sd'));
		bni_get_content($slip_url);

		$get_transaksi = $this->mymodel->withquery("select id_transaksi, no_transaksi, va_number, nama_bank, total_biaya, expired_datetime from transaksi where id_transaksi = '" . $id_transaksi . "'", "row");

		// kirim email slip
		$data_email = array(
			"email" => $siswa->email,
			"nama_lengkap" => $siswa->nama_lengkap,
			"tipe_pendaftaran" => $tipe_pendaftaran,
			"jenjang" => "SD",
			"transaksi" => $get_transaksi,
			"nama_panitia" => "Panitia " . $tipe_pendaftaran . " Labschool Cibubur " . date("Y", strtotime("+1 years")) . "-" . date("Y", strtotime("+2 years")),
			"slip_pembayaran" => $no_transaksi . '-' . $siswa->nama_lengkap . '.pdf',
		);
		$slip_ok = file_exists(FCPATH . 'uploads/slip_pembayaran/' . $data_email["slip_pembayaran"]);
		if ($slip_ok) {
			$this->mymodel->update("status_daftar_ulang_sd", array("slip_pembayaran" => $data_email["slip_pembayaran"]), "id_siswa_sd", $id);
			kirim_email_slip_daftar_ulang($data_email['email'], $data_email);
		}

		echo json_encode(array(
			'success' => true,
			'message' => ($slip_ok)
				? 'Tagihan daftar ulang berhasil diaktifkan. Slip pembayaran terkirim via email.'
				: 'Tagihan daftar ulang berhasil diaktifkan, tetapi slip pembayaran gagal dibuat - silakan cetak ulang di modul Status Daftar Ulang SD (email slip tidak terkirim).',
			'no_transaksi' => $no_transaksi,
			'va_number' => $va_number,
			'total_biaya' => $total_biaya
		));
	}
	private function _cetak_slip_bri_sd($id_siswa)
	{
		$params = array('id_siswa' => $id_siswa, 'tipe_siswa' => 'sd');
		$url = site_url('/apiapp/siswa/export_pdf_slip_pembayaran_bri') . '?' . http_build_query($params);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");
		$rs = curl_exec($ch);
		curl_close($ch);
		return !empty($rs);
	}
}

/* End of file Dashboard_psb.php */
/* Location: ./modules/dashboard_psb/controllers/backend/Dashboard_psb.php */