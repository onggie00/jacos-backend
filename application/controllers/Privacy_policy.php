<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Halaman publik Kebijakan Privasi (tanpa login, tanpa session).
 * URL: /privacy_policy — dipakai untuk link Play Store / halaman pendaftaran
 * (deploy ke https://admin.jacos.sch.id/privacy_policy).
 * Tone & warna: labs-ui (Warm Professional, primary #C2410C) — lihat Design.md.
 *
 * NOTE: isi teks kebijakan sudah disetujui user; perubahan isi hanya bila
 * ada ketentuan legal baru dari sekolah.
 */
class Privacy_policy extends MX_Controller {

	public function index()
	{
		$data = array('page_title' => 'Kebijakan Privasi');
		$this->load->view('public/privacy_policy', $data);
	}
}
