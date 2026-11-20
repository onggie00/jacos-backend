<style>
.table-info-detail th { width: 200px; background: #f8f9fa; font-weight: 600; font-size: 13px; vertical-align: top; }
.table-info-detail td { font-size: 13px; }
.timeline-item { padding-bottom: 8px; }
.btn-action { border-radius: 3px; }
@media (max-width: 768px) {
   .content-header > h1 { font-size:18px; }
   .table-info-detail th, .table-info-detail td { display:block; width:100%; }
   .table-info-detail { border:0; }
   .btn-action { width:100%; margin-bottom:5px; }
}
</style>

<!-- Content Header -->
<section class="content-header">
   <h1>Buku Tamu <small>Detail</small></h1>
   <ol class="breadcrumb">
      <li><a href="<?php echo site_url('administrator/dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url('administrator/buku_tamu/tamu'); ?>">Buku Tamu</a></li>
      <li class="active"><?php echo _ent($row['kode_tiket']); ?></li>
   </ol>
</section>

<!-- Main content -->
<section class="content">
   <div class="row">
      <div class="col-md-12">
         <div class="box box-warning">

            <div class="box-header with-border">
               <h3 class="box-title">
                  <i class="fa fa-user"></i> <?php echo _ent($row['nama_orangtua']); ?>
                  <span class="label bg-<?php echo isset($badge[$row['status']]) ? _ent($badge[$row['status']]) : 'default'; ?>" style="margin-left:10px"><?php echo _ent($row['status']); ?></span>
               </h3>
               <div class="box-tools pull-right">
                  <a class="btn btn-sm btn-default" href="<?php echo site_url('administrator/buku_tamu/tamu'); ?>"><i class="fa fa-arrow-left"></i> Kembali</a>
               </div>
            </div>

            <div class="box-body">

               <div class="row">
                  <div class="col-md-8">
                     <table class="table table-info-detail table-striped">
                        <tr><th>Kode Tiket</th><td><?php echo _ent($row['kode_tiket']); ?></td></tr>
                        <tr><th>Nama Orangtua</th><td><?php echo _ent($row['nama_orangtua']); ?></td></tr>
                        <tr><th>Nama Panggilan Anak</th><td><?php echo _ent($row['nama_panggilan_anak']); ?></td></tr>
                        <tr><th>Usia Anak</th><td><?php echo _ent($row['usia_anak_tahun'] . ' tahun ' . $row['usia_anak_bulan'] . ' bulan'); ?></td></tr>
                        <tr><th>Jenjang Minat</th><td><?php echo _ent($row['jenjang_minat']); ?></td></tr>
                        <tr><th>Tahun Ajaran</th><td><?php echo _ent($row['tahun_ajaran']); ?></td></tr>
                        <tr><th>No. WhatsApp</th><td><?php echo _ent($row['no_whatsapp'] ? $row['no_whatsapp'] : '-'); ?></td></tr>
                        <tr><th>Email</th><td><?php echo _ent($row['email'] ? $row['email'] : '-'); ?></td></tr>
                        <tr><th>Topik Ditanyakan</th><td><?php
                           $topik_arr = json_decode((string) $row['topik_ditanyakan'], TRUE);
                           echo _ent(is_array($topik_arr) && ! empty($topik_arr) ? implode(', ', $topik_arr) : '-');
                        ?></td></tr>
                        <tr><th>Ingin Tour</th><td><?php echo _ent($row['ingin_tour'] ? 'Ya' : 'Tidak'); ?></td></tr>
                        <tr><th>Tanggal Kunjungan</th><td><?php echo _ent($row['tanggal_kunjungan'] ? $row['tanggal_kunjungan'] : '-'); ?></td></tr>
                        <tr><th>Sesi Kunjungan</th><td><?php echo _ent($row['sesi_kunjungan'] ? $row['sesi_kunjungan'] : '-'); ?></td></tr>
                        <tr><th>Jumlah Peserta</th><td><?php echo _ent($row['jumlah_peserta'] !== NULL ? $row['jumlah_peserta'] : '-'); ?></td></tr>
                        <tr><th>Anak Ikut</th><td><?php echo _ent(($row['anak_ikut'] === NULL || $row['anak_ikut'] === '') ? '-' : ($row['anak_ikut'] ? 'Ya' : 'Tidak')); ?></td></tr>
                        <tr><th>Sumber Informasi</th><td><?php echo _ent($row['sumber_info'] ? $row['sumber_info'] : '-'); ?></td></tr>
                        <tr><th>Sumber (Lainnya)</th><td><?php echo _ent($row['sumber_info_lainnya'] ? $row['sumber_info_lainnya'] : '-'); ?></td></tr>
                        <tr><th>Pesan</th><td><?php echo _ent($row['pesan'] ? $row['pesan'] : '-'); ?></td></tr>
                        <tr><th>Check-in</th><td><?php echo _ent($row['checkin_at'] ? $row['checkin_at'] : '-'); ?></td></tr>
                        <tr><th>Check-out</th><td><?php echo _ent($row['checkout_at'] ? $row['checkout_at'] : '-'); ?></td></tr>
                        <tr><th>Consent</th><td><?php echo _ent($row['consent_at'] ? $row['consent_at'] : '-'); ?></td></tr>
                        <tr><th>Dibuat</th><td><?php echo _ent($row['created_at']); ?></td></tr>
                        <tr><th>Diubah</th><td><?php echo _ent($row['updated_at'] ? $row['updated_at'] : '-'); ?></td></tr>
                        <tr><th>IP / User Agent</th><td><?php echo _ent($row['ip_address'] . ($row['user_agent'] ? ' — ' . $row['user_agent'] : '')); ?></td></tr>
                     </table>

                     <!-- Catatan admin -->
                     <?php is_allowed('bukutamu_update', function() use ($row) { ?>
                     <div class="box box-solid box-info" style="margin-top:10px">
                        <div class="box-header"><h3 class="box-title"><i class="fa fa-pencil"></i> Ubah Catatan Admin</h3></div>
                        <form class="box-body" action="<?php echo site_url('administrator/buku_tamu/catatan_save'); ?>" method="post">
                           <input type="hidden" name="id" value="<?php echo _ent($row['id']); ?>">
                           <textarea name="catatan_admin" class="form-control" rows="3" maxlength="2000" placeholder="Catatan internal (maks 2000 karakter)..."><?php echo _ent($row['catatan_admin'] ? $row['catatan_admin'] : ''); ?></textarea>
                           <button type="submit" class="btn btn-info" style="margin-top:8px"><i class="fa fa-save"></i> Simpan Catatan</button>
                        </form>
                     </div>
                     <?php }); ?>
                  </div>

                  <div class="col-md-4">

                     <!-- Riwayat status timeline -->
                     <div class="box box-primary">
                        <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-history"></i> Riwayat Status</h3></div>
                        <div class="box-body">
                           <ul class="timeline" style="margin:0">
                              <?php if ( ! empty($row['status_changed_at'])): ?>
                              <li class="timeline-item">
                                 <strong><?php echo _ent($row['status']); ?></strong>
                                 — <?php echo _ent($row['status_changed_at']); ?>
                                 <?php echo _ent($row['status_changed_by'] ? ('(oleh user id ' . $row['status_changed_by'] . ')') : ''); ?>
                              </li>
                              <?php endif; ?>
                              <?php if ( ! empty($row['checkin_at'])): ?>
                              <li class="timeline-item"><i class="fa fa-sign-in text-green"></i> Check-in: <?php echo _ent($row['checkin_at']); ?></li>
                              <?php endif; ?>
                              <?php if ( ! empty($row['checkout_at'])): ?>
                              <li class="timeline-item"><i class="fa fa-sign-out text-red"></i> Check-out: <?php echo _ent($row['checkout_at']); ?></li>
                              <?php endif; ?>
                              <li class="timeline-item"><i class="fa fa-plus text-blue"></i> Dibuat: <?php echo _ent($row['created_at']); ?></li>
                              <?php if ( ! empty($row['updated_at'])): ?>
                              <li class="timeline-item"><i class="fa fa-edit text-yellow"></i> Terakhir diubah: <?php echo _ent($row['updated_at']); ?></li>
                              <?php endif; ?>
                           </ul>
                        </div>
                     </div>

                     <!-- Aksi -->
                     <?php is_allowed('bukutamu_update', function() use ($row, $transisi, $badge) { ?>
                     <div class="box box-success">
                        <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-bolt"></i> Aksi</h3></div>
                        <div class="box-body">

                           <!-- Tombol transisi status (hanya target legal dari model) -->
                           <?php if ( ! empty($transisi)): ?>
                           <?php foreach ($transisi as $target): ?>
                           <form action="<?php echo site_url('administrator/buku_tamu/status_save'); ?>" method="post" style="margin-bottom:6px">
                              <input type="hidden" name="id" value="<?php echo _ent($row['id']); ?>">
                              <input type="hidden" name="status" value="<?php echo _ent($target); ?>">
                              <button type="submit" class="btn btn-block bg-<?php echo isset($badge[$target]) ? _ent($badge[$target]) : 'default'; ?>">
                                 <i class="fa fa-exchange"></i> Ubah status ke: <?php echo _ent($target); ?>
                              </button>
                           </form>
                           <?php endforeach; ?>
                           <?php endif; ?>

                           <?php if ($row['status'] === 'terjadwal'): ?>
                           <form action="<?php echo site_url('administrator/buku_tamu/checkin_save'); ?>" method="post" style="margin-bottom:6px">
                              <input type="hidden" name="id" value="<?php echo _ent($row['id']); ?>">
                              <button type="submit" class="btn btn-block bg-green"><i class="fa fa-sign-in"></i> Check-in</button>
                           </form>
                           <?php endif; ?>

                           <?php if ($row['status'] === 'hadir'): ?>
                           <form action="<?php echo site_url('administrator/buku_tamu/checkout_save'); ?>" method="post" style="margin-bottom:6px">
                              <input type="hidden" name="id" value="<?php echo _ent($row['id']); ?>">
                              <button type="submit" class="btn btn-block bg-teal"><i class="fa fa-sign-out"></i> Check-out</button>
                           </form>
                           <?php endif; ?>

                           <form action="<?php echo site_url('administrator/buku_tamu/delete'); ?>" method="post"
                                 onsubmit="return confirm('Hapus tamu ini? Data disembunyikan (soft delete).');">
                              <input type="hidden" name="id" value="<?php echo _ent($row['id']); ?>">
                              <button type="submit" class="btn btn-block btn-danger"><i class="fa fa-trash"></i> Hapus</button>
                           </form>
                        </div>
                     </div>
                     <?php }); ?>

                  </div>
               </div>

            </div>
         </div>
      </div>
   </div>
</section>
