<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header('Access-Control-Request-Headers: origin, x-requested-with');
date_default_timezone_set('Asia/Jakarta');

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * List bank pilihan pembayaran (tabel bank).
 * Bank dengan konfigurasi VA kosong di pengaturan_akun disembunyikan
 * (bank_get_aktif()). Dipakai app SPP + web PSB utk pilihan bank user.
 *
 * GET/POST apiapp/spp/get_bank
 * Return: {status, message, data: [{id_bank, nama_bank, kode_bank, img_bank, warna_bank}]}
 *         img_bank = URL absolut logo; warna_bank NULL = default JACOS (#2E3192).
 */
class Get_bank extends REST_Controller
{
    function __construct()
    {
        parent::__construct();
    }

    public function index_get()
    {
        $this->index_post();
    }

    public function index_post()
    {
        $banks = bank_get_aktif();
        $data = array();
        foreach ($banks as $b) {
            $data[] = array(
                'id_bank'    => (int) $b->id_bank,
                'nama_bank'  => $b->nama_bank,
                'kode_bank'  => $b->kode_bank,
                'img_bank'   => bank_logo_url($b->nama_bank),
                'warna_bank' => !empty($b->warna_bank) ? $b->warna_bank : '#2E3192',
            );
        }

        if (!empty($data)) {
            $msg = array('status' => 1, 'message' => 'Berhasil ambil data', 'data' => $data);
        } else {
            $msg = array('status' => 0, 'message' => 'Tidak ada bank tersedia', 'data' => array());
        }
        $this->response($msg, '200');
    }
}
