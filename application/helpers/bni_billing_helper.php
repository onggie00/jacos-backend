<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Helper billing BNI eCollection (daftar ulang FT/PPSBBFT).
 * Diekstrak dari modules/status_daftar_ulang_ft/controllers/backend/Status_daftar_ulang_ft.php
 * agar bisa dipakai modul dashboard_psb (menu Kelulusan) tanpa duplikasi.
 * PHP 5.2 syntax.
 */

/**
 * HTTP POST JSON (mirror Status_daftar_ulang_ft::get_content).
 */
function bni_get_content($url, $post = '')
{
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
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
	curl_setopt($ch, CURLOPT_ENCODING, true);
	curl_setopt($ch, CURLOPT_AUTOREFERER, true);
	curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
	curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");

	if ($post) {
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
	}

	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

	$rs = curl_exec($ch);

	if (empty($rs)) {
		curl_close($ch);
		return false;
	}
	curl_close($ch);
	return $rs;
}

/**
 * Ambil setting BNI (client id/secret/url) dari tabel pengaturan_akun.
 * return array('client_id'=>..,'secret_key'=>..,'url'=>..)
 */
function bni_get_setting($production)
{
	$CI =& get_instance();
	$setting = array(
		'client_id' => '',
		'secret_key' => '',
		'url' => '',
		'prefix' => ''
	);
	$get_setting = $CI->mymodel->getall("pengaturan_akun");
	foreach ($get_setting as $key => $value) {
		if ($value->name_setting == "bni_client_id_ft") {
			$setting['client_id'] = $value->value;
		}
		if ($value->name_setting == "bni_secret_key_ft") {
			$setting['secret_key'] = $value->value;
		}
		if ($value->name_setting == "bni_prefix") {
			$setting['prefix'] = $value->value;
		}
		if ($production == "production") {
			if ($value->name_setting == "bni_api_prod_url") {
				$setting['url'] = $value->value;
			}
		} else if ($production == "development" || $production == "testing") {
			if ($value->name_setting == "bni_api_dev_url") {
				$setting['url'] = $value->value;
			}
		}
	}
	return $setting;
}

/**
 * Masa aktif VA dari tabel pengaturan_masa_aktif_va (label 'daftar_ulang').
 * return string datetime (ISO 8601).
 */
function bni_masa_aktif_va($label = 'daftar_ulang')
{
	$CI =& get_instance();
	$date_va = date('c', time() + (24 * 3600)); // fallback 24 jam
	$get_pengaturan_masa_aktif = $CI->mymodel->getall("pengaturan_masa_aktif_va");
	foreach ($get_pengaturan_masa_aktif as $key => $item) {
		if ($item->label == $label) {
			if ($item->tipe_date == 'day') {
				$date_va = date('c', time() + (($item->value * 24) * 3600));
			} else if ($item->tipe_date == 'hour') {
				$date_va = date('c', time() + (($item->value) * 3600));
			} else if ($item->tipe_date == 'date') {
				// nilai di DB ('2026-07-12 23:00') dinormalisasi ke ISO 8601 — BNI menolak format non-ISO (error 009 Unexpected Error)
				$date_va = date('c', strtotime($item->value));
			}
		}
	}
	return $date_va;
}

/**
 * Create billing BNI (mirror Status_daftar_ulang_ft::create_billing).
 * return true saat sukses, atau array('bni_status'=>..,'bni_message'=>..,'errResponse'=>..)
 * saat BNI menolak (detail error dibawa ke caller).
 */
