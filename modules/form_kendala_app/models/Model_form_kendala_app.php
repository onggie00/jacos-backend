<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Form Kendala JACOS Hub
 *
 * Menyimpan laporan kendala dari pengguna aplikasi JACOS Hub
 * (form publik tanpa login, endpoint Play Store).
 *
 * Tabel: form_kendala_app
 */
class Model_form_kendala_app extends CI_Model
{
    public $table_name = 'form_kendala_app';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Simpan laporan kendala baru.
     *
     * @param array $data
     * @return int id insert
     */
    public function store($data)
    {
        $this->db->insert($this->table_name, $data);

        return $this->db->insert_id();
    }

    /**
     * Cek jumlah laporan pada IP yang sama dalam 1 jam terakhir
     * (pencegahan spam sederhana).
     *
     * @param string $ip
     * @param int    $menit
     * @return int
     */
    public function count_recent_by_ip($ip, $menit = 60)
    {
        $this->db->where('ip_address', $ip);
        $this->db->where('created_at >=', date('Y-m-d H:i:s', time() - ($menit * 60)));

        return $this->db->count_all_results($this->table_name);
    }
}
