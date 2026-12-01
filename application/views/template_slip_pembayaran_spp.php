<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>SLIP PEMBAYARAN</title>
</head>
<body style="font-family: times;">
	<?php $tahun_ajaran = $this->mymodel->getbywhere("tahun_ajaran","id_tahun_ajaran", $id_tahun_ajaran,"row")->label; ?>
		<table border="0" style="margin-top: 20px;">
			<tr>
				<td style="width: 100; text-align: center;padding-left: 20px"><img style="width:160px;height:50px;" src="<?php echo FCPATH . '/uploads/image_assets/logo_jacos_horizontal.png'; ?>" /></td>
				<td style="width: 400; text-align: center;text-align: center;font-weight:bold;font-size: 15pt;"><?php echo ($tipe_siswa == "ft") ? 'FRANCE TRACK' : strtoupper($tipe_siswa); ?> JAKARTA COSMOPOLITE ISLAMIC SCHOOL<br/>TAHUN AJARAN <?php echo str_replace("/", "-", $tahun_ajaran);//date('Y', strtotime('+1 years')) . '/' . date('Y', strtotime('+2 years')) ?></td>
				<td style="width: 100; text-align: center;padding-right: 20px;"><img style="width:130px;height:50px;" src="<?php echo FCPATH . '/uploads/'.$logo; ?>" /></td>
			</tr>
		</table>
	<hr style="border-width: 2px;">

	<table style="margin-top: 20px;margin-left: 50px;margin-right: 20px;">
		<tr>
			<td style="width: 600;font-size: 15pt;text-align: center;font-weight: bold;">SLIP PEMBAYARAN SPP</td>
		</tr>
	</table>

	<table style="margin-top: 50px;margin-left: 50px;margin-right: 20px;">
		<tr>
			<td style="text-align: left;padding-right: 300px;">Nomor Tagihan (Virtual Account)<br/><span style="font-weight: bold;font-size: 13pt;"><?php echo $va_number; ?></span></td>
			<td style="text-align: left;">Total Tagihan<br/><span style="font-weight: bold;font-size: 13pt;"><?php echo "Rp ".number_format($total_biaya,0, "", "."); ?></span></td>
		</tr>
	</table>

	<table style="margin-bottom:150px;margin-left: 50px;margin-right: 20px;">
		<tr>
			<td style="text-align: left;">Batas Pembayaran<br/><span style="font-weight: bold;color: red;"><?php echo $expired_datetime; ?></span></td>
		</tr>
	</table>

	<table style="margin-left: 50px;margin-right: 20px;">
		<tr>
			<td style="text-align: left;padding-top:5px;">Nama Siswa</td>
			<td>:</td>
			<td style="font-weight: bold;padding-bottom:5px;"><?php echo $siswa->nama_lengkap; ?></td>
		</tr>
		<tr>
			<td style="text-align: left;padding-top:5px;">Email</td>
			<td>:</td>
			<td style="font-weight: bold;padding-bottom:5px;"><?php echo $siswa->email; ?></td>
		</tr>
		<tr>
			<td style="text-align: left;padding-top:5px;">Tagihan Bulan</td>
			<td>:</td>
			<td style="font-weight: bold;padding-bottom:5px;"><?php echo $detail_bulan; ?></td>
		</tr>
	</table>

	<table style="margin-left: 50px;margin-right: 20px;">
		<tr>
			<td style="width: 600px;"><?php echo html_entity_decode($mohon_dibaca); ?></td>
		</tr>
	</table>
</body>
</html>