function bni_create_billing($production, $total, $no_transaksi, $data_user)
{
	$CI =& get_instance();
	$CI->load->library('BniEnc');
	$s = bni_get_setting($production);

	$data_asli = array(
		'type' => "createbilling",
		'client_id' => $s['client_id'],
		'trx_id' => $no_transaksi,
		'trx_amount' => $total,
		'billing_type' => 'c',
		'datetime_expired' => bni_masa_aktif_va('daftar_ulang'),
		'virtual_account' => $data_user['va_number'],
		'customer_name' => $data_user['nama'],
		'customer_email' => $data_user['email'],
	);

	$hashed_string = BniEnc::encrypt($data_asli, $s['client_id'], $s['secret_key']);

	$data = array(
		'client_id' => $s['client_id'],
		'data' => $hashed_string,
	);

	$response = bni_get_content($s['url'], json_encode($data));
	$response_json = json_decode($response, true);

	if (empty($response_json) || $response_json['status'] !== '000') {
		return array(
			'bni_status' => isset($response_json['status']) ? $response_json['status'] : '',
			'bni_message' => isset($response_json['message']) ? $response_json['message'] : (empty($response_json) ? 'no response from BNI API' : ''),
			'errResponse' => isset($response_json['errResponse']) ? $response_json['errResponse'] : '',
			'bni_raw' => (string) $response
		);
	}
	$data_response = BniEnc::decrypt($response_json['data'], $s['client_id'], $s['secret_key']);
	return true;
}

/**
 * Inquiry billing BNI (spec BNI eCollection §2.1 inqva).
 * return array decoded (berisi virtual_account, trx_id, trx_amount, datetime_expired, ...)
 * saat billing ditemukan, atau array('bni_status'=>.., 'bni_message'=>..) saat tidak ditemukan/ditolak.
 */
function bni_inquiry_billing($production, $no_transaksi, $va_number)
{
	$CI =& get_instance();
	$CI->load->library('BniEnc');
	$s = bni_get_setting($production);

	$data_asli = array(
		'type' => "inqvabilling",
		'client_id' => $s['client_id'],
		'trx_id' => $no_transaksi,
		'virtual_account' => $va_number,
	);

	$hashed_string = BniEnc::encrypt($data_asli, $s['client_id'], $s['secret_key']);

	$data = array(
		'client_id' => $s['client_id'],
		'prefix' => $s['prefix'],
		'data' => $hashed_string,
	);

	$response = bni_get_content($s['url'], json_encode($data));
	$response_json = json_decode($response, true);

	if (empty($response_json) || $response_json['status'] !== '000') {
		return array(
			'bni_status' => isset($response_json['status']) ? $response_json['status'] : '',
			'bni_message' => isset($response_json['message']) ? $response_json['message'] : (empty($response_json) ? 'no response from BNI API' : '')
		);
	}
	return BniEnc::decrypt($response_json['data'], $s['client_id'], $s['secret_key']);
}

/**
 * Cancel billing BNI (mirror Cancel_va_bni::update_billing — spec BNI eCollection
 * VA Credit v3.0.9 §2.3: type 'updatebilling' lowercase, billing_type 'c' dari
 * create, virtual_account + customer_email match create, prefix wajib di body,
 * datetime_expired ISO 8601 (+07:00) di masa lalu = pembatalan VA).
 * $email & $va_number dari transaksi DB (BNI menolak updatebilling yang data
 * predicate tidak match create, mis. status 107 Amount can not be changed).
 * return array decoded (berisi virtual_account) saat sukses, atau
 * array('bni_status'=>.., 'bni_message'=>..) saat BNI menolak.
 */
