<?php
/**
 * Helper biaya registration fee (Fase 1, keputusan #1).
 * Sumber: biaya_pendaftaran.nominal_pendaftaran (+ _internal) + diskon_pendaftaran_persen.
 * Diskon reg fee hanya berlaku utk baris jenjang SD (jalur KB/TK & mutasi tidak ikut,
 * walau kolom terisi salah). Pemakaian: reg_fee_bayar($get_biaya)['nominal_bayar'].
 *
 * Kontrak: utk semua kombinasi dgn diskon_pendaftaran_persen = 0,
 * hasil = persis perhitungan lama ($get_biaya->nominal_pendaftaran).
 */
if (!function_exists('reg_fee_bayar')) {
	function reg_fee_bayar($biaya_row, $is_internal = false)
	{
		$nominal = (int) $biaya_row->nominal_pendaftaran;
		// nominal internal dipakai hanya bila sudah diisi (>0); 0 = belum dikonfigurasi
		if ($is_internal && isset($biaya_row->nominal_pendaftaran_internal) && (int) $biaya_row->nominal_pendaftaran_internal > 0) {
			$nominal = (int) $biaya_row->nominal_pendaftaran_internal;
		}

		$diskon = isset($biaya_row->diskon_pendaftaran_persen) ? (float) $biaya_row->diskon_pendaftaran_persen : 0.0;
		// guard: diskon reg fee hanya SD
		$jenjang = isset($biaya_row->jenjang) ? strtoupper(trim($biaya_row->jenjang)) : '';
		if ($jenjang !== 'SD') {
			$diskon = 0.0;
		}

		return array(
			'nominal_asli'  => $nominal,
			'diskon_persen' => $diskon,
			'nominal_bayar' => (int) round($nominal * (1 - ($diskon / 100))),
		);
	}
}
