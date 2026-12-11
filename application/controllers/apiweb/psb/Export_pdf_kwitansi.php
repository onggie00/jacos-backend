<?php
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); 
header('Access-Control-Request-Headers: origin, x-requested-with');
date_default_timezone_set('Asia/Jakarta');

defined('BASEPATH') OR exit('No direct script access allowed');
//require APPPATH . '/libraries/REST_Controller.php';

class Export_pdf_kwitansi extends MY_Controller {
    function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
      // jalur output PDF: tcpdf 5.0.002 mengeluarkan E_DEPRECATED (curly brace) dan E_WARNING
      // (chr/count) di PHP 7.4 saat render via web — byte asing sebelum %PDF merusak file & respons.
      // Dinonaktifkan HANYA di controller ini (index.php global & tcpdf tidak diubah; jalur CLI template
      // terbukti bersih, warning terbukti tidak fatal).
      error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
      $this->load->library('HtmlPdf');
      $status = "";
      $token = "";
      $headers=array();
      foreach (getallheaders() as $name => $value) {
          $headers[$name] = $value;
      }
      if(isset($headers['x-token']))
        $token =  $headers['x-token'];

      if(isset($headers['user_role']))
        $role =  $headers['user_role'];

        $email = $this->input->get('email');
        $data = null;
        //cek data ft, sma, smp, sd
        $id_siswa = $this->input->get("id_siswa");
        $tipe_siswa = $this->input->get("tipe_siswa");
        $jenjang = $this->input->get("jenjang");
        $no_transaksi = $this->input->get("no_transaksi");
        $get_siswa = $this->mymodel->withquery("select * from siswa_".strtolower($jenjang)." where id_siswa_".strtolower($jenjang)." = '".$id_siswa."'","row");
        $get_transaksi = $this->mymodel->withquery("select * from transaksi where no_transaksi = '".$no_transaksi."'","row");
        $nama_ortu = (!empty($get_siswa->nama_ibu) && $get_siswa->nama_ibu != "-") ? $get_siswa->nama_ibu : $get_siswa->nama_ayah;//$this->input->get("nama_ortu");
        $va_number = $get_transaksi->va_number;//$this->input->get("va_number");
        $tahun_ajaran = $this->mymodel->getbywhere("tahun_ajaran_psb","id","1","row")->label;
        $nama_lengkap = $get_siswa->nama_lengkap;//$this->input->get("nama_lengkap");
        $total_biaya = (!empty($get_transaksi->total_biaya)) ? $get_transaksi->total_biaya : $this->input->get("total_biaya");
        $total_biaya_terbilang = (!empty($get_transaksi->total_biaya)) ? terbilang($get_transaksi->total_biaya)." Rupiah"  : $this->input->get("total_biaya_terbilang");
        $jalur = $this->input->get("jalur");
        $jenis_kwitansi = $this->input->get("jenis_kwitansi");
        if ($tipe_siswa == "ft") {
          $data = $this->mymodel->withquery("select * from siswa_sma where id_siswa_sma = '".$id_siswa."'","row");
        }

        if ($tipe_siswa == "sma") {
          $data = $this->mymodel->withquery("select * from siswa_sma where id_siswa_sma = '".$id_siswa."'","row");
        }

        if ($tipe_siswa == "smp") {
          $data = $this->mymodel->withquery("select * from siswa_smp where id_siswa_smp = '".$id_siswa."'","row");
        }

        if ($tipe_siswa == "sd") {
          $data = $this->mymodel->withquery("select * from siswa_sd where id_siswa_sd = '".$id_siswa."'","row");
        }

