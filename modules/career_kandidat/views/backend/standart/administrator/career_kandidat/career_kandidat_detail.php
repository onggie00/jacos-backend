<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Detail kandidat (perm career_kandidat_detail): profil PII lengkap +
 * item profil + daftar lamaran + INFO dokumen (unduh tetap di pelamar).
 * Gaya layout mengikuti career_pelamar_view; semua output html_escape.
 */

/** Inisial nama untuk avatar detail kandidat. */
if ( ! function_exists('career_kandidat_inisial')) {
function career_kandidat_inisial($nama)
{
	$nama = trim((string) $nama);
	if ($nama === '') return '?';
	$potongan = preg_split('/\s+/', $nama);
	if (count($potongan) >= 2) {
		return strtoupper(mb_substr($potongan[0], 0, 1) . mb_substr($potongan[count($potongan) - 1], 0, 1));
	}
	return strtoupper(mb_substr($potongan[0], 0, 2));
}
}

// Label jenis kelamin dari nilai enum API (male/female).
function career_kandidat_gender($v)
{
	if ($v === 'male') return 'Laki-laki';
	if ($v === 'female') return 'Perempuan';
	return $v !== NULL && $v !== '' ? $v : '—';
}
?>
<link rel="stylesheet" href="<?= BASE_ASSET; ?>css/labs-ui/labs-ui.css">
<script src="<?= BASE_ASSET; ?>js/labs-ui/labs-ui-init.js"></script>

