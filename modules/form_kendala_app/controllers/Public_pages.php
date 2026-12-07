<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Form Kendala JACOS Hub — endpoint publik (tanpa login).
 *
 * Port dari labschool modules/form_kendala_app (rebrand JACOS).
 * Ditautkan dari Play Store, halaman privacy policy, dan app mobile JACOS.
 *
 * Route (application/config/routes.php):
 *   form-kendala-jacos-hub        -> form_kendala_app/public_pages/form_kendala
 *   form-kendala-jacos-hub/submit -> form_kendala_app/public_pages/submit
 *   mobile_app/kendala/submit     -> form_kendala_app/public_pages/submit (endpoint app mobile)
 */
class Public_pages extends MX_Controller
{
    /** @var int batas upload screenshot (KB) */
    public $max_upload_kb = 2048;

    /** @var string path folder upload (relatif terhadap root aplikasi) */
    public $upload_path = './uploads/form_kendala/';

    /** @var int rentang anti-spam (menit) */
    public $spam_window_menit = 60;

    public function __construct()
    {
        parent::__construct();

        $this->load->model('form_kendala_app/model_form_kendala_app');
    }

    /**
     * Halaman Privacy Policy (statis).
     */
    public function privacy_policy()
    {
        $data = array(
            'page_title' => 'Kebijakan Privasi',
            'meta_desc'  => 'Kebijakan privasi aplikasi Labscib App oleh Yayasan Labschool Cibubur.',
        );

        $this->load->view('public/privacy_policy', $data);
    }

    /**
     * Halaman form kendala.
     */
    public function form_kendala()
    {
        $data = array(
            'page_title'  => 'Form Kendala JACOS Hub',
            'meta_desc'   => 'Laporkan kendala yang Anda temukan pada layanan digital JACOS.',
            'peran_list'  => $this->_peran_list(),
            'jenis_list'  => $this->_jenis_list(),
            'form_errors' => array(),
            'old'         => array(),
        );

        $this->load->view('public/form_kendala', $data);
    }

    /**
     * Simpan laporan kendala.
     * POST (form-urlencoded / multipart) -> JSON.
     */
    public function submit()
    {
        header('Content-Type: application/json');

        $peran_list = $this->_peran_list();
        $jenis_list = $this->_jenis_list();

        $nama   = trim((string) $this->input->post('nama', true));
        $email  = trim((string) $this->input->post('email', true));
        $no_hp  = trim((string) $this->input->post('no_hp', true));
        $peran  = trim((string) $this->input->post('peran', true));
        $jenis  = trim((string) $this->input->post('jenis_kendala', true));
        $modul  = trim((string) $this->input->post('modul', true));
        $desk   = trim((string) $this->input->post('deskripsi', true));
        $versi  = trim((string) $this->input->post('versi_app', true));

        $errors = array();

        if ($nama === '' || mb_strlen($nama) > 100) {
            $errors['nama'] = 'Nama wajib diisi (maksimal 100 karakter).';
        }
        if ($email === '' && $no_hp === '') {
            $errors['kontak'] = 'Isi minimal satu: email atau nomor HP.';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        }
        if (!in_array($peran, $peran_list, true)) {
            $errors['peran'] = 'Peran tidak valid.';
        }
        if (!in_array($jenis, $jenis_list, true)) {
            $errors['jenis_kendala'] = 'Jenis kendala tidak valid.';
        }
        if (mb_strlen($desk) < 10) {
            $errors['deskripsi'] = 'Deskripsi kendala minimal 10 karakter.';
        }
        if (mb_strlen($desk) > 2000) {
            $errors['deskripsi'] = 'Deskripsi maksimal 2000 karakter.';
        }
        if (mb_strlen($modul) > 100) {
            $errors['modul'] = 'Nama modul/fitur maksimal 100 karakter.';
        }
        if (mb_strlen($versi) > 30) {
            $errors['versi_app'] = 'Versi aplikasi maksimal 30 karakter.';
        }

        // Anti-spam: max 3 laporan per IP per jam
        $ip = $this->input->ip_address();
        if (empty($errors)) {
            $recent = $this->model_form_kendala_app->count_recent_by_ip($ip, $this->spam_window_menit);
            if ($recent >= 3) {
                $errors['spam'] = 'Terlalu banyak laporan dari perangkat ini. Silakan coba lagi nanti.';
            }
        }

        // Upload screenshot (opsional)
        $screenshot = '';
        if (empty($errors) && !empty($_FILES['screenshot']['name'])) {
            $upload = $this->_upload_screenshot();
            if ($upload['error'] !== '') {
                $errors['screenshot'] = $upload['error'];
            } else {
                $screenshot = $upload['file'];
            }
        }

        if (!empty($errors)) {
            echo json_encode(array(
                'status'  => 0,
                'message' => 'Periksa kembali isian Anda.',
                'errors'  => $errors,
            ));
            return;
        }

        $data = array(
            'nama'          => $nama,
            'email'         => ($email === '') ? null : $email,
            'no_hp'         => ($no_hp === '') ? null : $no_hp,
            'peran'         => $peran,
            'jenis_kendala' => $jenis,
            'modul'         => ($modul === '') ? null : $modul,
            'deskripsi'     => $desk,
            'screenshot'    => ($screenshot === '') ? null : $screenshot,
            'versi_app'     => ($versi === '') ? null : $versi,
            'ip_address'    => $ip,
            'status'        => 'baru',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        );

        $this->model_form_kendala_app->store($data);

        echo json_encode(array(
            'status'  => 1,
            'message' => 'Terima kasih! Laporan Anda sudah kami terima dan akan ditindaklanjuti oleh tim IT JACOS.',
        ));
    }

    /**
     * Upload screenshot (gambar, maks 2 MB).
     *
     * @return array array('file' => nama_file, 'error' => pesan_error)
     */
    private function _upload_screenshot()
    {
        $result = array('file' => '', 'error' => '');

        if (!is_dir($this->upload_path)) {
            @mkdir($this->upload_path, 0777, TRUE);
        }

        $config = array(
            'upload_path'   => $this->upload_path,
            'allowed_types' => 'gif|jpg|jpeg|png|webp',
            'max_size'      => $this->max_upload_kb,
            'encrypt_name'  => TRUE,
            'remove_spaces' => TRUE,
        );

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('screenshot')) {
            $result['error'] = $this->upload->display_errors('', ' ');

            return $result;
        }

        $upload_data = $this->upload->data();
        $result['file'] = $upload_data['file_name'];

        return $result;
    }

    /**
     * Daftar peran pelapor.
     */
    private function _peran_list()
    {
        return array('Siswa', 'Orang Tua/Wali', 'Guru', 'Staf', 'Calon Siswa/Pelamar', 'Lainnya');
    }

    /**
     * Daftar jenis kendala.
     */
    private function _jenis_list()
    {
        return array(
            'Login / Akun',
            'Presensi',
            'Nilai / Rapor',
            'SPP / Tagihan',
            'PSB / Pendaftaran',
            'Notifikasi',
            'Informasi Sekolah',
            'Aplikasi Lambat / Error',
            'Lainnya',
        );
    }
}
