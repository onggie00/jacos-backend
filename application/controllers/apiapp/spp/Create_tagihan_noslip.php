<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header('Access-Control-Request-Headers: origin, x-requested-with');
date_default_timezone_set('Asia/Jakarta');

defined('BASEPATH') or exit('No direct script access allowed');
//require APPPATH . '/libraries/REST_Controller.php';
require FCPATH . '/application/controllers/apiapp/phpmailer/PHPMailerAutoload.php';
ob_start();

class Create_tagihan_noslip extends REST_Controller
{
  function __construct()
  {
    parent::__construct();
  }
  public function index_post()
  {
    $status = "";
    $token = "";
    $headers = array();
    foreach (getallheaders() as $name => $value) {
      $headers[$name] = $value;
    }
    if (isset($headers['x-token']))
      $token =  $headers['x-token'];

    $jenjang = $this->post('jenjang');
    $id_siswa = $this->post('id_siswa_aktif');
    $id_trans = explode(',',$this->post('id_transaksi'));
    $total_biaya = $this->post('total_biaya');

    // Fix: identitas siswa diambil dari baris transaksi (server-side),
    // bukan dipercaya mentah-mentah dari POST. Kalau POST id_siswa_aktif
    // tidak match dengan transaksi, semua validasi (tahun lalu & tagihan
    // lain) bisa di-bypass padahal transaksi tetap di-update.
    $get_transaksi_0 = $this->mymodel->withquery("select * from transaksi_spp where id_transaksi = ". $id_trans[0] , "row");
    if (empty($get_transaksi_0)) {
      $msg = array('status' => 0, 'message' => 'Transaksi tidak ditemukan', 'data' => null, 'detail_charge' => null);
      $status = "200";
      $this->response($msg, $status);
      exit;
    }
    if ($id_siswa != $get_transaksi_0->id_siswa_aktif) {
      $msg = array('status' => 0, 'message' => 'id_siswa_aktif tidak sesuai dengan transaksi', 'data' => null, 'detail_charge' => null);
      $status = "200";
      $this->response($msg, $status);
      exit;
    }
    $id_siswa = $get_transaksi_0->id_siswa_aktif;

    $id_thn_ajar = "";
    $thn_ajar = "";
    $va_number = "";
    $name = "";
    $email = "";
    foreach ($id_trans as $key => $item) {
      $get_transaksi = $this->mymodel->withquery("select * from transaksi_spp where id_transaksi = ". $item , "row");
      $tahun_ajaran = $this->mymodel->getbywhere("tahun_ajaran", "id_tahun_ajaran", $get_transaksi->id_tahun_ajaran, "row");
      $id_thn_ajar = $get_transaksi->id_tahun_ajaran;
      $thn_ajar = $tahun_ajaran->code;
      $email = $get_transaksi->user_email;
      $name = $get_transaksi->user_name;
      $get_tahun_ajaran_lalu=$this->mymodel->withquery("select * from tahun_ajaran where sequence < $tahun_ajaran->sequence", "result");
      
      foreach($get_tahun_ajaran_lalu as $key => $item){
        $cek_exist_tagihan=$this->mymodel->withquery("select * from transaksi_spp where status_transaksi in(0,1) and user_name = '".str_replace("'", "", $name)."' and id_siswa_aktif = $id_siswa and id_tahun_ajaran = $item->id_tahun_ajaran", "result");
        
        if($cek_exist_tagihan){
          $msg = array('status' => 0, 'message'=>'Ada tagihan tahun lalu yang belum dibayarkan!' ,'data'=>null, 'detail_charge' => null);
          $status="200";
          $this->response($msg,$status);
          exit;
        };
      }
    }

    //cek tagihan lain (tabel transaksi_lain_{jenjang} hanya ada utk sd/smp/sma/ft)
    $tagihan_lain = array();
    if (in_array(strtolower($jenjang), array('sd','smp','sma','ft'))) {
      $tagihan_lain = $this->mymodel->withquery("select ts.* from transaksi_lain_".strtolower($jenjang)." ts 
      join transaksi_lain_".strtolower($jenjang)."_manajemen t on t.id = ts.id_transaksi_lain  
      where ts.status_transaksi in(0,1) and t.id_tahun_ajaran = ".$this->db->escape($id_thn_ajar)." and ts.id_siswa_aktif = ".$this->db->escape($id_siswa),"result");
    }
    if (!empty($tagihan_lain)) {
      $msg = array('status' => 0, 'message' => 'Ada tagihan lain yang belum dibayarkan!', 'data' => null, 'detail_charge' => null);
      $status="200";
      $this->response($msg,$status);
      exit;
    }

    if($jenjang=='kb'){
      $code='10';
      $get_siswa = $this->mymodel->withquery("select sa.*,s.*,k.*,t.*,t.label as tahun_ajaran,s.nama_lengkap as nama_lengkap,s.id_siswa_kb as id_siswa from siswa_kb_aktif sa join siswa_kb s on s.id_siswa_kb = sa.id_siswa_kb join tahun_ajaran t on t.id_tahun_ajaran = sa.id_tahun_ajaran left join kelas_kb k on k.id_kelas_kb = sa.id_kelas where sa.id_siswa_kb_aktif = ".$id_siswa."","row");
    }else if($jenjang=='tk'){
      $code='20';
      $get_siswa = $this->mymodel->withquery("select sa.*,s.*,k.*,t.*,t.label as tahun_ajaran,s.nama_lengkap as nama_lengkap,s.id_siswa_tk as id_siswa from siswa_tk_aktif sa join siswa_tk s on s.id_siswa_tk = sa.id_siswa_tk join tahun_ajaran t on t.id_tahun_ajaran = sa.id_tahun_ajaran left join kelas_tk k on k.id_kelas_tk = sa.id_kelas where sa.id_siswa_tk_aktif = ".$id_siswa."","row");
    }else if($jenjang=='sd'){
      $code='30';
      $get_siswa = $this->mymodel->withquery("select sa.*,s.*,k.*,t.*,t.label as tahun_ajaran,s.nama_lengkap as nama_lengkap,s.id_siswa_sd as id_siswa from siswa_sd_aktif sa join siswa_sd s on s.id_siswa_sd = sa.id_siswa_sd join tahun_ajaran t on t.id_tahun_ajaran = sa.id_tahun_ajaran left join kelas_sd k on k.id_kelas_sd = sa.id_kelas where sa.id_siswa_sd_aktif = ".$id_siswa."","row");
    }else if($jenjang=='smp'){
      $code='60';
      $get_siswa = $this->mymodel->withquery("select sa.*,s.*,k.*,t.*,t.label as tahun_ajaran,s.nama_lengkap as nama_lengkap,s.id_siswa_smp as id_siswa from siswa_smp_aktif sa join siswa_smp s on s.id_siswa_smp = sa.id_siswa_smp join tahun_ajaran t on t.id_tahun_ajaran = sa.id_tahun_ajaran left join kelas_smp k on k.id_kelas_smp = sa.id_kelas where id_siswa_smp_aktif = ".$id_siswa."","row");
    }else if($jenjang=='sma'){
      $code='70';
      $get_siswa = $this->mymodel->withquery("select sa.*,s.*,k.*,t.*,t.label as tahun_ajaran,s.nama_lengkap as nama_lengkap,s.id_siswa_sma as id_siswa from siswa_sma_aktif sa join siswa_sma s on s.id_siswa_sma = sa.id_siswa_sma join tahun_ajaran t on t.id_tahun_ajaran = sa.id_tahun_ajaran left join kelas_sma k on k.id_kelas_sma = sa.id_kelas where id_siswa_sma_aktif = ".$id_siswa."","row");
    }else if($jenjang=='ft'){
      $code='70';
      $get_siswa = $this->mymodel->withquery("select sa.*,s.*,k.*,t.*,t.label as tahun_ajaran,s.nama_lengkap as nama_lengkap,s.id_siswa_ft as id_siswa from siswa_ft_aktif sa join siswa_ft s on s.id_siswa_ft = sa.id_siswa_ft join tahun_ajaran t on t.id_tahun_ajaran = sa.id_tahun_ajaran left join kelas_ft k on k.id_kelas_ft = sa.id_kelas where id_siswa_ft_aktif = ".$id_siswa."","row");
    }
    
    // === VERIFIKASI TOTAL & DISKON SPP (server-side, tidak percaya POST total_biaya) ===
    $in_ids = array();
    foreach ($id_trans as $item2) {
      $in_ids[] = (int)$item2;
    }
    $get_rows = $this->mymodel->withquery("select * from transaksi_spp where id_transaksi in (".implode(',',$in_ids).") order by id_transaksi asc", "result");
    if (empty($get_rows)) {
      $msg = array('status' => 0, 'message' => 'Transaksi tidak ditemukan', 'data' => null, 'detail_charge' => null);
      $status = "200";
      $this->response($msg, $status);
      exit;
    }
    // Reset diskon lama (regenerasi VA / expired) dulu, lalu hitung ulang
    spp_diskon_reset($in_ids);
    $total_asli = 0;
    foreach ($get_rows as $r) {
      if ((int)$r->id_siswa_aktif != (int)$id_siswa) {
        $msg = array('status' => 0, 'message' => 'id_siswa_aktif tidak sesuai dengan transaksi', 'data' => null, 'detail_charge' => null);
        $status = "200";
        $this->response($msg, $status);
        exit;
      }
      $total_asli += (int)$r->total_biaya;
    }
    // total POST TIDAK dipercaya
    $total_biaya = $total_asli;
    $setting_diskon = spp_diskon_setting($jenjang, $get_siswa->id_tingkatan);
    $nominal_diskon = spp_diskon_hitung($setting_diskon, count($get_rows), $total_asli);
    if ($nominal_diskon > 0) {
      $distribusi = spp_diskon_distribusi($get_rows, $nominal_diskon);
      foreach ($get_rows as $r) {
        if (!isset($distribusi[$r->id_transaksi])) {
          continue;
        }
        $this->db->query("update transaksi_spp set total_biaya = total_biaya - '".(int)$distribusi[$r->id_transaksi]."', total_diskon = '".(int)$distribusi[$r->id_transaksi]."' where id_transaksi = '".(int)$r->id_transaksi."'");
        $r->total_biaya = (int)$r->total_biaya - (int)$distribusi[$r->id_transaksi];
        $r->total_diskon = (int)$distribusi[$r->id_transaksi];
      }
      foreach ($get_rows as $r) {
        $r->id_tingkatan = $get_siswa->id_tingkatan;
      }
      spp_diskon_catat($setting_diskon, $get_rows, count($get_rows), 'apps');
      $total_biaya = $total_asli - $nominal_diskon;
    }

    //pilihan bank user (whitelist bank aktif dari tabel bank, config VA terisi);
    //kosong/tidak valid -> ikut nama_bank baris transaksi; baris kosong -> BNI
    $bank_post = strtoupper(trim($this->post('bank')));
    $bank_aktif = array();
    foreach (bank_get_aktif() as $row_bank) {
      $bank_aktif[] = strtoupper($row_bank->nama_bank);
    }
    $bank_pilihan = in_array($bank_post, $bank_aktif) ? $bank_post : strtoupper(trim($get_transaksi_0->nama_bank));
    $bank_pilihan = in_array($bank_pilihan, $bank_aktif) ? $bank_pilihan : 'BNI';

    //get va prefix
    $get_setting = $this->mymodel->getall("pengaturan_akun");
    if ($jenjang == 'ft') {
      foreach ($get_setting as $key => $value) {
        if ($value->name_setting == "bni_client_id_ft") {
          $client_id = $value->value;
        }

        if ($value->name_setting == "bni_prefix") {
          $prefix = $value->value;
        }
      }
    }
    else if (in_array($jenjang, array('kb','tk','sd'))) {
      foreach ($get_setting as $key => $value) {
        if ($value->name_setting == "bni_client_id_spp_".$jenjang) {
          $client_id = $value->value;
        }
        if ($value->name_setting == "bni_prefix") {
          $prefix = $value->value;
        }
      }
    }
    else {
      foreach ($get_setting as $key => $value) {
        if ($value->name_setting == "bni_client_id_spp") {
          $client_id = $value->value;
        }
        if ($value->name_setting == "bni_prefix") {
          $prefix = $value->value;
        }
      }
    }

    if ($bank_pilihan != 'BNI') {
      //bank lain (mis. BSI - integrasi VA belum tersedia, dok menunggu):
      //cukup tagihan saja, transfer manual (pola fallback pendaftaran)
      $payment_response = array('virtual_account' => null, 'status' => 'manual', 'message' => 'Pembayaran transfer manual ' . $bank_pilihan . ' (VA belum tersedia)');
    }
    else {
      //cek va sudah tersedia / belum
      $get_last_va = $this->mymodel->withquery("select va_number from transaksi_spp where user_name = '".$name."' and status_transaksi = '2' and no_transaksi like '%".strtoupper($jenjang)."%'" , "row");
      if (!empty($get_last_va) && $va_number == "") {
        $va_number = $get_last_va->va_number;
      }

      if ($va_number == "") {
        $thn_ajar = substr($thn_ajar, 0,2);
        $va_number = $prefix.$client_id.$code.$thn_ajar.rand(1000,9999);
        $tagihan_code="SP".date("imy")."-".strtoupper($jenjang)."-".$va_number;
        $payment_response = $this->create_billing(ENVIRONMENT, $total_biaya, $tagihan_code,$jenjang, array("nama" => str_replace("'", "", $get_siswa->nama_lengkap), "email" => $get_siswa->email, "va_number" => $va_number));
      }
      else{
        $tagihan_code="SP".date("imy")."-".strtoupper($jenjang)."-".$va_number;
        $payment_response = $this->create_billing(ENVIRONMENT, $total_biaya, $tagihan_code,$jenjang, array("nama" => str_replace("'", "", $get_siswa->nama_lengkap), "email" => $get_siswa->email, "va_number" => $va_number));
      }
    }
    //print_r($payment_response);
    //echo "<br/>";
    //print_r($total_biaya."<br/>".$tagihan_code."<br/>".$jenjang."<br/>nama". $get_siswa->nama_lengkap."<br/>". "email"." ". $get_siswa->email."<br/>". "va_number"." ". $va_number);
    // $data['payment_respon']=$payment_response;
   
    if ($bank_pilihan == 'BNI' && !$payment_response['virtual_account']){
      $msg = array('status' => 0, 'message'=>'Terjadi Kesalahan Ketika Pembuatan VA' ,'data'=>'', 'errResponse' => $payment_response);
      $status="200";
      $this->mymodel->insertid("error_log_bni",array("status"=>$payment_response['status'],"message"=>$payment_response['message'],"va_number"=>$va_number, "keterangan" => json_encode(array("nama" => $get_siswa->nama_lengkap, "email" => $get_siswa->email, "va_number" => $va_number, "jenjang" => $jenjang, "total_biaya" => $total_biaya, "tagihan_code" => $tagihan_code, "id_siswa" => $get_siswa->id_siswa, "id_tahun_ajaran" => $get_siswa->id_tahun_ajaran))));
      $this->response($msg,$status);
    }
    $detail_bulan="";
    //$total_biaya = 0;
    foreach ($id_trans as $key => $item) {
      $get_transaksi_bulan = $this->mymodel->withquery("select * from transaksi_spp where id_transaksi = ". $item , "row");
      $detail_bulan.=($key==0)?$get_transaksi_bulan->bulan:",".$get_transaksi_bulan->bulan;
      //$total_biaya = $total_biaya+$get_transaksi->total_biaya;
    }

    /* $this->cetak_slip(array(
            "id_siswa" => $get_siswa->id_siswa, //dari id siswa bukan id siswa aktif
            "tipe_siswa" => strtolower($jenjang), 
            "detail_bulan" => $detail_bulan,
            "total_biaya" => $total_biaya,
            "va_number" => $va_number,
            "tagihan_code" => $tagihan_code,
            "expired_datetime" => date("Y-m-d H:i:s", strtotime("+24 hours")),
            "id_tahun_ajaran" => $get_transaksi->id_tahun_ajaran
        )); */

    foreach ($id_trans as $item) {
      $get_transaksi = $this->mymodel->withquery("select * from transaksi_spp where id_transaksi = ". $item , "row");
      
      // SKIP jika sudah lunas
      if ($get_transaksi->status_transaksi == '2') {
        continue;
      }

      // Kosongkan cell bulan di tabel spp_{jenjang} agar konsisten dengan status_transaksi=1.
      // Cell lama (jejak proses lain) tidak boleh menolak pelunasan push berikutnya.
      $trx_parts = explode('-', $get_transaksi->no_transaksi);
      $trx_jenjang = isset($trx_parts[1]) ? strtolower($trx_parts[1]) : '';
      $bulan_cell = strtolower(trim($get_transaksi->bulan));
      $bulan_valid = array('juli','agustus','september','oktober','november','desember','januari','februari','maret','april','mei','juni');
      if (in_array($trx_jenjang, array('sd','smp','sma','ft')) && in_array($bulan_cell, $bulan_valid) && !empty($get_transaksi->id_spp)) {
        $this->db->where(array(
          'id' => $get_transaksi->id_spp,
          'id_siswa_aktif' => $get_transaksi->id_siswa_aktif,
          'id_tahun_ajaran' => $get_transaksi->id_tahun_ajaran
        ))->update('spp_'.$trx_jenjang, array($bulan_cell => NULL));
      }
      
      //logo bank dinamis dari tabel bank (img_bank), fallback map lama via helper
      $logo = bank_logo_url($bank_pilihan);

        $data = array(
            "status_transaksi" => '1',
            "nama_bank" => $bank_pilihan,
            "va_number" => $va_number,
            "kode_tagihan" => $tagihan_code,
            "expired_datetime" => date("Y-m-d H:i:s", strtotime("+24 hours")),
            "detail_bulan" => $detail_bulan,
            "count_bill" => count($id_trans),
            "total_biaya" => (string)((int)$get_transaksi->total_biaya),
            "total_diskon" => (string)((int)$get_transaksi->total_diskon),
            "updated_at" => date("Y-m-d H:i:s"),
            "updated_from" => "apps_api",
        );
        //"file_slip" => $tagihan_code . '-' . str_replace(' ', '_', $get_siswa->nama_lengkap) . '.pdf',

      $this->mymodel->update("transaksi_spp", $data, "id_transaksi", $item);
      $data['logo_bank'] = $logo;
      $data['nominal_tagihan'] = (string)$total_biaya;
    }
    //$this->mymodel->update("transaksi_spp", array("va_number" => $va_number), "user_name", $name);

    $msg = array('status' => 1, 'message' => 'Tagihan Berhasil Dibuat', 'data' => $payment_response['virtual_account'], 'detail_charge' => $data, 'payment_response' => $payment_response);
    $status = "200";

    $this->response($msg, $status);
  }

  function cetak_slip($get = '') {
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

    if ($get)
    {
      $endpoint = site_url('/apiapp/siswa/export_pdf_slip_pembayaran_spp');
      $params = array(
        'id_siswa' => $get['id_siswa'], 
        'tipe_siswa' => $get['tipe_siswa'],
        'detail_bulan' => $get['detail_bulan'],
        'tagihan_code' => $get['tagihan_code'],
        'expired_datetime' => $get['expired_datetime'],
        'total_biaya' => $get['total_biaya'],
        'va_number' => $get['va_number'],
        'id_tahun_ajaran' => $get['id_tahun_ajaran']
      );
      $url = $endpoint . '?' . http_build_query($params);
      curl_setopt($ch, CURLOPT_URL, $url);
    }
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    $rs = curl_exec($ch);

    if(empty($rs)){
      var_dump($rs, curl_error($ch));
      curl_close($ch);
      return false;
    }
    curl_close($ch);
    //return $rs;
  }

  function create_billing($production, $total, $no_transaksi,$jenjang, $data_user){
    $this->load->library('BniEnc');
    // FROM BNI
    $get_setting = $this->mymodel->getall("pengaturan_akun");
    foreach ($get_setting as $key => $value) {
      if($jenjang=="ft"){
        if ($value->name_setting == "bni_client_id_ft") {
          $client_id = $value->value;
        }
        if ($value->name_setting == "bni_secret_key_ft") {
          $secret_key = $value->value;
        }
      }else if(in_array($jenjang, array('kb','tk','sd'))){
        if ($value->name_setting == "bni_client_id_spp_".$jenjang) {
          $client_id = $value->value;
        }
        if ($value->name_setting == "bni_secret_key_spp_".$jenjang) {
          $secret_key = $value->value;
        }
      }else{
        if ($value->name_setting == "bni_client_id_spp") {
          $client_id = $value->value;
        }
        if ($value->name_setting == "bni_secret_key_spp") {
          $secret_key = $value->value;
        }
      }

      if ($value->name_setting == "bni_prefix") {
        $prefix = $value->value;
      }
      if ($production == "production") {
        if ($value->name_setting == "bni_api_prod_url") {
          $url = $value->value;
        }
      }
      else if ($production == "development" || $production == "testing"){
        if ($value->name_setting == "bni_api_dev_url") {
          $url = $value->value;
        }
      }
    }
    
    $get_pengaturan_masa_aktif = $this->mymodel->getall("pengaturan_masa_aktif_va");
    foreach ($get_pengaturan_masa_aktif as $key => $item) {
      if($item->label=='pendaftaran'){
        if($item->tipe_date=='day'){
          $date_va=($item->value*24) * 3600;
        }else{
          $date_va=($item->value) * 3600;
        }
      }
    }

    $data_asli = array(
      'type' => "createbilling",
      'client_id' => $client_id,
      'trx_id' => $no_transaksi,
      'trx_amount' => $total,
      'billing_type' => 'c',
      'datetime_expired' => date("Y-m-d H:i:s", strtotime("+24 hours")), // billing will be expired in 6 hours
      'virtual_account' => $data_user['va_number'],
      'customer_name' => $data_user['nama'],
      'customer_email' => $data_user['email'],
      //'customer_phone' => $data_user['notelp'],
    );
    //print_r($data_asli);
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
      return($response_json);
    }
    else {
      $data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
      // $data_response will contains something like this: 
      // array(
      //  'virtual_account' => 'xxxxx',
      //  'trx_id' => 'xxx',
      // );
      //var_dump($data_response);
      return($data_response);
    }
  }

