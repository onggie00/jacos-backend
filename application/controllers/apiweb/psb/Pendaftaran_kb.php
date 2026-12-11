<?php
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); 
header('Access-Control-Request-Headers: origin, x-requested-with');
date_default_timezone_set('Asia/Jakarta');

defined('BASEPATH') OR exit('No direct script access allowed');
//require APPPATH . '/libraries/REST_Controller.php';
require FCPATH . '/application/controllers/phpmailer/PHPMailerAutoload.php';
ob_start();

class Pendaftaran_kb extends REST_Controller {

    function __construct()
    {
        parent::__construct();
    }

    public function cek_notelp($nohp){
        $nohp = trim($nohp);
        // hapus semua non-digit (spasi, dash, kurung, +)
        $nohp = preg_replace('/[^0-9]/', '', $nohp);
        if($nohp == '') return '';
        // jika mulai 0 → asumsi lokal Indonesia → ganti 0 dengan 62
        if(substr($nohp, 0, 1) == '0'){
            $nohp = '62' . substr($nohp, 1);
        }
        return $nohp;
    }

    public function index_post()
    {
      $status = "";
      $token = "";
      $headers=array();
      foreach (getallheaders() as $name => $value) {
          $headers[$name] = $value;
      }
      if(isset($headers['x-token']))
        $token =  $headers['x-token'];

        $token_user = md5($this->post("email")." ".date("YmdHis"));

        //cek email
        $cek_email = $this->mymodel->withquery("select id_siswa_kb from siswa_kb where email like '%".$this->post("email")."%' and nama_lengkap like '%".$this->post("nama_lengkap")."%' and tgl_lahir = '".date("Y-m-d", strtotime($this->post("tgl_lahir")))."' and is_show = 1","row");

        if (empty($cek_email)) {
          $sekolah_asal = "";
          $id_sekolah_asal = (int) $this->post("sekolah_asal");
          if ($id_sekolah_asal > 0) {
            //KB: sekolah asal dari list_sekolah_kb (ala SD/TK); is_internal baris = penanda siswa JACOS
            $row_sekolah_asal = $this->mymodel->withquery("select * from list_sekolah_kb where id_list_sekolah_kb = ".$id_sekolah_asal,"row");
            $sekolah_asal = (isset($row_sekolah_asal->nama_sekolah)) ? $row_sekolah_asal->nama_sekolah : "";
            if(!empty($this->post("sekolah_asal_lainnya"))){
              $sekolah_asal = $this->post("sekolah_asal_lainnya");
            }
          }
          else if(!empty($this->post("sekolah_asal_lainnya"))){
            $sekolah_asal = $this->post("sekolah_asal_lainnya");
          }
          else{
            //sekolah_asal opsional untuk KB/TK -> string kosong (kolom text NOT NULL)
            $sekolah_asal = "";
          }
          $pekerjaan_ibu = "";
          $pekerjaan_ayah = "";
          if ($this->post("pekerjaan_ayah") > 0) {
            $pekerjaan_ayah = $this->mymodel->withquery("select * from pekerjaan_ortu where id_pekerjaan_ortu = '".(int) $this->post("pekerjaan_ayah")."'","row")->nama_pekerjaan;
            if (!empty($this->post("pekerjaan_ayah_lainnya"))) {
              $pekerjaan_ayah = $this->post("pekerjaan_ayah_lainnya");
            }
          }
          else if(!empty($this->post("pekerjaan_ayah_lainnya"))) {
            $pekerjaan_ayah = $this->post("pekerjaan_ayah_lainnya");
          }
          else{
            $pekerjaan_ayah = $this->post("pekerjaan_ayah");
          }
          if ($this->post("pekerjaan_ibu") > 0) {
            $pekerjaan_ibu = $this->mymodel->withquery("select * from pekerjaan_ortu where id_pekerjaan_ortu = '".(int) $this->post("pekerjaan_ibu")."'","row")->nama_pekerjaan;
            if (!empty($this->post("pekerjaan_ibu_lainnya"))) {
              $pekerjaan_ibu = $this->post("pekerjaan_ibu_lainnya");
            }
          }
          else if(!empty($this->post("pekerjaan_ibu_lainnya"))) {
            $pekerjaan_ibu = $this->post("pekerjaan_ibu_lainnya");
          }
          else{
            $pekerjaan_ibu = $this->post("pekerjaan_ibu");
          }
          $notelp_ibu = $this->cek_notelp($this->post("notelp_ibu"));
          $notelp_ayah = $this->cek_notelp($this->post("notelp_ayah"));
          $gelombang = $this->mymodel->withquery("select gelombang from web_periode_daftar where periode_pendaftaran_mulai <= '".date("Y-m-d H:i:s")."' and periode_pendaftaran_selesai >= '".date("Y-m-d H:i:s")."' and kelas = 'KB' ","row")->gelombang;
          $tahun_ajaran_aktif = $this->mymodel->withquery("select * from tahun_ajaran_psb where id = '1'","row")->label;
          $id_tingkatan_post = (int) $this->post("id_tingkatan");
          if (empty($id_tingkatan_post)) {
            $id_tingkatan_post = (int) $this->post("tingkatan");
          }
          $get_tingkatan_kb = null;
          if (!empty($id_tingkatan_post)) {
            $get_tingkatan_kb = $this->mymodel->getbywhere("tingkatan_kb", "id_tingkatan_kb", $id_tingkatan_post, "row");
            if (empty($get_tingkatan_kb)) {
              //id tingkatan tidak ada di jenjang KB (id tumpang tindih antar jenjang, mis. K1 TK)
              $msg = array('status' => 0, 'message' => 'Tingkatan tidak valid untuk jenjang KB, silahkan pilih tingkatan KB', 'data' => array(), 'transaksi' => array());
              $this->response($msg, '200');
            }
          }
          $data = array(
            "nama_lengkap" => trim(ucwords(strtolower($this->post("nama_lengkap"))), " "),
            "email" => $this->post("email"),
            "token" => $token_user,
            "nik" => $this->post("nik"),
            "tahun_ajaran" => $tahun_ajaran_aktif,
            "gelombang" => $gelombang,
            "tempat_lahir" => $this->post("tempat_lahir"),
            "tgl_lahir" => (!empty($this->post("tgl_lahir"))) ? date("Y-m-d",strtotime($this->post("tgl_lahir"))) : null,
            "jenis_kelamin" => $this->post("jenis_kelamin"),
            "agama" => $this->post("agama"),
            "nama_ibu" => $this->post("nama_ibu"),
            "nama_ayah" => $this->input->post('nama_ayah'),
            "notelp_ibu" => $notelp_ibu,
            "notelp_ayah" => $notelp_ayah,
            "pekerjaan_ibu" => $pekerjaan_ibu,
            "pekerjaan_ayah" => $pekerjaan_ayah,
            "alamat" => $this->post("alamat"),
            "kelurahan" => $this->post("kelurahan"),
            "kecamatan" => $this->post("kecamatan"),
            "kota" => $this->post("kota"),
            "provinsi" => $this->post("provinsi"),
            "kode_pos" => $this->post("kode_pos"),
            "sekolah_asal" => $sekolah_asal,
            "provinsi_sekolah" => $this->post("provinsi_sekolah"),
            "kota_sekolah" => $this->post("kota_sekolah"),
            "kecamatan_sekolah" => empty($this->post("kecamatan_sekolah")) ? null : $this->post("kecamatan_sekolah"),
            "kelurahan_sekolah" => empty($this->post("kelurahan_sekolah")) ? null : $this->post("kelurahan_sekolah"),
            "sumber_informasi" => $this->post("sumber_informasi"),
            "alasan_tertarik" => $this->post("alasan_tertarik"),
            "status_lulus" => 1,
            "token_expired" => date("Y-m-d H:i:s", strtotime("+3 days")),
            "id_tingkatan" => $id_tingkatan_post,
            "id_biaya_pendaftaran" => (!empty($get_tingkatan_kb->id_biaya_pendaftaran)) ? (int) $get_tingkatan_kb->id_biaya_pendaftaran : null,
            "is_mutasi" => 2
          );

          if (!empty($this->post('nisn'))) {
            $data['nisn'] = $this->post("nisn");
          }
          if (!empty($this->post('npsn'))) {
            $data['npsn'] = $this->post("npsn");
          }
          
          //foto peserta
          if (!empty($_FILES['foto_peserta']['name'])) {
            $uploaddir = './uploads/siswa_kb/'; if(!is_dir($uploaddir)){ mkdir($uploaddir, 0777); }
            $img = explode('.', $_FILES['foto_peserta']['name']);
            $extension = end($img);
            if($extension!='jpg' && $extension!='png' && $extension!='jpeg'){
              $msg = array('success'=>0,'message'=>'Foto peserta harus berformat .jpg/.png/.jpeg','data'=>[]);
                $this->response($msg,'200');
            }
            $file_name =  md5(date('y-m-d h:i:s').$_FILES['foto_peserta']['name']).".".$extension;
            $uploadfile = $uploaddir.$file_name;
            $status = 0;
              if (move_uploaded_file($_FILES['foto_peserta']['tmp_name'], $uploadfile)) {
                $data['foto_peserta'] = $file_name;
                $msg = array('success'=>1,'message'=>'Upload Foto Berhasil');
              }else{
                $msg = array('success'=>0,'message'=>'Upload Foto Gagal','data'=>[]);
                $this->response($msg,'200');
              }
          }else{
            $msg = array('success'=>0,'message'=>'File foto kosong','data'=>[]);
            $this->response($msg,'200');
          }
          //foto akte lahir
          if (!empty($_FILES['akte_lahir']['name'])) {
            $uploaddir = './uploads/siswa_kb/'; if(!is_dir($uploaddir)){ mkdir($uploaddir, 0777); }
            $img = explode('.', $_FILES['akte_lahir']['name']);
            $extension = end($img);
            $file_name =  md5(date('y-m-d h:i:s').$_FILES['akte_lahir']['name']).".".$extension;
            $uploadfile = $uploaddir.$file_name;
            $status = 0;
              if (move_uploaded_file($_FILES['akte_lahir']['tmp_name'], $uploadfile)) {
                $data['akte_lahir'] = $file_name;
                $msg = array('success'=>1,'message'=>'Upload Foto Berhasil');
              }else{
                $msg = array('success'=>0,'message'=>'Upload File Gagal','data'=>[]);
                $this->response($msg,'200');
              }
          }else{
            $msg = array('success'=>0,'message'=>'File akte kelahiran kosong','data'=>[]);
            $this->response($msg,'200');
          }
          //foto kartu keluarga
          if (!empty($_FILES['kartu_keluarga']['name'])) {
            $uploaddir = './uploads/siswa_kb/'; if(!is_dir($uploaddir)){ mkdir($uploaddir, 0777); }
            $img = explode('.', $_FILES['kartu_keluarga']['name']);
            $extension = end($img);
            $file_name =  md5(date('y-m-d h:i:s').$_FILES['kartu_keluarga']['name']).".".$extension;
            $uploadfile = $uploaddir.$file_name;
            $status = 0;
              if (move_uploaded_file($_FILES['kartu_keluarga']['tmp_name'], $uploadfile)) {
                $data['kartu_keluarga'] = $file_name;
                $msg = array('success'=>1,'message'=>'Upload Foto Berhasil');
              }else{
                $msg = array('success'=>0,'message'=>'Upload File Gagal','data'=>[]);
                $this->response($msg,'200');
              }
          }else{
            $msg = array('success'=>0,'message'=>'File kartu keluarga kosong','data'=>[]);
            $this->response($msg,'200');
          }

          //cek email duplicate
          $cek_email = $this->mymodel->withquery("select id_siswa_kb from siswa_kb where email like '%".$this->post("email")."%' and nama_lengkap like '%".$this->post("nama_lengkap")."%' and tgl_lahir = '".date("Y-m-d", strtotime($this->post("tgl_lahir")))."' and is_show = 1","row");
          if(!empty($cek_email)){
            $msg = array('status' => 0, 'message'=>'Email "'.$this->post('email').'" sudah digunakan, silahkan menggunakan email lain.' ,'data'=>$cek_email, 'data_raport' => array(), 'transaksi' => array());
            $status="200";
            exit;
          }
          //usia hanya dicek bila tingkatan valid & tgl_lahir dikirim
          if (!empty($get_tingkatan_kb) && !empty($this->post("tgl_lahir")) && !psb_cek_usia($this->post("tgl_lahir"), $get_tingkatan_kb->usia_min, $get_tingkatan_kb->usia_max)) {
            $msg = array('status' => 0, 'message' => 'Usia calon siswa tidak sesuai dengan tingkatan ' . $get_tingkatan_kb->label, 'data' => array(), 'transaksi' => array());
            $this->response($msg, '200');
          }

          if (!empty($data) && empty($cek_email)) {
            //insert siswa (ala Pendaftaran_ft: PENDING sampai VA/tagihan jadi)
            $this->db->trans_begin();
            $data['no_transaksi'] = 'PENDING';
            $data['va_number'] = 'PENDING';
            $id_siswa = $this->mymodel->insertid("siswa_kb",$data);
            //echo $this->db->last_query();
            if (!empty($id_siswa)) {
              $data['id_siswa'] = $id_siswa;
              //insert transaksi
              //no_transaksi: JI = Jacos Invoice (lama: LI Labschool Invoice)
              $no_transaksi = "JI-KB-".date("Ymd")."-".$id_siswa;
              //get biaya pendaftaran: baris biaya tingkatan dulu (id_biaya_pendaftaran di tingkatan_kb),
              //bila kosong fallback ke baris jenjang KB
              $get_biaya = psb_resolve_biaya($get_tingkatan_kb, "KB");
              $total_biaya = reg_fee_bayar($get_biaya)["nominal_bayar"]; // Fase 1: helper reg fee (diskon hanya SD) //+ $get_biaya->nominal_daftar_ulang;
              //pilihan bank user (whitelist bank aktif dari tabel bank, config VA terisi);
              //kosong/tidak valid -> BNI (kompatibel dgn versi lama)
              $bank_pilihan = strtoupper(trim($this->post('bank')));
              $bank_aktif = array();
              foreach (bank_get_aktif() as $row_bank) {
                $bank_aktif[] = strtoupper($row_bank->nama_bank);
              }
              $bank_pilihan = in_array($bank_pilihan, $bank_aktif) ? $bank_pilihan : 'BNI';
              $data_transaksi = array(
                "no_transaksi" => $no_transaksi,
                "nama_bank" => $bank_pilihan,
                "user_email" => $this->post('email'),
                "user_name" => $this->post('nama_lengkap'),
                "user_phone" => "",
                "description" => "Tagihan Pendaftaran KB a.n ".strtoupper($this->post('nama_lengkap')),
                "id_biaya_pendaftaran" => $get_biaya->id_biaya_pendaftaran,
                "id_tingkatan" => $id_tingkatan_post,
                "tahun_ajaran" => $tahun_ajaran_aktif,
                "total_biaya" => $total_biaya,
                "status_transaksi" => "0",
                "created_at" => date("Y-m-d H:i:s"),
                "expired_datetime" => date("Y-m-d H:i:s", strtotime("+3 days"))
              );
              if (!empty($data_transaksi)) {
                $data['expired_datetime'] = $data_transaksi['expired_datetime'];
                //create billing
                                //create billing — VA BNI eCollection, ala Pendaftaran_ft (key umum, kode_tahun 4 digit, digit jalur KB = 1)
                $client_id = '';
                $secret_key = '';
                $prefix = '';
                $kode_tahun = substr($tahun_ajaran_aktif,2,2).substr($tahun_ajaran_aktif,7,2);
                $digit_jalur = "1"; //KB=1, TK=2, SD=3
                $get_setting = $this->mymodel->getall("pengaturan_akun");
                foreach ($get_setting as $key => $value) {
                  if ($value->name_setting == "bni_client_id") {
                    $client_id = $value->value;
                  }
                  if ($value->name_setting == "bni_secret_key") {
                    $secret_key = $value->value;
                  }
                  if ($value->name_setting == "bni_prefix") {
                    $prefix = $value->value;
                  }
                }
                //setting BNI kosong ATAU user pilih bank selain BNI (mis. BSI - integrasi VA
                //belum tersedia, dok menunggu): cukup tagihan saja, transfer manual (pola fallback lama)
                if ($bank_pilihan != 'BNI' || $client_id == '' || $secret_key == '' || $prefix == '') {
                  $data_transaksi['va_number'] = null;
                  $id_transaksi = $this->mymodel->insertid("transaksi", $data_transaksi);
                  $this->mymodel->update("siswa_kb", array("no_transaksi" => $no_transaksi, "va_number" => null), "id_siswa_kb", $id_siswa);
                  $res_data = $data_transaksi;
                }
                else {
                  $get_no_urut = $this->mymodel->withquery("select va_number, id_siswa_kb as id_siswa from siswa_kb where va_number like '".$prefix.$client_id.$kode_tahun.$digit_jalur."%' and va_number != '' order by id_siswa_kb DESC", "row");
                  if (empty($get_no_urut)) {
                    $no_urut = "001";
                  }
                  else {
                    $no_urut = (int) substr($get_no_urut->va_number, -3);
                    $no_urut = $no_urut + 1;
                    $no_urut = sprintf("%03d", $no_urut);
                  }
                  $no_urut_dasar = (empty($get_no_urut)) ? 0 : (int) substr($get_no_urut->va_number, -3);
                  $va_number = $prefix.$client_id.$kode_tahun.$digit_jalur.$no_urut;
                  $payment_response = $this->create_billing(ENVIRONMENT, $total_biaya, $no_transaksi, array("nama" => $this->post('nama_lengkap'), "email" => $this->post('email'), "va_number" => $va_number));
                  $i = 1;
                  while (empty($payment_response['virtual_account']) && $i < 100) {
                    $i++;
                    $no_transaksi = "JI-KB-".date("Ymd").$i."-".$id_siswa;
                    $data_transaksi['no_transaksi'] = $no_transaksi;
                    $no_urut = $no_urut_dasar + $i;
                    $no_urut = sprintf("%03d", $no_urut);
                    $va_number = $prefix.$client_id.$kode_tahun.$digit_jalur.$no_urut;
                    $payment_response = $this->create_billing(ENVIRONMENT, $total_biaya, $no_transaksi, array("nama" => $this->post('nama_lengkap'), "email" => $this->post('email'), "va_number" => $va_number));
                  }
                  if (empty($payment_response['virtual_account'])) {
                    //VA gagal dibuat (kredensial salah/API BNI error) → jangan blokir submit:
                    //fallback transfer manual (va_number null), siswa+transaksi tetap tersimpan,
                    //tipe pembayaran dipilih belakangan di halaman cek data
                    $this->mymodel->insertid("error_log_bni", array("status" => isset($payment_response['status']) ? $payment_response['status'] : '', "message" => isset($payment_response['message']) ? $payment_response['message']." ".json_encode($payment_response) : '', "va_number" => $va_number));
                    $data_transaksi['va_number'] = null;
                    $id_transaksi = $this->mymodel->insertid("transaksi", $data_transaksi);
                    $this->mymodel->update("siswa_kb", array("no_transaksi" => $no_transaksi, "va_number" => null), "id_siswa_kb", $id_siswa);
                    $res_data = $data_transaksi;
                  }
                  else {
                    $data_transaksi['nama_bank'] = $bank_pilihan;
                    $data_transaksi['va_number'] = $payment_response['virtual_account'];
                    $id_transaksi = $this->mymodel->insertid("transaksi", $data_transaksi);
                    if (empty($id_transaksi)) {
                      $this->db->trans_rollback();
                      $msg = array('status' => 0, 'message' => 'Terjadi Kesalahan Ketika Pembuatan Transaksi', 'data' => array(), 'transaksi' => array());
                      $status = "200";
                      $this->response($msg, $status);
                    }
                    $this->mymodel->update("siswa_kb", array("no_transaksi" => $no_transaksi, "va_number" => $payment_response['virtual_account']), "id_siswa_kb", $id_siswa);
                    $res_data = $payment_response;
                  }
                }
                if ($this->db->trans_status() === FALSE) {
                  $this->db->trans_rollback();
                  $msg = array('status' => 0, 'message' => 'Terjadi kesalahan saat menyimpan data pendaftaran', 'data' => array(), 'transaksi' => array());
                  $status = "200";
                  $this->response($msg, $status);
                }
                else {
                  $this->db->trans_commit();
                }

                //$this->cetak_slip(array("id_siswa" => $id_siswa, "tipe_siswa" => "sd"));
                $get_transaksi = $this->mymodel->withquery("select id_transaksi, no_transaksi, va_number, nama_bank, total_biaya, expired_datetime from transaksi where id_transaksi = '".$id_transaksi."'","row");
                //kirim email slip pembayaran
                $data_email = array(
                  "email" => $this->post("email"),
                  "nama_lengkap" => $this->post("nama_lengkap"),
                  "tipe_pendaftaran" => "PSB SD",
                  "jenjang" => "KB",
                  "transaksi" => $get_transaksi,
                  "nama_panitia" => "Panitia PSB KB JAKARTA COSMOPOLITE ISLAMIC SCHOOL ".date("Y", strtotime("+1 years"))."-".date("Y", strtotime("+2 years")),
                  "slip_pembayaran" => $no_transaksi.'-'.$this->post("nama_lengkap").'.pdf',
                );
                $this->send_email_file("",$data_email['email'],$data_email);
              }
              #####
              //$msg = array('status' => 1, 'message'=>'Berhasil melakukan pendaftaran' ,'data'=>$data, 'transaksi' => $data_transaksi );
              #####
              $msg = array('status' => 1, 'message'=>'Berhasil melakukan pendaftaran' ,'data'=>$data, 'transaksi' => $res_data );
              $status="200";
            }
            else{
              $this->db->trans_rollback();
              $msg = array('status' => 0, 'message'=>'Form tidak diisi sesuai permintaan, silahkan coba lagi ' ,'data'=>$data, 'transaksi' => array() );
              $status="200";
            }
          }
          else{
            $msg = array('status' => 0, 'message'=>'Form tidak diisi sesuai permintaan' ,'data'=>array(), 'transaksi' => array() );
            $status="200";
          }

        }
        else{
          $msg = array('status' => 0, 'message'=>'Email siswa sudah terdaftar' ,'data'=>array());
          $status="200";
        }
        
        $this->response($msg,$status);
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
        $endpoint = site_url('/apiapp/siswa/export_pdf_slip_pembayaran_bri');
        $params = array('id_siswa' => $get['id_siswa'], 'tipe_siswa' => $get['tipe_siswa']);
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

    function create_billing($production, $total, $no_transaksi, $data_user){
      $this->load->library('BniEnc');
      // FROM BNI
      $get_setting = $this->mymodel->getall("pengaturan_akun");
      foreach ($get_setting as $key => $value) {
        if ($value->name_setting == "bni_client_id") {
          $client_id = $value->value;
        }
        if ($value->name_setting == "bni_secret_key") {
          $secret_key = $value->value;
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
        'datetime_expired' => date('c', time() + $date_va), // billing will be expired in 6 hours
        'virtual_account' => $data_user['va_number'],
        'customer_name' => $data_user['nama'],
        'customer_email' => $data_user['email'],
        //'customer_phone' => $data_user['notelp'],
      );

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
        var_dump($rs, curl_error($ch));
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

