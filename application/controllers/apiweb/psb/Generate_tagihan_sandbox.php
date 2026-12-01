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
//
// 3 aksi sesuai dok BNI VA Credit 3.0.9 (satu URL, dibedakan field 'type'):
//   POST index   = createbilling  (billing_type o/c/i/m/n/x, ada param override untuk uji error)
//   POST update  = updatebilling  (inquiry dulu untuk ambil nilai eksisting, lalu override param)
//   POST inquiry = inquirybilling (cek status billing)
// ponytail: curl sendiri (bukan get_content() Pendaftaran_sd) supaya error TLS/curl tertangkap
// dan tidak ada var_dump; TLS 1.2 dipaksa karena sandbox BNI menolak TLS lama.
class Generate_tagihan_sandbox extends Pendaftaran_sd {

  // Ambil setting BNI dari tabel pengaturan_akun. Return array config.
  private function _bni_config()
  {
    $cfg = array('client_id' => '', 'secret_key' => '', 'prefix' => '', 'url' => '');
    $get_setting = $this->mymodel->getall("pengaturan_akun");
    foreach ($get_setting as $key => $value) {
      if ($value->name_setting == "bni_client_id") $cfg['client_id'] = $value->value;
      if ($value->name_setting == "bni_secret_key") $cfg['secret_key'] = $value->value;
      if ($value->name_setting == "bni_prefix") $cfg['prefix'] = $value->value;
      if ($value->name_setting == "bni_api_dev_url") $cfg['url'] = $value->value;
    }
    return $cfg;
  }

  private function _config_gagal($cfg)
  {
    $msg = array(
      'status' => 0,
      'message' => 'Pengaturan BNI (bni_client_id / bni_secret_key / bni_prefix / bni_api_dev_url) belum lengkap',
      'data' => array(
        'client_id' => $cfg['client_id'],
        'prefix' => $cfg['prefix'],
        'url' => $cfg['url'],
        'secret_key_terisi' => ($cfg['secret_key'] != '') ? 1 : 0,
      ),
    );
    $this->response($msg, "200");
  }

  // Kirim satu request terenkripsi ke BNI eCollection.
  // Return array: raw (response mentah / '' bila curl gagal), json (decoded atau array()),
  //               errno, error (curl), decrypted (isi terdekripsi bila status 000, else '')
  private function _bni_call($cfg, $data_asli)
  {
    $this->load->library('BniEnc');
    $hashed_string = BniEnc::encrypt($data_asli, $cfg['client_id'], $cfg['secret_key']);
    // prefix wajib di body request sejak dok 3.0.1+ (tanpa ini -> status 001 Incomplete/invalid Parameter(s))
    $data = array(
      'client_id' => $cfg['client_id'],
      'prefix' => $cfg['prefix'],
      'data' => $hashed_string,
    );

    $curl_error = '';
    $curl_errno = 0;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $cfg['url']);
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