  function update_billing($production, $total, $no_transaksi,$jenjang, $data_user){
    $this->load->library('BniEnc');
    // FROM BNI
    $get_setting = $this->mymodel->getall("pengaturan_akun");
    foreach ($get_setting as $key => $value) {
      if($jenjang=="ft"){
        if ($value->name_setting == "bni_client_id_ft") {
          $client_id = $value->value;
        }
        if ($value->name_setting == "bni_secret_key_ft") {
          $secret_key = $value->value;
        }
      }else if(in_array($jenjang, array('kb','tk','sd'))){
        if ($value->name_setting == "bni_client_id_spp_".$jenjang) {
          $client_id = $value->value;
        }
        if ($value->name_setting == "bni_secret_key_spp_".$jenjang) {
          $secret_key = $value->value;
        }
      }else{
        if ($value->name_setting == "bni_client_id_spp") {
          $client_id = $value->value;
        }
        if ($value->name_setting == "bni_secret_key_spp") {
          $secret_key = $value->value;
        }
      }

      if ($value->name_setting == "bni_prefix") {
        $prefix = $value->value;
      }
      if ($production == "production") {
        if ($value->name_setting == "bni_api_prod_url") {
          $url = $value->value;
        }
      }
      else if ($production == "development" || $production == "testing"){
        if ($value->name_setting == "bni_api_dev_url") {
          $url = $value->value;
        }
      }
    }
    
    $get_pengaturan_masa_aktif = $this->mymodel->getall("pengaturan_masa_aktif_va");
    foreach ($get_pengaturan_masa_aktif as $key => $item) {
      if($item->label=='pendaftaran'){
        if($item->tipe_date=='day'){
          $date_va=($item->value*24) * 3600;
        }else{
          $date_va=($item->value) * 3600;
        }
      }
    }

    $data_asli = array(
      'type' => "updateBilling",
      'client_id' => $client_id,
      'trx_id' => $no_transaksi,
      'trx_amount' => $total,
      'datetime_expired' => date("Y-m-d H:i:s", strtotime("+24 hours")), // billing will be expired in 6 hours
      'customer_name' => $data_user['nama'],
      'customer_email' => $data_user['email'],
      'description' => "Payment of ".$no_transaksi
      //'billing_type' => 'c',
      //'virtual_account' => $data_user['va_number'],
      //'customer_phone' => $data_user['notelp'],
    );
    //print_r($data_asli);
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
      return($response_json);
    }
    else {
      $data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
      // $data_response will contains something like this: 
      // array(
      //  'virtual_account' => 'xxxxx',
      //  'trx_id' => 'xxx',
      // );
      //var_dump($data_response);
      return($data_response);
    }
  }

  function get_content($url, $post = '') {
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

    if ($post)
    {
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    $rs = curl_exec($ch);

    if(empty($rs)){
      // var_dump($rs, curl_error($ch));
      curl_close($ch);
      return false;
    }
    curl_close($ch);
    return $rs;
  }

  public function send_email_file($file="",$to='',$data)
  {
    $to = urldecode($to);
    $attachments = array();
    $this->load->library('resend_mailer');

    // Menambahkan beberapa penerima


    // Subjek email
    $subject = '[No Reply] SLIP PEMBAYARAN PENDAFTARAN SISWA BARU';

    // Mengatur format email ke HTML
    //$mail->AddEmbeddedImage('./assets/image/admin/bg_footer_mail_black.png', 'bg_footer_mail_black'); //ini yg dipakai utk
    //$mail->addStringAttachment(file_get_contents(base_url("assets/image/admin/")."bg_footer_mail"), "bg_footer_mail");
    if (!empty($data['slip_pembayaran'])) {
      $this->resend_mailer->add_attachment($attachments, FCPATH.'uploads/slip_pembayaran/'.$data['slip_pembayaran']);
      //$mail->AddEmbeddedImage('./uploads/slip_pembayaran/'.$data->slip_pembayaran, 'slip_pembayaran');
    }
    // Konten/isi
     $data_['to'] = $to;
     $data_['nama_lengkap'] = $data['nama_lengkap'];
     $data_['jenjang'] = $data['jenjang'];
     $data_['nama_panitia'] = $data['nama_panitia'];
     $data_['tipe_pendaftaran'] = $data['tipe_pendaftaran'];
     $data_['transaksi'] = $data['transaksi'];
     $mailContent = $this->load->view('template_email_pendaftaran',$data_,true);
    // Menambahakn lampiran

    // Kirim email
    $this->resend_mailer->send($to, $subject, $mailContent, $attachments);
  }
}
