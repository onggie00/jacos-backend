<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
date_default_timezone_set('Asia/Jakarta');

defined('BASEPATH') OR exit('No direct script access allowed');

// BNI UAT BRIDGE — proxy ke API BNI eCollection asli agar request keluar dari IP
// server (yang di-whitelist BNI), bukan IP laptop tester.
//   POST https://admin.jacos.sch.id/apiapp/bni_uat_bridge
// Semua tipe API (createbilling/updatebilling/inquirybilling/dll) lewat endpoint ini
// saja: BNI membedakan tipe lewat field "type" di dalam payload terenkripsi.
// Bruno (env "BNI UAT") → bridge ini → BNI asli → response diteruskan balik apa adanya.
// Proteksi: header x-api-key sama dgn mock. HAPUS setelah UAT selesai.
// ponytail: pure proxy — tidak decrypt, tidak simpan DB; Bruno yang decrypt response.
class Bni_uat_bridge extends MY_Controller
{
  const MOCK_API_KEY = 'JACOS-UAT-MOCK-2026'; // sama dgn env mock_api_key di Bruno

  // ponytail: URL BNI hardcode; pindah ke pengaturan_akun kalau URL berubah lagi
  const BNI_URL = 'https://apibeta.bni-ecollection.com/';

  function __construct()
  {
    parent::__construct();
  }

  private function _cek_key()
  {
    $headers = array();
    foreach (getallheaders() as $name => $value) $headers[strtolower($name)] = $value;
    if (!isset($headers['x-api-key']) || $headers['x-api-key'] !== self::MOCK_API_KEY) {
      http_response_code(403);
      echo '{"status":"999","message":"header x-api-key wajib (BNI UAT bridge)"}';
      exit;
    }
  }

  public function index()
  {
    $this->_cek_key();

    $body = file_get_contents('php://input');
    $in = json_decode($body, true);
    if (!is_array($in) || !isset($in['client_id'], $in['data'])) {
      echo '{"status":"001","message":"payload wajib berisi client_id + data (terenkripsi)"}';
      exit;
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, self::BNI_URL);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    $resp = curl_exec($ch);
    $err = curl_error($ch);
    $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($resp === false) {
      echo json_encode(array('status' => '999', 'message' => 'gagal tembak BNI: ' . $err));
      exit;
    }

    header('Content-Type: application/json');
    http_response_code($http);
    echo $resp; // response BNI asli, diteruskan apa adanya (Bruno yang decrypt)
  }
}