    $out = array('raw' => '', 'json' => array(), 'errno' => $curl_errno, 'error' => $curl_error, 'decrypted' => '');
    if ($response_raw === false) return $out;
    $out['raw'] = $response_raw;
    $response_json = json_decode($response_raw, true);
    if (!is_array($response_json)) $response_json = array();
    $out['json'] = $response_json;
    if (isset($response_json['status']) && $response_json['status'] === '000') {
      $out['decrypted'] = BniEnc::decrypt($response_json['data'], $cfg['client_id'], $cfg['secret_key']);
    }
    return $out;
  }

  private function _res_gagal($pesan, $data_ekstra)
  {
    $msg = array(
      'status' => 0,
      'message' => $pesan,
      'data' => $data_ekstra,
    );
    $this->response($msg, "200");
  }

  private function _res_sukses($pesan, $data_ekstra, $hasil)
  {
    $data_ekstra['bni_response'] = $hasil['decrypted'];
    $msg = array(
      'status' => 1,
      'message' => $pesan,
      'data' => $data_ekstra,
    );
    $this->response($msg, "200");
  }

  // ================= CREATE BILLING =================
  public function index_post()
  {
    $cfg = $this->_bni_config();
    if ($cfg['client_id'] == '' || $cfg['secret_key'] == '' || $cfg['prefix'] == '' || $cfg['url'] == '') {
      $this->_config_gagal($cfg);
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

    // billing_type dok 3.0.9 Appendix A:
    //   o = open payment, c = fixed, i = partial/installment,
    //   m = minimum, n = open minimum, x = open maximum
    $billing_type = $this->post('billing_type');
    if (empty($billing_type)) $billing_type = 'c';
    if (!in_array($billing_type, array('o', 'c', 'i', 'm', 'n', 'x'))) {
      $this->_res_gagal('billing_type tidak valid. Nilai yang boleh: o (open), c (fixed), i (partial), m (minimum), n (open minimum), x (open maximum)', array('billing_type' => $billing_type));
    }

    $total = (float)$this->post('nominal');
    if (empty($total)) $total = 50000;
    // dok 3.0.9 Appendix B: open payment wajib trx_amount = 0, selain itu error 011
    if ($billing_type == 'o') $total = 0;
    $nama = $this->post('nama');
    if (empty($nama)) $nama = "Test Sandbox JACOS";
    $email = $this->post('email');
    if (empty($email)) $email = "sandbox@jacos.id";
    $masa_aktif_jam = (int)$this->post('masa_aktif_jam');
    if ($masa_aktif_jam < 1) $masa_aktif_jam = 24;

    // Param override untuk uji coba error (abnormal UAT):
    //   trx_id   = pakai trx_id lama  -> uji 105 Duplicate Billing ID
    //   va_number= pakai VA custom    -> uji 006 Invalid VA Number (format salah)
    //                                    atau 102 VA Number is in use (VA billing aktif lain)
    //   omit     = daftar field yang dibuang dari payload (dipisah koma)
    //                                    -> uji 001 Incomplete/invalid Parameter(s)
    $no_transaksi = $this->post('trx_id');
    if (empty($no_transaksi)) $no_transaksi = "SANDBOX-".date("YmdHis")."-".rand(100, 999);
    $va_override = $this->post('va_number');
    if (!empty($va_override)) {
      $va_number = $va_override;
    } else {
      // VA 16 digit (dok BNI VA Credit 3.0.9): prefix(3) + client_id(5) + free digit(8)
      $free_digit = date("mdHis").sprintf("%02d", rand(0, 99));
      $va_number = substr($cfg['prefix'].$cfg['client_id'].str_pad($free_digit, 16 - strlen($cfg['prefix'].$cfg['client_id']), "0", STR_PAD_LEFT), 0, 16);
    }

    $date_va = $masa_aktif_jam * 3600;
    $data_asli = array(
      'type' => "createbilling",
      'client_id' => $cfg['client_id'],
      'trx_id' => $no_transaksi,
      'trx_amount' => $total,
      'billing_type' => $billing_type,
      'datetime_expired' => date('c', time() + $date_va),
      'virtual_account' => $va_number,
      'customer_name' => $nama,
      'customer_email' => $email,
    );
    // uji 001: buang field mandatory dari payload
    $omit = $this->post('omit');
    if (!empty($omit)) {
      $omit_list = explode(",", $omit);
      foreach ($omit_list as $field) {
        $field = trim($field);
        if ($field != '' && array_key_exists($field, $data_asli)) unset($data_asli[$field]);
      }
    }

    $hasil = $this->_bni_call($cfg, $data_asli);

    if ($hasil['raw'] === '') {
      $this->_res_gagal('Koneksi ke BNI sandbox gagal pada level curl (belum sampai ke bank)', array(
        'environment' => ENVIRONMENT,
        'url' => $cfg['url'],
        'client_id' => $cfg['client_id'],
        'prefix' => $cfg['prefix'],
        'server_ip' => $server_ip,
        'curl_errno' => $hasil['errno'],
        'curl_error' => $hasil['error'],
        'bni_raw' => '',
        'bni_response' => array(),
      ));
    }

    if (empty($hasil['json']['status']) || $hasil['json']['status'] !== '000') {
      // kirim SEMUA info agar kegagalan sandbox mudah dilihat
      $this->_res_gagal('Pembuatan VA sandbox gagal (lihat data.bni_raw untuk response bank)', array(
        'environment' => ENVIRONMENT,
        'url' => $cfg['url'],
        'client_id' => $cfg['client_id'],
        'prefix' => $cfg['prefix'],
        'server_ip' => $server_ip,
        'trx_id' => $no_transaksi,
        'va_number' => $va_number,
        'billing_type' => $billing_type,
        'trx_amount' => $total,
        'curl_errno' => $hasil['errno'],
        'curl_error' => $hasil['error'],
        'bni_raw' => $hasil['raw'],
        'bni_response' => $hasil['json'],
      ));
    }

    $data_response = json_decode($hasil['decrypted'], true);
    if (!is_array($data_response)) $data_response = array();
    $trx_final = isset($data_response['trx_id']) ? $data_response['trx_id'] : $no_transaksi;

    // inquiry langsung setelah create supaya response memuat detail billing lengkap dari bank
    // (va_status, billing_type, datetime_expired, payment_amount, dst — relevan untuk uji open/fixed)
    $detail = array();
    $inq = $this->_bni_call($cfg, array(
      'type' => "inquirybilling",
      'client_id' => $cfg['client_id'],
      'trx_id' => $trx_final,
    ));
    if (isset($inq['json']['status']) && $inq['json']['status'] === '000') {
      $detail = json_decode($inq['decrypted'], true);
      if (!is_array($detail)) $detail = array();
    }

    $this->_res_sukses('Tagihan sandbox berhasil dibuat (BNI eCollection dev)', array(
      'environment' => ENVIRONMENT,
      'url' => $cfg['url'],
      'client_id' => $cfg['client_id'],
      'prefix' => $cfg['prefix'],
      'server_ip' => $server_ip,
      'virtual_account' => isset($data_response['virtual_account']) ? $data_response['virtual_account'] : $va_number,
      'trx_id' => $trx_final,
      'billing_type' => $billing_type,
      'trx_amount' => $total,
      'expired_datetime' => date("Y-m-d H:i:s", time() + $date_va),
      'customer_name' => $nama,
      'customer_email' => $email,
      'detail' => $detail,
    ), $hasil);
  }

  // ================= INQUIRY BILLING =================
  // Param: trx_id (wajib). Normal = trx_id aktif; abnormal = trx_id tidak ada (response 101).
  public function inquiry_post()
  {
    $cfg = $this->_bni_config();
    if ($cfg['client_id'] == '' || $cfg['secret_key'] == '' || $cfg['prefix'] == '' || $cfg['url'] == '') {
      $this->_config_gagal($cfg);
    }
    $trx_id = $this->post('trx_id');
    if (empty($trx_id)) {
      $this->_res_gagal('Parameter trx_id wajib diisi (invoice/billing id yang dibuat lewat createbilling)', array());
    }

    $data_asli = array(
      'type' => "inquirybilling",
      'client_id' => $cfg['client_id'],
      'trx_id' => $trx_id,
    );
    $hasil = $this->_bni_call($cfg, $data_asli);

    if ($hasil['raw'] === '') {
      $this->_res_gagal('Koneksi ke BNI sandbox gagal pada level curl (belum sampai ke bank)', array(
        'url' => $cfg['url'],
        'client_id' => $cfg['client_id'],
        'trx_id' => $trx_id,
        'curl_errno' => $hasil['errno'],
        'curl_error' => $hasil['error'],
        'bni_raw' => '',
        'bni_response' => array(),
      ));
    }
    if (empty($hasil['json']['status']) || $hasil['json']['status'] !== '000') {
      $this->_res_gagal('Inquiry billing gagal (lihat data.bni_raw untuk response bank)', array(
        'url' => $cfg['url'],
        'client_id' => $cfg['client_id'],
        'trx_id' => $trx_id,
        'curl_errno' => $hasil['errno'],
        'curl_error' => $hasil['error'],
        'bni_raw' => $hasil['raw'],
        'bni_response' => $hasil['json'],
      ));
    }

    $data_response = json_decode($hasil['decrypted'], true);
    if (!is_array($data_response)) $data_response = array();
    $this->_res_sukses('Inquiry billing berhasil (BNI eCollection dev)', array(
      'url' => $cfg['url'],
      'client_id' => $cfg['client_id'],
      'trx_id' => $trx_id,
      'detail' => $data_response,
    ), $hasil);
  }

  // ================= UPDATE BILLING =================
  // Dok 3.0.9 §2.3: updatebilling menimpa field yang TIDAK dikirim dengan string kosong,
  // maka endpoint ini inquiry dulu untuk mengambil nilai eksisting, baru override param yang dikirim.
  // trx_id, billing_type, virtual_account tidak boleh berubah (diambil dari hasil inquiry).
  //
  // Param:
  //   trx_id          (wajib) billing id yang mau diupdate; tidak dikenal -> response 101 dari bank
  //   nominal         amount baru (uji update amount; di billing yang sudah dibayar dengan
  //                   nominal < total terbayar -> response 107 dari bank)
  //   masa_aktif_jam  masa aktif baru dihitung dari sekarang (uji update expired date); kalau kosong,
  //                   expired lama dipertahankan
  //   nama / email / description  opsional, override nilai lama
  public function update_post()
  {
    $cfg = $this->_bni_config();
    if ($cfg['client_id'] == '' || $cfg['secret_key'] == '' || $cfg['prefix'] == '' || $cfg['url'] == '') {
      $this->_config_gagal($cfg);
    }
    $trx_id = $this->post('trx_id');
    if (empty($trx_id)) {
      $this->_res_gagal('Parameter trx_id wajib diisi (invoice/billing id yang dibuat lewat createbilling)', array());
    }

    // 1) inquiry dulu: ambil nilai eksisting
    $inq_data = array(
      'type' => "inquirybilling",
      'client_id' => $cfg['client_id'],
      'trx_id' => $trx_id,
    );
    $inq = $this->_bni_call($cfg, $inq_data);
    if ($inq['raw'] === '') {
      $this->_res_gagal('Koneksi ke BNI sandbox gagal pada level curl (belum sampai ke bank) saat inquiry awal', array(
        'url' => $cfg['url'],
        'client_id' => $cfg['client_id'],
        'trx_id' => $trx_id,
        'curl_errno' => $inq['errno'],
        'curl_error' => $inq['error'],
        'bni_raw' => '',
        'bni_response' => array(),
      ));
    }
    if (empty($inq['json']['status']) || $inq['json']['status'] !== '000') {
      // termasuk uji 101 Billing not found: trx_id tidak dikenal ditolak di sini
      $this->_res_gagal('Billing tidak bisa diupdate karena inquiry awal gagal (lihat data.bni_raw)', array(
        'url' => $cfg['url'],
        'client_id' => $cfg['client_id'],
        'trx_id' => $trx_id,
        'curl_errno' => $inq['errno'],
        'curl_error' => $inq['error'],
        'bni_raw' => $inq['raw'],
        'bni_response' => $inq['json'],
      ));
    }
    $existing = json_decode($inq['decrypted'], true);
    if (!is_array($existing)) $existing = array();

    // 2) nilai baru = nilai eksisting, kecuali di-override param
    $total = (float)$this->post('nominal');
    if (empty($total)) $total = (float)$existing['trx_amount'];
    $nama = $this->post('nama');
    if (empty($nama)) $nama = isset($existing['customer_name']) ? $existing['customer_name'] : "";
    $email = $this->post('email');
    if (empty($email)) $email = isset($existing['customer_email']) ? $existing['customer_email'] : "";
    $masa_aktif_jam = (int)$this->post('masa_aktif_jam');
    if ($masa_aktif_jam >= 1) {
      $datetime_expired = date('c', time() + ($masa_aktif_jam * 3600));
    } else {
      $datetime_expired = isset($existing['datetime_expired_iso8601']) ? $existing['datetime_expired_iso8601'] : "";
    }

    $data_asli = array(
      'type' => "updatebilling",
      'client_id' => $cfg['client_id'],
      'trx_id' => $trx_id,
      'trx_amount' => $total,
      'billing_type' => isset($existing['billing_type']) ? $existing['billing_type'] : 'c',
      'customer_name' => $nama,
      'customer_email' => $email,
      'virtual_account' => isset($existing['virtual_account']) ? $existing['virtual_account'] : '',
      'datetime_expired' => $datetime_expired,
    );
    $description = $this->post('description');
    if (!empty($description)) $data_asli['description'] = $description;

    // 3) kirim updatebilling
    $hasil = $this->_bni_call($cfg, $data_asli);

    if ($hasil['raw'] === '') {
      $this->_res_gagal('Koneksi ke BNI sandbox gagal pada level curl (belum sampai ke bank)', array(
        'url' => $cfg['url'],
        'client_id' => $cfg['client_id'],
        'trx_id' => $trx_id,
        'curl_errno' => $hasil['errno'],
        'curl_error' => $hasil['error'],
        'bni_raw' => '',
        'bni_response' => array(),
      ));
    }
    if (empty($hasil['json']['status']) || $hasil['json']['status'] !== '000') {
      // termasuk 107 Amount can not be changed bila amount baru < total terbayar
      $this->_res_gagal('Update billing gagal (lihat data.bni_raw untuk response bank)', array(
        'url' => $cfg['url'],
        'client_id' => $cfg['client_id'],
        'trx_id' => $trx_id,
        'va_number' => $data_asli['virtual_account'],
        'billing_type' => $data_asli['billing_type'],
        'trx_amount' => $total,
        'datetime_expired' => $datetime_expired,
        'curl_errno' => $hasil['errno'],
        'curl_error' => $hasil['error'],
        'bni_raw' => $hasil['raw'],
        'bni_response' => $hasil['json'],
      ));
    }

    $data_response = json_decode($hasil['decrypted'], true);
    if (!is_array($data_response)) $data_response = array();
    $this->_res_sukses('Update billing berhasil (BNI eCollection dev)', array(
      'url' => $cfg['url'],
      'client_id' => $cfg['client_id'],
      'trx_id' => $trx_id,
      'va_number' => $data_asli['virtual_account'],
      'billing_type' => $data_asli['billing_type'],
      'trx_amount' => $total,
      'datetime_expired' => $datetime_expired,
      'customer_name' => $nama,
      'customer_email' => $email,
      'detail' => $existing,
    ), $hasil);
  }

  public function index_get()
  {
    $this->index_post();
  }

  public function inquiry_get()
  {
    $this->inquiry_post();
  }

  public function update_get()
  {
    $this->update_post();
  }
}
