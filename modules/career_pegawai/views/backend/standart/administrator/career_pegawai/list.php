<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Daftar pelamar accepted di lowongan job_type=karyawan (fase PEGAWAI):
 * belum dikonversi (tombol konversi bila ada izin) + sudah dikonversi
 * (lencana dengan taut ke data pegawai).
 */
$baris = isset($baris) ? $baris : array();
$bisa_konversi = isset($bisa_konversi) ? $bisa_konversi : false;
$konversi = isset($konversi) ? $konversi : 'belum';
$jumlah = isset($jumlah) ? (int) $jumlah : 0;
$pagination = isset($pagination) ? $pagination : '';

?>
<link rel="stylesheet" href="<?= BASE_ASSET; ?>css/labs-ui/labs-ui.css">
<script src="<?= BASE_ASSET; ?>js/labs-ui/labs-ui-init.js"></script>

<section class="content-header">
	<h1>
		Pelamar Karyawan
		<small class="labs-text-muted">Pelamar Diterima pada lowongan job_type=karyawan</small>
	</h1>
	<ol class="breadcrumb">
		<li><a href="<?= base_url('administrator'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
		<li class="active">Pelamar Karyawan</li>
	</ol>
</section>

<section class="content">
	<div class="labs-card">
		<div class="labs-card__header">
			<h3 class="labs-card__title"><i class="fa fa-users"></i> Pelamar diterima (karyawan)</h3>
		</div>
		<div class="labs-card__body">
			<div style="margin-bottom:10px;">
				<form method="get" action="<?= site_url('administrator/career_pegawai'); ?>" class="form-inline" style="display:inline-block;">
					<label for="filter_konversi" class="labs-text-muted" style="font-weight:normal;margin-right:5px;">Status konversi</label>
					<select name="konversi" id="filter_konversi" class="form-control input-sm" onchange="this.form.submit();">
						<option value="belum" <?= $konversi === 'belum' ? 'selected' : ''; ?>>Belum dikonversi</option>
						<option value="semua" <?= $konversi === 'semua' ? 'selected' : ''; ?>>Semua</option>
						<option value="sudah" <?= $konversi === 'sudah' ? 'selected' : ''; ?>>Sudah dikonversi</option>
					</select>
					<button type="submit" class="labs-btn labs-btn--default labs-btn--xs" style="margin-left:5px;">Filter</button>
				</form>
				<span class="labs-text-muted" style="margin-left:10px;">Menampilkan <?= count($baris); ?> dari <?= $jumlah; ?> lamaran.</span>
			</div>
			<div class="labs-table-wrap">
				<div class="labs-table-scroll">
					<table class="labs-table">
						<thead>
							<tr>
								<th>Lamaran</th>
								<th>Kandidat</th>
								<th>Email</th>
								<th>Lowongan</th>
								<th>Diajukan</th>
								<th>Status Konversi</th>
							</tr>
						</thead>
						<tbody>
						<?php if (empty($baris)): ?>
							<tr><td colspan="6" class="labs-text-muted">Belum ada pelamar diterima pada lowongan karyawan.</td></tr>
						<?php else: ?>
							<?php foreach ($baris as $b): ?>
							<tr>
								<td>#<?= (int) $b->id_application; ?></td>
								<td><?= html_escape($b->full_name); ?></td>
								<td><?= html_escape($b->email); ?></td>
								<td><?= html_escape($b->judul_lowongan); ?></td>
								<td><?= html_escape($b->submitted_at); ?></td>
								<td>
									<?php if ( ! empty($b->id_link)): ?>
										<span class="labs-badge labs-badge--solid labs-badge--secondary">
											Sudah jadi pegawai #<?= (int) $b->id_pegawai; ?>
											—
											<a href="<?= site_url('administrator/pegawai/view/' . (int) $b->id_pegawai); ?>">lihat pegawai</a>
											(<?= html_escape($b->converted_at); ?>)
										</span>
									<?php else: ?>
										<?php if (! empty($bisa_konversi)): ?>
											<a href="<?= site_url('administrator/career_pegawai/konversi/' . (int) $b->id_application); ?>" class="labs-btn labs-btn--info labs-btn--xs">
												<i class="fa fa-exchange"></i> Jadikan Pegawai
											</a>
										<?php endif; ?>
										<span class="labs-badge labs-badge--default">Belum dikonversi</span>
									<?php endif; ?>
								</td>
							</tr>
							<?php endforeach; ?>
						<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
			<?php if ($pagination): ?>
				<div class="labs-mt-4"><?= $pagination; ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
