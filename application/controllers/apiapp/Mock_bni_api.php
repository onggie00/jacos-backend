<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header('Access-Control-Request-Headers: origin, x-requested-with');
date_default_timezone_set('Asia/Jakarta');

defined('BASEPATH') OR exit('No direct script access allowed');

// MOCK BNI eCollection (UAT) — meniru API BNI VA Credit 3.0.9 untuk uji Bruno TC-01..TC-22
// TANPA menembak server BNI asli. Upload ke server jadi:
//   POST https://admin.jacos.sch.id/apiapp/mock_bni_api       (API create/update/inquiry)
//   POST https://admin.jacos.sch.id/apiapp/mock_bni_api/pay   (simulasi pembayaran + callback)
// Proteksi: header x-api-key wajib = MOCK_API_KEY. HAPUS file ini + tabel mock_bni_billing
// setelah UAT selesai (pembayaran palsu lewat callback bisa masuk DB asli).
// ponytail: state pakai 1 tabel datar, validasi/error diset hanya kode yang dipakai TC-01..22.
class Mock_bni_api extends MY_Controller
{
  // samakan dengan env var mock_api_key di Bruno
  const MOCK_API_KEY = 'JACOS-UAT-MOCK-2026';

  private $client_id = '';
  private $secret_key = '';
  private $prefix = '';

  function __construct()
  {
    parent::__construct();
  }

  private function _cfg()
  {
    $get = $this->mymodel->getall("pengaturan_akun");
    foreach ($get as $value) {
      if ($value->name_setting == "bni_client_id") $this->client_id = $value->value;
      if ($value->name_setting == "bni_secret_key") $this->secret_key = $value->value;
      if ($value->name_setting == "bni_prefix") $this->prefix = $value->value;
    }
  }

  private function _cek_key()
  {
    $headers = array();
    foreach (getallheaders() as $name => $value) $headers[strtolower($name)] = $value;
    if (!isset($headers['x-api-key']) || $headers['x-api-key'] !== self::MOCK_API_KEY) {
      http_response_code(403); // API key salah/bolong = forbidden, bukan error API
      echo '{"status":"999","message":"header x-api-key wajib (mock BNI UAT)"}';
      exit;
    }
  }

  private function _out($status, $data = array())
  {
    $resp = array('status' => $status);
    if ($status === '000') {
      $this->load->library('BniEnc');
      $resp['data'] = BniEnc::encrypt($data, $this->client_id, $this->secret_key);
    }
    echo json_encode($resp);
    exit;
  }

  // sukses + data mentah (untuk /pay)
  private function _out_raw($data)
  {
    echo json_encode($data);
    exit;
  }

