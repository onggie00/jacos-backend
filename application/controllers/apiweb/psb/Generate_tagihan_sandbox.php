<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header('Access-Control-Request-Headers: origin, x-requested-with');
date_default_timezone_set('Asia/Jakarta');

defined('BASEPATH') OR exit('No direct script access allowed');

require_once(APPPATH . 'controllers/apiweb/psb/Pendaftaran_sd.php');

// API uji coba VA BNI SANDBOX (dev). BNI mewajibkan uji coba di sandbox sebelum produksi.
// Endpoint ini memanggil BNI eCollection (URL dev / bni_api_dev_url) langsung dan
// mengembalikan response mentah bank + error curl agar kegagalan mudah didiagnosis.
// TIDAK menulis data transaksi/siswa.
// ponytail: curl sendiri (bukan get_content() Pendaftaran_sd) supaya error TLS/curl tertangkap
// dan tidak ada var_dump; TLS 1.2 dipaksa karena sandbox BNI menolak TLS lama.
class Generate_tagihan_sandbox extends Pendaftaran_sd {

  public function index_post()
  {
    $status = "200";
    $get_setting = $this->mymodel->getall("pengaturan_akun");
    foreach ($get_setting as $key => $value) {
      if ($value->name_setting == "bni_client_id") $client_id = $value->value;
      if ($value->name_setting == "bni_secret_key") $secret_key = $value->value;
      if ($value->name_setting == "bni_prefix") $prefix = $value->value;
      if ($value->name_setting == "bni_api_dev_url") $url = $value->value;
    }

    if ($client_id == '' || $secret_key == '' || $prefix == '' || $url == '') {
      $msg = array('status' => 0, 'message' => 'Pengaturan BNI (bni_client_id / bni_secret_key / bni_prefix / bni_api_dev_url) belum lengkap', 'data' => array('server_ip' => $server_ip));
      $this->response($msg, $status);
    }

    // IP publik v4 server pengirim (untuk whitelist BNI) — api.ipify.org hanya jawab IPv4
    $server_ip = '';
    $ip_ch = curl_init('https://api.ipify.org?format=json');
    curl_setopt($ip_ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ip_ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ip_ch, CURLOPT_TIMEOUT, 8);
    $ip_raw = curl_exec($ip_ch);
    curl_close($ip_ch);
    $ip_json = json_decode($ip_raw, true);
    $server_ip = (isset($ip_json['ip']) && filter_var($ip_json['ip'], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) ? $ip_json['ip'] : '';

    $total = (float)$this->post('nominal');
    if (empty($total)) $total = 50000;
    $nama = $this->post('nama');
    if (empty($nama)) $nama = "Test Sandbox JACOS";
    $email = $this->post('email');
    if (empty($email)) $email = "sandbox@jacos.id";
    $masa_aktif_jam = (int)$this->post('masa_aktif_jam');
    if ($masa_aktif_jam < 1) $masa_aktif_jam = 24;

    $no_transaksi = "SANDBOX-".date("YmdHis")."-".rand(100, 999);
    // VA 16 digit (dok BNI VA Credit 3.0.9): prefix(3) + client_id(5) + free digit(8)
    $free_digit = date("mdHis").sprintf("%02d", rand(0, 99));
    $va_number = substr($prefix.$client_id.str_pad($free_digit, 16 - strlen($prefix.$client_id), "0", STR_PAD_LEFT), 0, 16);

    $this->load->library('BniEnc');
    $date_va = $masa_aktif_jam * 3600;
    $data_asli = array(
      'type' => "createbilling",
      'client_id' => $client_id,
      'trx_id' => $no_transaksi,
      'trx_amount' => $total,
      'billing_type' => 'c',
      'datetime_expired' => date('c', time() + $date_va),
      'virtual_account' => $va_number,
      'customer_name' => $nama,
      'customer_email' => $email,
    );
    $hashed_string = BniEnc::encrypt($data_asli, $client_id, $secret_key);
    // prefix wajib di body request sejak dok 3.0.1+ (tanpa ini -> status 001 Incomplete/invalid Parameter(s))
    $data = array(
      'client_id' => $client_id,
      'prefix' => $prefix,
      'data' => $hashed_string,
    );

    $curl_error = '';
    $curl_errno = 0;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    // paksa TLS 1.2 (jika versi curl/openssl server terlalu tua, coba dulu TLS 1.2 dulu)
    curl_setopt($ch, CURLOPT_SSLVERSION, 6); // CURL_SSLVERSION_TLSv1_2
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    $response_raw = curl_exec($ch);
    if ($response_raw === false) {
      $curl_error = curl_error($ch);
      $curl_errno = curl_errno($ch);
    }
    curl_close($ch);

    if ($response_raw === false) {
      $msg = array(
        'status' => 0,
        'message' => 'Koneksi ke BNI sandbox gagal pada level curl (belum sampai ke bank)',
        'data' => array(
          'environment' => ENVIRONMENT,
          'url' => $url,
          'client_id' => $client_id,
          'prefix' => $prefix,
          'server_ip' => $server_ip,
          'curl_errno' => $curl_errno,
          'curl_error' => $curl_error,
          'bni_raw' => '',
          'bni_response' => array(),
        ),
      );
      $this->response($msg, $status);
    }

    $response_json = json_decode($response_raw, true);

    if (empty($response_json['status']) || $response_json['status'] !== '000') {
      // kirim SEMUA info agar kegagalan sandbox mudah dilihat
      $msg = array(
        'status' => 0,
        'message' => 'Pembuatan VA sandbox gagal (lihat data.bni_raw untuk response bank)',
        'data' => array(
          'environment' => ENVIRONMENT,
          'url' => $url,
          'client_id' => $client_id,
          'prefix' => $prefix,
          'server_ip' => $server_ip,
          'trx_id' => $no_transaksi,
          'va_number' => $va_number,
          'nominal' => $total,
          'curl_errno' => $curl_errno,
          'curl_error' => $curl_error,
          'bni_raw' => $response_raw,
          'bni_response' => $response_json,
        ),
      );
      $this->response($msg, $status);
    }

    $data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
    $msg = array(
      'status' => 1,
      'message' => 'Tagihan sandbox berhasil dibuat (BNI eCollection dev)',
      'data' => array(
        'environment' => ENVIRONMENT,
        'url' => $url,
        'client_id' => $client_id,
        'prefix' => $prefix,
        'server_ip' => $server_ip,
        'virtual_account' => isset($data_response['virtual_account']) ? $data_response['virtual_account'] : $va_number,
        'trx_id' => isset($data_response['trx_id']) ? $data_response['trx_id'] : $no_transaksi,
        'nominal' => $total,
        'expired_datetime' => date("Y-m-d H:i:s", time() + $date_va),
        'customer_name' => $nama,
        'customer_email' => $email,
        'bni_response' => $data_response,
      ),
    );
    $this->response($msg, $status);
  }

  public function index_get()
  {
    $this->index_post();
  }
}