<section class="content-header">
	<h1>Detail Kandidat <small>id <?= (int) $kandidat->id_candidate; ?></small></h1>
	<ol class="breadcrumb">
		<li><a href="<?= site_url('administrator'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
		<li><a href="<?= site_url('administrator/career_kandidat'); ?>">Kandidat Karier</a></li>
		<li class="active">Detail</li>
	</ol>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="labs-card">
				<div class="labs-card__header">
					<div class="labs-card__title">
						<span class="labs-avatar"><?= html_escape(career_kandidat_inisial($kandidat->full_name)); ?></span>
						<span><?= html_escape($kandidat->full_name); ?><br>
							<small><?= html_escape($kandidat->email); ?></small></span>
					</div>
					<div class="labs-row-actions">
						<span class="labs-badge labs-badge--solid labs-badge--primary">ID <?= (int) $kandidat->id_candidate; ?></span>
						<span class="labs-badge <?= (int) $kandidat->is_active === 1 ? 'labs-badge--success' : 'labs-badge--danger'; ?>"><span class="dot"></span><?= (int) $kandidat->is_active === 1 ? 'Aktif' : 'Nonaktif'; ?></span>
						<span class="labs-badge labs-badge--default">Login terakhir <?= $kandidat->last_login_at !== NULL ? html_escape($kandidat->last_login_at) : 'belum pernah'; ?></span>
						<a href="<?= site_url('administrator/career_kandidat'); ?>" class="labs-btn labs-btn--default labs-btn--xs"><i class="fa fa-arrow-left"></i> Kembali</a>
					</div>
				</div>
				<div class="labs-card__body">

					<!-- Profil PII lengkap (career_candidate_profiles) -->
					<div class="labs-modal-section">
						<div class="labs-modal-section__title"><i class="fa fa-user"></i> Profil kandidat</div>
						<?php if ($kandidat->phone !== NULL || $kandidat->place_of_birth !== NULL || $kandidat->address !== NULL): ?>
						<div class="labs-table-wrap">
							<div class="labs-table-scroll">
								<table class="labs-table">
									<tr><th width="220">Nama lengkap</th><td><?= html_escape($kandidat->full_name); ?></td></tr>
									<tr><th>Email</th><td><?= html_escape($kandidat->email); ?></td></tr>
									<tr><th>Telepon</th><td><?= $kandidat->phone !== NULL ? html_escape($kandidat->phone) : '—'; ?></td></tr>
									<tr><th>Tempat lahir</th><td><?= $kandidat->place_of_birth !== NULL ? html_escape($kandidat->place_of_birth) : '—'; ?></td></tr>
									<tr><th>Tanggal lahir</th><td><?= $kandidat->date_of_birth !== NULL ? html_escape($kandidat->date_of_birth) : '—'; ?></td></tr>
									<tr><th>Jenis kelamin</th><td><?= html_escape(career_kandidat_gender($kandidat->gender)); ?></td></tr>
									<tr><th>Alamat</th><td><?= $kandidat->address !== NULL ? nl2br(html_escape($kandidat->address)) : '—'; ?></td></tr>
									<tr><th>Ringkasan diri</th><td><?= $kandidat->summary !== NULL ? nl2br(html_escape($kandidat->summary)) : '—'; ?></td></tr>
								</table>
							</div>
						</div>
						<?php else: ?>
							<p class="text-muted">Profil belum diisi kandidat.</p>
						<?php endif; ?>
					</div>

					<!-- Item profil: pendidikan & riwayat (career_candidate_items) -->
					<div class="labs-modal-section labs-mt-5">
						<div class="labs-modal-section__title"><i class="fa fa-graduation-cap"></i> Pendidikan &amp; riwayat</div>
						<?php if ( ! empty($items)): ?>
						<div class="labs-table-wrap">
							<div class="labs-table-scroll">
								<table class="labs-table">
									<thead><tr><th width="140">Tipe</th><th>Judul</th><th>Institusi</th><th width="200">Periode</th><th>Deskripsi</th></tr></thead>
									<tbody>
									<?php foreach ($items as $it): ?>
										<tr>
											<td><span class="labs-badge labs-badge--default"><?= html_escape($it->item_type); ?></span></td>
											<td><?= $it->title !== NULL ? html_escape($it->title) : '—'; ?></td>
											<td><?= $it->institution !== NULL ? html_escape($it->institution) : '—'; ?></td>
											<td class="labs-cell-muted"><?= $it->start_date !== NULL ? html_escape($it->start_date) : '—'; ?> → <?= $it->end_date !== NULL ? html_escape($it->end_date) : '—'; ?></td>
											<td><?= $it->description !== NULL ? nl2br(html_escape($it->description)) : '—'; ?></td>
										</tr>
									<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</div>
						<?php else: ?>
							<p class="text-muted small">Tidak ada item profil tercatat.</p>
						<?php endif; ?>
					</div>

					<!-- Daftar lamaran -->
					<div class="labs-modal-section labs-mt-5">
						<div class="labs-modal-section__title"><i class="fa fa-file-text"></i> Daftar lamaran</div>
						<?php if ( ! empty($lamarans)): ?>
						<div class="labs-table-wrap">
							<div class="labs-table-scroll">
								<table class="labs-table">
									<thead><tr><th width="80">ID</th><th>Lowongan</th><th width="120">Tipe</th><th width="150">Status</th><th width="170">Dibuat</th><th width="170">Kirim</th></tr></thead>
									<tbody>
									<?php foreach ($lamarans as $l): ?>
										<tr>
											<td class="labs-cell-numeric"><?= (int) $l->id_application; ?></td>
											<td><?= $l->title !== NULL ? html_escape($l->title) : '—'; ?></td>
											<td><span class="labs-badge <?= $l->job_type === 'karyawan' ? 'labs-badge--info' : 'labs-badge--default'; ?>"><?= html_escape($l->job_type !== NULL ? $l->job_type : '—'); ?></span></td>
											<td><span class="labs-badge labs-badge--default"><?= $l->status !== NULL ? html_escape($l->status) : '—'; ?></span></td>
											<td class="labs-cell-muted"><?= $l->created_at !== NULL ? html_escape($l->created_at) : '—'; ?></td>
											<td class="labs-cell-muted"><?= $l->submitted_at !== NULL ? html_escape($l->submitted_at) : '—'; ?></td>
										</tr>
									<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</div>
						<?php else: ?>
							<p class="text-muted small">Kandidat belum pernah melamar.</p>
						<?php endif; ?>
					</div>

					<!-- Info dokumen (unduh tetap di modul pelamar) -->
					<div class="labs-modal-section labs-mt-5">
						<div class="labs-modal-section__title"><i class="fa fa-paperclip"></i> Dokumen kandidat (info — unduh lewat modul pelamar)</div>
						<?php if ( ! empty($dokumens)): ?>
						<div class="labs-table-wrap">
							<div class="labs-table-scroll">
								<table class="labs-table">
									<thead><tr><th width="80">Lamaran</th><th>Nama berkas</th><th width="80">Versi</th><th width="140">Tipe</th><th width="110">Ukuran</th><th width="170">Diunggah</th></tr></thead>
									<tbody>
									<?php foreach ($dokumens as $d): ?>
										<tr>
											<td class="labs-cell-numeric">#<?= (int) $d->id_application; ?></td>
											<td><?= $d->original_name !== NULL ? html_escape($d->original_name) : '—'; ?></td>
											<td><span class="labs-badge labs-badge--default">v<?= html_escape($d->version); ?></span></td>
											<td class="labs-cell-muted"><?= $d->mime_type !== NULL ? html_escape($d->mime_type) : '—'; ?></td>
											<td class="labs-cell-muted"><?= number_format((int) $d->file_size / 1024, 1); ?> KB</td>
											<td class="labs-cell-muted"><?= $d->uploaded_at !== NULL ? html_escape($d->uploaded_at) : '—'; ?></td>
										</tr>
									<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</div>
						<?php else: ?>
							<p class="text-muted small">Tidak ada dokumen tercatat.</p>
						<?php endif; ?>
					</div>

				</div>
			</div>
		</div>
	</div>
</section>
