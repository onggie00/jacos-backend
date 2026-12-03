<?php
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); 
header('Access-Control-Request-Headers: origin, x-requested-with');
date_default_timezone_set('Asia/Jakarta');

defined('BASEPATH') OR exit('No direct script access allowed');
//require APPPATH . '/libraries/REST_Controller.php';

class Login_password extends REST_Controller {
    function __construct()
    {
        parent::__construct();
        $this->load->helper('akun_password_helper');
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

        $email = $this->post("email");

        //Priorias cek email dari FT, SMA, SMP, SD
        //FT
        $cek_email = $this->mymodel->withquery("select id_siswa_ft as id_siswa, nama_lengkap, email, email_ms_office, token, token_expired, password, is_login_app from siswa_ft where email_ms_office = ".$this->db->escape($email)." and deleted_at is null order by id_siswa_ft DESC","result");
        if (empty($cek_email)) {
          //SMA
          $cek_email = $this->mymodel->withquery("select id_siswa_sma as id_siswa, nama_lengkap, email, email_ms_office, token, token_expired, password, is_login_app from siswa_sma where email_ms_office = ".$this->db->escape($email)." and deleted_at is null order by id_siswa_sma DESC","result");
          if (empty($cek_email)) {
            //SMP
            $cek_email = $this->mymodel->withquery("select id_siswa_smp as id_siswa, nama_lengkap, email, email_ms_office, token, token_expired, password, is_login_app from siswa_smp where email_ms_office = ".$this->db->escape($email)." and deleted_at is null order by id_siswa_smp DESC","result");
            if (empty($cek_email)) {
              //SD
              $cek_email = $this->mymodel->withquery("select id_siswa_sd as id_siswa, nama_lengkap, email, email_ms_office, token, token_expired, password, is_login_app from siswa_sd where email_ms_office = ".$this->db->escape($email)." and deleted_at is null order by id_siswa_sd DESC","result");
              if (empty($cek_email)) {
                $msg = array('status' => 0, 'message'=>'Akun tidak ditemukan' ,array());
                $status="200";
              }
              else{
                $data = $cek_email[0];
                if (!jacos_verify_password($this->post("password"), $data->password)) {
                  $msg = array('status' => 0, 'message' => 'Email atau password salah', 'data' => array());
                  $status = "200";
                  $this->response($msg,$status);
                  return;
                }
                if (empty($data->is_login_app)) {
                	$msg = array('status' => 0, 'message' => 'Akun tidak memiliki akses login aplikasi', 'data' => array());
                	$status = "200";
                	$this->response($msg,$status);
                	return;
                }
                $get_siswa_aktif = $this->mymodel->getbywhere("siswa_sd_aktif", "id_siswa_sd", $cek_email[0]->id_siswa, "row");
                //insert id siswa
                if($data->token){
                  $msg = array('status' => 0, 'message'=>'Akun sedang login pada device lain' ,array());
                  $status="200";
                }
                $data->id_siswa_aktif=$get_siswa_aktif->id_siswa_sd_aktif;
                // ponytail: app membaca id_siswa sebagai id aktif
                $data->id_siswa = $data->id_siswa_aktif;

                // ponytail: app membaca id_siswa sebagai id aktif

                // ponytail: app membaca id_siswa sebagai id aktif
                $data->is_active=$get_siswa_aktif->is_active;
                if (date("Y-m-d H:i:s", strtotime($data->token_expired)) < date("Y-m-d H:i:s")) {
                  $token_new = md5($data->email." ".date("YmdHis"));
                  $this->mymodel->update("siswa_sd",array("token" => $token_new, "token_expired" => date("Y-m-d H:i:s",strtotime("+7 days"))), "email_ms_office", $email );
                  $data->token = $token_new;
                  
                }
                $data->jenjang = "sd";
              }
            }
            else{
              $data = $cek_email[0];
              if (!jacos_verify_password($this->post("password"), $data->password)) {
                $msg = array('status' => 0, 'message' => 'Email atau password salah', 'data' => array());
                $status = "200";
                $this->response($msg,$status);
                return;
              }
              if (empty($data->is_login_app)) {
              	$msg = array('status' => 0, 'message' => 'Akun tidak memiliki akses login aplikasi', 'data' => array());
              	$status = "200";
              	$this->response($msg,$status);
              	return;
              }
              $get_siswa_aktif = $this->mymodel->getbywhere("siswa_smp_aktif", "id_siswa_smp", $cek_email[0]->id_siswa, "row");
              //insert id siswa
              if($data->token){
                $msg = array('status' => 0, 'message'=>'Akun sedang login pada device lain' ,array());
                $status="200";
              }
              $data->id_siswa_aktif=$get_siswa_aktif->id_siswa_smp_aktif;
                // ponytail: app membaca id_siswa sebagai id aktif
                $data->id_siswa = $data->id_siswa_aktif;

                // ponytail: app membaca id_siswa sebagai id aktif

                // ponytail: app membaca id_siswa sebagai id aktif
              $data->is_active=$get_siswa_aktif->is_active;
                if (date("Y-m-d H:i:s", strtotime($data->token_expired)) < date("Y-m-d H:i:s")) {
                  $token_new = md5($data->email." ".date("YmdHis"));
                  $this->mymodel->update("siswa_smp",array("token" => $token_new, "token_expired" => date("Y-m-d H:i:s",strtotime("+7 days"))), "email_ms_office", $email );
                  $data->token = $token_new;
                  
                }
                $data->jenjang = "smp";
            }
          }
          else{
            $data = $cek_email[0];
            if (!jacos_verify_password($this->post("password"), $data->password)) {
              $msg = array('status' => 0, 'message' => 'Email atau password salah', 'data' => array());
              $status = "200";
              $this->response($msg,$status);
              return;
            }
            if (empty($data->is_login_app)) {
            	$msg = array('status' => 0, 'message' => 'Akun tidak memiliki akses login aplikasi', 'data' => array());
            	$status = "200";
            	$this->response($msg,$status);
            	return;
            }
            $get_siswa_aktif = $this->mymodel->getbywhere("siswa_sma_aktif", "id_siswa_sma", $cek_email[0]->id_siswa, "row");
            //insert id siswa  
            if($data->token){
              $msg = array('status' => 0, 'message'=>'Akun sedang login pada device lain' ,array());
              $status="200";
            }
            $data->id_siswa_aktif=$get_siswa_aktif->id_siswa_sma_aktif;
                // ponytail: app membaca id_siswa sebagai id aktif
                $data->id_siswa = $data->id_siswa_aktif;

                // ponytail: app membaca id_siswa sebagai id aktif

                // ponytail: app membaca id_siswa sebagai id aktif
            $data->is_active=$get_siswa_aktif->is_active;
            if (date("Y-m-d H:i:s", strtotime($data->token_expired)) < date("Y-m-d H:i:s")) {
              $token_new = md5($data->email." ".date("YmdHis"));
              $this->mymodel->update("siswa_sma",array("token" => $token_new, "token_expired" => date("Y-m-d H:i:s",strtotime("+7 days"))), "email_ms_office", $email );
              $data->token = $token_new;
              
            }
            $data->jenjang = "sma";
          }
        }
        else{
          $data = $cek_email[0];
          if (!jacos_verify_password($this->post("password"), $data->password)) {
            $msg = array('status' => 0, 'message' => 'Email atau password salah', 'data' => array());
            $status = "200";
            $this->response($msg,$status);
            return;
          }
          if (empty($data->is_login_app)) {
          	$msg = array('status' => 0, 'message' => 'Akun tidak memiliki akses login aplikasi', 'data' => array());
          	$status = "200";
          	$this->response($msg,$status);
          	return;
          }
          $get_siswa_aktif = $this->mymodel->getbywhere("siswa_ft_aktif", "id_siswa_ft", $cek_email[0]->id_siswa, "row");
          //insert id siswa  
          if($data->token){
            $msg = array('status' => 0, 'message'=>'Akun sedang login pada device lain' ,array());
            $status="200";
          }  
          $data->id_siswa_aktif=$get_siswa_aktif->id_siswa_ft_aktif;
                // ponytail: app membaca id_siswa sebagai id aktif
                $data->id_siswa = $data->id_siswa_aktif;

                // ponytail: app membaca id_siswa sebagai id aktif

                // ponytail: app membaca id_siswa sebagai id aktif
          $data->is_active=$get_siswa_aktif->is_active;
          if (date("Y-m-d H:i:s", strtotime($data->token_expired)) < date("Y-m-d H:i:s")) {
            $token_new = md5($data->email." ".date("YmdHis"));
            $this->mymodel->update("siswa_ft",array("token" => $token_new, "token_expired" => date("Y-m-d H:i:s",strtotime("+7 days"))), "email_ms_office", $email );
            $data->token = $token_new;
            
          }
          $data->jenjang = "ft";
        }

        //Priorias cek email dari KB & TK (login app baru)
        if (empty($data)) {
          foreach (array("kb", "tk") as $jenjang_kbtk) {
            $cek_email = $this->mymodel->withquery("select id_siswa_".$jenjang_kbtk." as id_siswa, nama_lengkap, email, email_ms_office, token, token_expired, password, is_login_app from siswa_".$jenjang_kbtk." where email_ms_office = ".$this->db->escape($email)." and deleted_at is null order by id_siswa_".$jenjang_kbtk." DESC","result");
            if (empty($cek_email)) {
              continue;
            }
            $data = $cek_email[0];
            if (!jacos_verify_password($this->post("password"), $data->password)) {
              $msg = array('status' => 0, 'message' => 'Email atau password salah', 'data' => array());
              $status = "200";
              $this->response($msg,$status);
              return;
            }
            if (empty($data->is_login_app)) {
            	$msg = array('status' => 0, 'message' => 'Akun tidak memiliki akses login aplikasi', 'data' => array());
            	$status = "200";
            	$this->response($msg,$status);
            	return;
            }
            $get_siswa_aktif = $this->mymodel->getbywhere("siswa_".$jenjang_kbtk."_aktif", "id_siswa_".$jenjang_kbtk, $data->id_siswa, "row");
            if (empty($get_siswa_aktif)) {
              $msg = array('status' => 0, 'message' => 'Data siswa aktif tidak ditemukan', 'data' => array());
              $this->response($msg, "200");
              return;
            }
            //insert id siswa
            $data->id_siswa_aktif=$get_siswa_aktif->{"id_siswa_".$jenjang_kbtk."_aktif"};
                // ponytail: app membaca id_siswa sebagai id aktif
                $data->id_siswa = $data->id_siswa_aktif;

                // ponytail: app membaca id_siswa sebagai id aktif

                // ponytail: app membaca id_siswa sebagai id aktif
            $data->is_active=$get_siswa_aktif->is_active;
            if (date("Y-m-d H:i:s", strtotime($data->token_expired)) < date("Y-m-d H:i:s") || empty($data->token_expired)) {
              $token_new = md5($data->email." ".date("YmdHis"));
              $this->mymodel->update("siswa_".$jenjang_kbtk,array("token" => $token_new, "token_expired" => date("Y-m-d H:i:s",strtotime("+7 days"))), "email_ms_office", $email );
              $data->token = $token_new;
            }
            $data->jenjang = $jenjang_kbtk;
            break;
          }
        }

        if (!empty($data)) {
          unset($data->password);
          unset($data->is_login_app);
          $data->role="student";
          // Fase switch bahasa: default setting (best effort)
          bahasa_default_after_login(array(array('email' => $data->email_ms_office, 'role' => 'siswa', 'jenjang' => $data->jenjang)));
          $data = array($data);
          $msg = array('status' => 1, 'message'=>'Berhasil melakukan login' ,'data'=>$data);
          $status="200";
        }
        else{
          $msg = array('status' => 0, 'message'=>'Data tidak ditemukan' ,'data'=>array());
          $status="200";
        }

        $this->response($msg,$status);
    }
}