        if (!empty($data)) {

        // Rincian diskon reg fee (Fase 1): tampil di kwitansi hanya bila transaksi
        // reg fee (uang pendaftaran) DAN rehitung cocok dgn total_biaya transaksi —
        // beda (nominal config berubah, cicilan/daftar ulang, dsb) → kwitansi biasa saja.
        if ($jenis_kwitansi == "uang pendaftaran" && !empty($get_transaksi->id_biaya_pendaftaran)) {
          $biaya_row = $this->mymodel->getbywhere("biaya_pendaftaran", "id_biaya_pendaftaran", $get_transaksi->id_biaya_pendaftaran, "row");
          if (!empty($biaya_row)) {
            $hitung = reg_fee_bayar($biaya_row);
            if ($hitung['nominal_bayar'] == (int) $get_transaksi->total_biaya) {
              $kwitansi_rincian = array(
                'nominal_asli'  => $hitung['nominal_asli'],
                'diskon_persen' => $hitung['diskon_persen'],
                'nominal_bayar' => $hitung['nominal_bayar'],
              );
            }
          }
        }

        //$data->no_peserta = $no_peserta;
        $payment_method_label = "";
        if (!empty($get_transaksi->payment_method_id)) {
          $pm_row = $this->mymodel->getbywhere("web_payment_method", "id", $get_transaksi->payment_method_id, "row");
          $payment_method_label = (!empty($pm_row)) ? $pm_row->nama : "";
        }
        $datas = array(
          "tipe_siswa" => $tipe_siswa, 
          "jenjang" => $jenjang, 
          "nama_ortu" => $nama_ortu, 
          "nama_lengkap" => $nama_lengkap, 
          "va_number" => $va_number, 
          "tahun_ajaran" => $tahun_ajaran, 
          "total_biaya" => $total_biaya, 
          "total_biaya_terbilang" => $total_biaya_terbilang , 
          "id_siswa" => $id_siswa, 
          "no_transaksi" => $no_transaksi, 
          "jalur" => $jalur , 
          "jenis_kwitansi" => $jenis_kwitansi,
          "tipe_tagihan" => $get_transaksi->tipe_tagihan,
          "id_tingkatan" => isset($get_siswa->id_tingkatan) ? $get_siswa->id_tingkatan : "",
          "payment_method" => $payment_method_label,
          "keterangan" => isset($get_transaksi->description) ? $get_transaksi->description : "",
          "tanggal_bayar" => ($get_transaksi->status_transaksi == 1 && !empty($get_transaksi->updated_at)) ? $get_transaksi->updated_at : "",
          "kwitansi_rincian" => isset($kwitansi_rincian) ? $kwitansi_rincian : null
        );

        $pdf = new HTML2PDF('P', 'A4', 'en');
        ob_start();
        
        if($get_transaksi->tipe_tagihan == "open"){
          $sisa_tagihan = $get_transaksi->total_biaya;
          $termin = 0;
          //get riwayat
          $total_pay = 0;
          $arrBri = [];

          $va = $get_transaksi->va_number;
          // $va='2147483647';
          // riwayat per bank: BNI dari payment_response_bni (rincian sejak 2026-10-10), lainnya BRI
          if ($get_transaksi->nama_bank == "BNI") {
            $riwayat = $this->mymodel->withquery("select va_number as briva_no, bill_amount, transaction_date from payment_response_bni where va_number = '" . $va . "' and bill_amount is not null order by id ASC", "result");
          } else {
            $riwayat = $this->mymodel->getbywhere("payment_response_bri", "briva_no", $va, "result");
          }
          // tabel riwayat kompak agar muat 1 halaman A5 (uji 1/3/6+ baris)
          $table_riwayat = "<table border='1' cellspacing='0' style='font-size: 7pt;'><tr><th style='width: 90px;padding: 2px 4px;text-align: center;'>Virtual Account</th><th style='width: 75px;padding: 2px 4px;text-align: center;'>Tanggal</th><th style='width: 90px;padding: 2px 4px;text-align: center;'>Nominal</th></tr>";
          foreach ($riwayat as $key => $i) {
            $total_pay += $i->bill_amount;
            $table_riwayat .= "<tr><td style='text-align: center;padding: 2px 4px;'>" . $i->briva_no . "</td><td style='text-align: center;padding: 2px 4px;'>" . date("d-m-Y H:i", strtotime($i->transaction_date)) . " WIB</td><td style='text-align: right;padding: 2px 4px;'>" . formatIDR($i->bill_amount) . "</td></tr>";
            $termin++;
          }
          $table_riwayat .= "</table>";
          $datas['riwayat'] = $table_riwayat;
          $datas['sisa_tagihan'] = $sisa_tagihan-$total_pay;
          $datas['termin'] = $termin;
          $datas['total_biaya'] = $total_pay;
          $this->load->view('template_kwitansi_open', $datas);
        }else{
          $this->load->view('template_kwitansi', $datas);
        }
        // $this->load->view('template_kwitansi', $datas);
        //$html="<html><h1>This is test pdf</h1></html>";
        $html = ob_get_contents(); 
        ob_end_clean();

        $pdf->WriteHTML($html);
        $nama_file = $no_transaksi.'-'.$data->nama_lengkap.'.pdf';
        //var_dump($data);
        //$pdf->Output(/*FCPATH.*/'https://admin.labschoolcibubur.sch.id'.'/uploads/kwitansi/'.$nama_file, 'F');
        // buang buffer output apa pun (notice/dump yang masuk buffer) sebelum byte PDF dikirim
        while (ob_get_level() > 0) { ob_end_clean(); }
        $pdf->Output('KWITANSI PENDAFTARAN '.$jenjang.'-'.$nama_lengkap.'.pdf', 'I');

          $msg = array('status' => 1, 'message'=>'Berhasil ambil data' ,'data'=>$data);
          $status="200";
        }
        else{
          $msg = array('status' => 0, 'message'=>'Data tidak ditemukan' ,'data'=>array());
          $status="200";
        }

        $this->response($msg,$status);
    }

    function format_nominal($str){
      $str = str_replace(".", "", $str);
      $format = number_format($str,0,"",".");

      return $format;
    }
}