  // ================= API (createbilling / updatebilling / inquirybilling) =================
  public function index()
  {
    $this->_cek_key();
    $this->_cfg();
    $this->load->library('BniEnc');

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input) || !isset($input['client_id'], $input['data'])) {
      $this->_out('001');
    }
    if ($input['client_id'] !== $this->client_id) $this->_out('002');

    $p = BniEnc::decrypt($input['data'], $input['client_id'], $this->secret_key);
    if (!$p || !isset($p['client_id'], $p['type'])) $this->_out('001');
    if ($p['client_id'] !== $this->client_id) $this->_out('002');

    $p = array_map('trim', $p);
    switch ($p['type']) {
      case 'createbilling':  $this->_create($p); break;
      case 'updatebilling':  $this->_update($p); break;
      case 'inquirybilling': $this->_inquiry($p); break;
      default: $this->_out('001');
    }
  }

  private function _get_trx($trx_id)
  {
    return $this->mymodel->getbywhere("mock_bni_billing", "trx_id", $this->db->escape_str($trx_id), "row");
  }

  private function _get_va($va)
  {
    return $this->mymodel->withquery(
      "select * from mock_bni_billing where virtual_account = '" . $this->db->escape_str($va) . "' order by id desc limit 1", "row");
  }

  // ---- createbilling ----
  // urutan cek sesuai dok BNI: 001 param/VA aneh -> 002 client -> 006 format VA -> 102 VA in use -> 105 duplicate
  private function _create($p)
  {
    $wajib = array('trx_id', 'trx_amount', 'billing_type', 'virtual_account',
      'datetime_expired', 'description', 'customer_name', 'customer_email', 'customer_phone');
    foreach ($wajib as $f) {
      if (!isset($p[$f]) || $p[$f] === '') $this->_out('001');
    }

    // VA karakter aneh (TC-08 '%&%$') = parameter invalid, bukan VA salah format
    if (!ctype_digit($p['virtual_account'])) $this->_out('001');
    if (!in_array($p['billing_type'], array('o', 'c', 'i', 'm', 'n', 'x'), true)) $this->_out('001');
    if (!is_numeric($p['trx_amount']) || $p['trx_amount'] < 0) $this->_out('001');
    // open payment wajib 0
    if ($p['billing_type'] === 'o' && (int) $p['trx_amount'] !== 0) $this->_out('001');
    // c/m/i/x wajib >= 1000 (dok BNI)
    if (in_array($p['billing_type'], array('c', 'i', 'm', 'x'), true) && (int) $p['trx_amount'] < 1000) $this->_out('001');

    $ts = date_create_from_format('Y-m-d\TH:i:sP', $p['datetime_expired']);
    if (!$ts) $this->_out('001'); // datetime_expired bukan ISO8601

    // format VA: digits + panjang = prefix + client_id + 8 (TC-07: 13 digit -> 006)
    $panjang_va = strlen($this->prefix) + strlen($this->client_id) + 8;
    if (strlen($p['virtual_account']) !== $panjang_va || substr($p['virtual_account'], 0, strlen($this->prefix)) !== $this->prefix) {
      $this->_out('006');
    }

    // tanggal kedaluwarsa lampau -> VA langsung inactive (TC-11)
    $va_status = ($ts->getTimestamp() <= time()) ? 'inactive' : 'active';

    // VA dipakai billing aktif lain (TC-10)
    $sama_va = $this->_get_va($p['virtual_account']);
    if ($sama_va && $sama_va->trx_id !== $p['trx_id'] && $sama_va->va_status === 'active') $this->_out('102');

    if ($this->_get_trx($p['trx_id'])) $this->_out('105'); // TC-09

    $now = date('Y-m-d H:i:s');
    $this->mymodel->insertid("mock_bni_billing", array(
      'client_id' => $p['client_id'],
      'type' => $p['type'],
      'trx_id' => $p['trx_id'],
      'virtual_account' => $p['virtual_account'],
      'trx_amount' => (int) $p['trx_amount'],
      'cumulative_payment_amount' => 0,
      'billing_type' => $p['billing_type'],
      'datetime_expired' => $p['datetime_expired'],
      'description' => $p['description'],
      'customer_name' => $p['customer_name'],
      'customer_email' => $p['customer_email'],
      'customer_phone' => $p['customer_phone'],
      'va_status' => $va_status,
      'created_at' => $now,
      'updated_at' => $now,
    ));
    $p['va_status'] = $va_status; // ikut disertakan di response create (mock)
    $this->_out('000', $p);
  }

  // ---- updatebilling ----
  // urutan cek: 001 -> 101 tidak ada -> 103 expired/terbayar -> 107 amount < terbayar (TC-16)
  private function _update($p)
  {
    foreach (array('trx_id', 'virtual_account') as $f) {
      if (!isset($p[$f]) || $p[$f] === '') $this->_out('001');
    }
    $ada = false;
    foreach (array('trx_amount', 'datetime_expired', 'description', 'customer_name', 'customer_email', 'customer_phone') as $f) {
      if (isset($p[$f]) && $p[$f] !== '') $ada = true;
    }
    if (!$ada) $this->_out('001');
    if (isset($p['trx_amount']) && (!is_numeric($p['trx_amount']) || $p['trx_amount'] < 0)) $this->_out('001');

    $bill = $this->_get_trx($p['trx_id']);
    if (!$bill) $this->_out('101'); // TC-13
    if ($bill->virtual_account !== $p['virtual_account']) $this->_out('101');
    if ($bill->va_status !== 'active') $this->_out('103'); // TC-14 (expired), TC-15 (lunas)

    $paid = (int) $bill->cumulative_payment_amount;
    if ($paid > 0 && isset($p['trx_amount']) && (int) $p['trx_amount'] < $paid) {
      $this->_out('107'); // TC-16
    }

    $upd = array('updated_at' => date('Y-m-d H:i:s'));
    if (isset($p['trx_amount'])) $upd['trx_amount'] = (int) $p['trx_amount'];
    if (isset($p['description'])) $upd['description'] = $p['description'];
    if (isset($p['customer_name'])) $upd['customer_name'] = $p['customer_name'];
    if (isset($p['customer_email'])) $upd['customer_email'] = $p['customer_email'];
    if (isset($p['customer_phone'])) $upd['customer_phone'] = $p['customer_phone'];

    $va_status = $bill->va_status;
    if (isset($p['datetime_expired'])) {
      $ts = date_create_from_format('Y-m-d\TH:i:sP', $p['datetime_expired']);
      if (!$ts) $this->_out('001');
      $upd['datetime_expired'] = $p['datetime_expired'];
      // tanggal kedaluwarsa lampau -> VA inactive (TC-11)
      if ($ts->getTimestamp() <= time()) {
        $va_status = 'inactive';
        $upd['va_status'] = 'inactive';
      }
    }
    $this->mymodel->update("mock_bni_billing", $upd, "id", $bill->id);

    $p['va_status'] = $va_status;
    if (isset($upd['trx_amount'])) $p['trx_amount'] = $upd['trx_amount'];
    if (isset($upd['datetime_expired'])) $p['datetime_expired'] = $upd['datetime_expired'];
    $this->_out('000', $p);
  }

  // ---- inquirybilling ----
  private function _inquiry($p)
  {
    foreach (array('trx_id', 'virtual_account') as $f) {
      if (!isset($p[$f]) || $p[$f] === '') $this->_out('001');
    }
    $bill = $this->_get_trx($p['trx_id']);
    if (!$bill || $bill->virtual_account !== $p['virtual_account']) $this->_out('101'); // TC-18

    $this->_out('000', array(
      'virtual_account' => $bill->virtual_account,
      'trx_id' => $bill->trx_id,
      'trx_amount' => (int) $bill->trx_amount,
      'cumulative_payment_amount' => (int) $bill->cumulative_payment_amount,
      'billing_type' => $bill->billing_type,
      'datetime_expired' => $bill->datetime_expired,
      'va_status' => $bill->va_status,
      'description' => $bill->description,
      'customer_name' => $bill->customer_name,
      'customer_email' => $bill->customer_email,
      'customer_phone' => $bill->customer_phone,
    ));
  }

  // ============ simulasi pembayaran (gantikan portal simulator BNI saat mode MOCK) ============
  // POST /apiapp/mock_bni_api/pay  body: {va_number, amount?, callback?}
  //   amount   : opsional, default = trx_amount (wajib diisi utk billing_type o/n/x)
  //   callback : "0" = bayar TANPA kirim callback ke Jacos (TC-22), default kirim
  public function pay()
  {
    $this->_cek_key();
    $this->_cfg();
    $in = json_decode(file_get_contents('php://input'), true);
    if (!is_array($in) || empty($in['va_number'])) {
      $this->_out_raw(array('status' => '001', 'message' => 'va_number wajib'));
    }
    $bill = $this->_get_va($in['va_number']);
    if (!$bill) {
      $this->_out_raw(array('status' => '101', 'message' => 'billing tidak ditemukan'));
    }

    $amount = isset($in['amount']) && $in['amount'] !== '' ? (int) $in['amount'] : (int) $bill->trx_amount;
    if ($amount <= 0) {
      $this->_out_raw(array('status' => '001', 'message' => 'amount wajib untuk billing open/flexible'));
    }
    // c/m fixed: portal BNI hanya terima nominal penuh
    if (in_array($bill->billing_type, array('c', 'm'), true) && $amount !== (int) $bill->trx_amount) {
      $this->_out_raw(array('status' => '001', 'message' => 'billing ' . $bill->billing_type . ' harus dibayar penuh ' . $bill->trx_amount));
    }
    if ((int) $bill->cumulative_payment_amount + $amount > (int) $bill->trx_amount
      && in_array($bill->billing_type, array('c', 'i', 'm'), true)) {
      $this->_out_raw(array('status' => '001', 'message' => 'total bayar melebihi tagihan'));
    }

    $paid = (int) $bill->cumulative_payment_amount + $amount;
    $upd = array(
      'cumulative_payment_amount' => $paid,
      'updated_at' => date('Y-m-d H:i:s'),
    );
    // c/m/i lunas -> paid; x/n/o tetap active (open billing)
    if (in_array($bill->billing_type, array('c', 'i', 'm'), true) && $paid >= (int) $bill->trx_amount) {
      $upd['va_status'] = 'paid';
    }
    $this->mymodel->update("mock_bni_billing", $upd, "id", $bill->id);

    $hasil = array(
      'status' => '000',
      'message' => 'pembayaran tercatat di mock',
      'trx_id' => $bill->trx_id,
      'virtual_account' => $bill->virtual_account,
      'paid_amount' => $paid,
      'va_status' => isset($upd['va_status']) ? $upd['va_status'] : $bill->va_status,
    );

    if (isset($in['callback']) && $in['callback'] === '0') {
      $hasil['callback'] = 'tidak dikirim (callback=0)';
      $this->_out_raw($hasil);
    }

    // callback terenkripsi ke Jacos, persis format BNI (Payment_notification)
    $this->load->library('BniEnc');
    $payload = array(
      'trx_id' => $bill->trx_id,
      'virtual_account' => $bill->virtual_account,
      'customer_name' => $bill->customer_name,
      'customer_email' => $bill->customer_email,
      'customer_phone' => $bill->customer_phone,
      'trx_amount' => (int) $bill->trx_amount,
      'payment_amount' => $amount,
      'cumulative_payment_amount' => $paid,
      'currency_code' => 'IDR',
      'payment_ntb' => bin2hex(random_bytes(16)),
      'transaction_datetime' => date('Y-m-d\TH:i:sP'),
      'va_status' => isset($upd['va_status']) ? $upd['va_status'] : $bill->va_status,
    );
    $body = array(
      'client_id' => $this->client_id,
      'data' => BniEnc::encrypt($payload, $this->client_id, $this->secret_key),
    );

    $url = site_url('apiapp/payment_notification');
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $cb_resp = curl_exec($ch);
    $cb_err = curl_error($ch);
    curl_close($ch);
    $hasil['callback_url'] = $url;
    $hasil['callback'] = ($cb_resp === false) ? 'curl gagal: ' . $cb_err : $cb_resp;
    $this->_out_raw($hasil);
  }
}
