<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Form konversi pelamar → pegawai (fase PEGAWAI).
 * Pratinjau data kandidat + form field admin; mirror pola career_guru.
 */
$app = isset($app) ? $app : null;
if ( ! $app) { return; }

?>
<link rel="stylesheet" href="<?= BASE_ASSET; ?>css/labs-ui/labs-ui.css">
<script src="<?= BASE_ASSET; ?>js/labs-ui/labs-ui-init.js"></script>

<section class="content-header">
	<h1>
		Konversi Pelamar &arrow; Pegawai
		<small class="labs-text-muted">Salin data kandidat ke data pegawai</small>
	</h1>
	<ol class="breadcrumb">
		<li><a href="<?= base_url('administrator'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
		<li><a href="<?= site_url('administrator/career_pelamar'); ?>">Pelamar Karier</a></li>
		<li><a href="<?= site_url('administrator/career_pelamar/view/' . (int) $app->id_application); ?>">Detail</a></li>
		<li class="active">Konversi</li>
	</ol>
</section>

<section class="content">
<div id="career_konversi">

	<?php if ( ! empty($peringatan)): ?>
		<div class="alert alert-warning"><?= html_escape($peringatan); ?></div>
	<?php endif; ?>

	<div class="labs-card">
		<div class="labs-card__header">
			<h3 class="labs-card__title"><i class="fa fa-exchange"></i> Data pelamar diterima (lowongan karyawan)</h3>
		</div>
		<div class="labs-card__body">
			<div class="labs-table-wrap">
				<div class="labs-table-scroll">
					<table class="labs-table">
						<tbody>
						<tr><th style="width:200px;">Lamaran</th><td>#<?= (int) $app->id_application; ?></td></tr>
						<tr><th>Lowongan</th><td><?= html_escape($app->judul_lowongan); ?> (job_type: <?= html_escape($app->job_type); ?>)</td></tr>
						<tr><th>Kandidat</th><td><?= html_escape($app->full_name); ?></td></tr>
						<tr><th>Email kandidat</th><td><?= html_escape($app->email); ?></td></tr>
						<tr><th>Status</th><td><span class="labs-badge labs-badge--info"><?= html_escape($app->status); ?></span></td></tr>
						<tr><th>Diajukan</th><td><?= html_escape($app->submitted_at); ?></td></tr>
						<tr><th>Telepon (profil)</th><td><?= html_escape($profil ? $profil->phone : '—'); ?></td></tr>
						<tr><th>Tempat / Tgl Lahir</th><td><?= html_escape($profil ? $profil->place_of_birth : '—'); ?>, <?= html_escape($profil ? $profil->date_of_birth : '—'); ?></td></tr>
						<tr><th>Jenis kelamin</th><td><?= $profil && $profil->gender === 'male' ? 'Laki-laki' : ($profil && $profil->gender === 'female' ? 'Perempuan' : '—'); ?></td></tr>
						<tr><th>Alamat (profil)</th><td><?= html_escape($profil ? $profil->address : '—'); ?></td></tr>
						<tr><th>Pendidikan terbaru</th><td>
							<?php if ($pendidikan_terbaru): ?>
								<?= html_escape($pendidikan_terbaru->title); ?>
								<?php if ($pendidikan_terbaru->institution): ?>— <?= html_escape($pendidikan_terbaru->institution); ?><?php endif; ?>
								<?php if ($pendidikan_terbaru->end_date): ?>(<?= html_escape($pendidikan_terbaru->end_date); ?>)<?php endif; ?>
							<?php else: ?>
								<span class="labs-text-muted">Tidak ada item pendidikan.</span>
							<?php endif; ?>
						</td></tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<?php echo form_open('', array('id' => 'form_konversi_pegawai', 'class' => 'form-horizontal')); ?>
	<input type="hidden" name="id_application" value="<?= (int) $app->id_application; ?>">
	<?= career_csrf_field(); ?>

	<div class="labs-card">
		<div class="labs-card__header">
			<h3 class="labs-card__title"><i class="fa fa-user-plus"></i> Form pembekal pegawai</h3>
		</div>
		<div class="labs-card__body">
			<div class="row">
				<div class="col-md-6">
					<h5><b>Data kepegawaian</b></h5>
					<div class="alert alert-info" style="font-size:12.5px;">
						Tempat/tgl lahir, jenis kelamin, alamat, dan telepon otomatis DISALIN dari profil kandidat (data karier tetap utuh).
						<br>NPP, presensi role, dan akun login pegawai <b>tidak diisi di form ini</b> — dikelola manual di modul Pegawai setelah konversi selesai.
					</div>

					<div class="form-group">
						<label for="kp_emp_code">Emp Code <span class="text-danger">*</span></label>
						<input type="text" name="emp_code" id="kp_emp_code" class="form-control" maxlength="255" required>
						<span class="help-block">Wajib unik di tabel pegawai (tidak boleh dipakai pegawai aktif lain).</span>
					</div>
					<div class="form-group">
						<label for="kp_email">Email pegawai <span class="text-danger">*</span></label>
						<input type="email" name="email" id="kp_email" class="form-control" maxlength="255" required value="<?= html_escape(strtolower(trim($app->email))); ?>">
						<span class="help-block">Wajib unik di tabel pegawai (tidak boleh dipakai pegawai aktif lain).</span>
					</div>
					<div class="form-group">
						<label for="kp_id_posisi">Posisi <span class="text-danger">*</span></label>
						<select name="id_posisi" id="kp_id_posisi" class="form-control" required>
							<option value="">— pilih —</option>
							<?php foreach ($posisi as $p): ?>
								<option value="<?= (int) $p->id_posisi; ?>"><?= html_escape($p->nama); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="form-group">
						<label for="kp_unit">Unit</label>
						<input type="text" name="unit" id="kp_unit" class="form-control" maxlength="255">
					</div>
					<div class="form-group">
						<label for="kp_status_kepegawaian">Status kepegawaian</label>
						<input type="text" name="status_kepegawaian" id="kp_status_kepegawaian" class="form-control" maxlength="255">
					</div>
				</div>

				<div class="col-md-6">
					<h5><b>Data pendidikan (opsional)</b></h5>

					<div class="form-group">
						<label for="kp_pendidikan_terakhir">Pendidikan terakhir</label>
						<input type="text" name="pendidikan_terakhir" id="kp_pendidikan_terakhir" class="form-control" maxlength="50">
					</div>
					<div class="form-group">
						<label for="kp_universitas">Universitas</label>
						<input type="text" name="universitas" id="kp_universitas" class="form-control" maxlength="200">
					</div>
					<div class="form-group">
						<label for="kp_jurusan">Jurusan</label>
						<input type="text" name="jurusan" id="kp_jurusan" class="form-control" maxlength="150">
					</div>
					<div class="form-group">
						<label for="kp_tahun_lulus">Tahun lulus</label>
						<input type="number" name="tahun_lulus" id="kp_tahun_lulus" class="form-control" min="1900" max="2100">
					</div>
				</div>
			</div>

			<div class="row" style="margin-top: 15px;">
				<div class="col-md-12">
					<button type="submit" class="labs-btn labs-btn--primary" id="btn_simpan">
						<i class="fa fa-save"></i> Simpan Konversi
					</button>
					<a href="<?= site_url('administrator/career_pelamar/view/' . (int) $app->id_application); ?>" class="labs-btn labs-btn--default">Batal</a>
				</div>
			</div>
		</div>
	</div>
	<?php echo form_close(); ?>
</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
	var form = document.getElementById('form_konversi_pegawai');
	form.addEventListener('submit', function (e) {
		e.preventDefault();
		var btn = document.getElementById('btn_simpan');
		var fd = new FormData(form);
		btn.disabled = true;
		btn.textContent = 'Menyimpan…';
		fetch('<?= site_url('administrator/career_pegawai/konversi_simpan_post/' . (int) $app->id_application); ?>', {
			method: 'POST',
			body: fd,
			credentials: 'same-origin'
		}).then(function (r) { return r.json(); }).then(function (j) {
			if (j && j.success) {
				window.location.href = j.redirect || '<?= site_url('administrator/career_pelamar/view/' . (int) $app->id_application); ?>';
				return;
			}
			window.alert((j && j.message) ? j.message : 'Gagal menyimpan.');
		}).catch(function () {
			window.alert('Gagal — koneksi.');
		}).finally(function () {
			btn.disabled = false;
			btn.innerHTML = '<i class="fa fa-save"></i> Simpan Konversi';
		});
	});
});
</script>