function bni_cancel_billing($production, $total, $no_transaksi, $nama, $email, $va_number)
{
	$CI =& get_instance();
	$CI->load->library('BniEnc');
	$s = bni_get_setting($production);

	$date_va = date("Y-m-d\TH:i:sP", strtotime("-1 minutes"));

	$data_asli = array(
		'type' => "updatebilling", // spec §2.3: lowercase
		'client_id' => $s['client_id'],
		'trx_id' => $no_transaksi,
		'trx_amount' => $total,
		'billing_type' => 'c', // spec §2.3: wajib & harus match create (create pakai 'c')
		'datetime_expired' => $date_va, // expire sekarang juga = pembatalan VA
		'customer_name' => $nama,
		'customer_email' => $email,
		'virtual_account' => $va_number, // spec §2.3: harus match create
	);

	$hashed_string = BniEnc::encrypt($data_asli, $s['client_id'], $s['secret_key']);

	$data = array(
		'client_id' => $s['client_id'],
		'prefix' => $s['prefix'], // spec BNI VA Credit v3.0.3+: prefix wajib di request body
		'data' => $hashed_string,
	);

	$response = bni_get_content($s['url'], json_encode($data));
	$response_json = json_decode($response, true);

	if (empty($response_json) || $response_json['status'] !== '000') {
		// bawa status code + message BNI ke caller (mis. 100 Billing has been
		// paid, 103 Billing has been expired, 107 Amount can not be changed)
		return array(
			'bni_status' => isset($response_json['status']) ? $response_json['status'] : '',
			'bni_message' => isset($response_json['message']) ? $response_json['message'] : (empty($response_json) ? 'no response from BNI API' : '')
		);
	}
	$data_response = BniEnc::decrypt($response_json['data'], $s['client_id'], $s['secret_key']);
	return $data_response;
}

/**
 * Generate (curl) slip pembayaran daftar ulang di server
 * (mirror Status_daftar_ulang_ft::cetak_slip — endpoint apiapp menulis PDF ke uploads/slip_pembayaran/).
 * return bool.
 */
function bni_cetak_slip_du($id_siswa, $no_transaksi)
{
	$endpoint = site_url('/apiapp/siswa/export_pdf_slip_pembayaran_du');
	$params = array('id_siswa' => $id_siswa, 'tipe_siswa' => 'ft', 'no_transaksi' => $no_transaksi);
	$url = $endpoint . '?' . http_build_query($params);

	$rs = bni_get_content($url);
	return !empty($rs);
}

/**
 * Kirim email slip pembayaran daftar ulang
 * (mirror Status_daftar_ulang_ft::send_email_file — subject + template sama).
 * $data: email, nama_lengkap, tipe_pendaftaran, jenjang, transaksi (row), nama_panitia, slip_pembayaran.
 * return bool.
 */
function kirim_email_slip_daftar_ulang($to, $data)
{
	require_once FCPATH . '/application/controllers/apiapp/phpmailer/PHPMailerAutoload.php';

	$CI =& get_instance();
	$mail = new PHPMailer;
	$mail->isSMTP();
	$mail->SMTPDebug = 0;
	$mail->Host = 'smtp.office365.com';
	$mail->SMTPOptions = array(
		'ssl' => array(
			'verify_peer' => false,
			'verify_peer_name' => false,
			'allow_self_signed' => true
		)
	);
	$mail->SMTPAuth = true;
	$mail->Username = 'noreply@labschoolcibubur.sch.id';
	$mail->Password = 'L@bsch00l123';
	$mail->SMTPSecure = 'tls';
	$mail->Port = 587;
	$mail->addReplyTo('noreply@labschoolcibubur.sch.id', 'Labschool Cibubur');
	$mail->setFrom('noreply@labschoolcibubur.sch.id', 'Labschool Cibubur');
	$mail->addAddress(urldecode($to));
	$mail->Subject = '[No Reply] SLIP PEMBAYARAN PENDAFTARAN ULANG SISWA BARU';
	$mail->isHTML(true);
	if (!empty($data['slip_pembayaran'])) {
		$mail->AddAttachment('./uploads/slip_pembayaran/' . $data['slip_pembayaran']);
	}
	$data_['to'] = $to;
	$data_['nama_lengkap'] = $data['nama_lengkap'];
	$data_['jenjang'] = $data['jenjang'];
	$data_['nama_panitia'] = $data['nama_panitia'];
	$data_['tipe_pendaftaran'] = $data['tipe_pendaftaran'];
	$data_['transaksi'] = $data['transaksi'];
	$data_['daftar_ulang'] = "1";
	$mail->Body = $CI->load->view('template_email_pendaftaran', $data_, true);

	return (bool) $mail->send();
}

/* End of file bni_billing_helper.php */
/* Location: ./application/helpers/bni_billing_helper.php */
