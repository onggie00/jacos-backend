<!-- Content Header (Page header) -->
<section class="content-header">
   <h1>
      Buku Tamu <small><?php echo cclang('detail', ['Buku Tamu']); ?></small>
   </h1>
   <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url('administrator/buku_tamu'); ?>">Buku Tamu</a></li>
      <li class="active"><?php echo cclang('detail'); ?></li>
   </ol>
</section>
<!-- Main content -->
<section class="content">
   <div class="row">
      <div class="col-md-12">
         <div class="box box-warning">
            <div class="box-body">

               <!-- Widget: user widget style 1 -->
               <div class="box box-widget widget-user-2">
                  <div class="widget-user-header">
                     <div class="pull-right" style="margin:5px 10px 0 0">
                        <span class="label bg-<?php echo isset($badge[$row['status']]) ? _ent($badge[$row['status']]) : 'default'; ?>" style="font-size:13px"><?php echo _ent($row['status']); ?></span>
                     </div>
                     <div class="widget-user-image">
                        <img class="img-circle" src="<?php echo BASE_ASSET; ?>/img/view.png" alt="User Avatar">
                     </div>
                     <!-- /.widget-user-image -->
                     <h3 class="widget-user-username"><?php echo _ent($row['nama_orangtua']); ?></h3>
                     <h5 class="widget-user-desc">Detail Tamu — <?php echo _ent($row['kode_tiket']); ?></h5>
                     <hr>
                  </div>

                  <div class="form-horizontal" name="form_buku_tamu" id="form_buku_tamu">

                     <div class="form-group">
                        <label class="col-sm-2 control-label">Kode Tiket</label>
                        <div class="col-sm-8"><?php echo _ent($row['kode_tiket']); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Nama Orangtua</label>
                        <div class="col-sm-8"><?php echo _ent($row['nama_orangtua']); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Nama Panggilan Anak</label>
                        <div class="col-sm-8"><?php echo _ent($row['nama_panggilan_anak']); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Usia Anak</label>
                        <div class="col-sm-8"><?php echo _ent($row['usia_anak_tahun'] . ' tahun ' . $row['usia_anak_bulan'] . ' bulan'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Jenjang Minat</label>
                        <div class="col-sm-8"><?php echo _ent($row['jenjang_minat']); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Tahun Ajaran</label>
                        <div class="col-sm-8"><?php echo _ent($row['tahun_ajaran']); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">No. WhatsApp</label>
                        <div class="col-sm-8"><?php echo _ent($row['no_whatsapp'] ? $row['no_whatsapp'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Email</label>
                        <div class="col-sm-8"><?php echo _ent($row['email'] ? $row['email'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Topik Ditanyakan</label>
                        <div class="col-sm-8"><?php
                           $topik_arr = json_decode((string) $row['topik_ditanyakan'], TRUE);
                           echo _ent(is_array($topik_arr) && ! empty($topik_arr) ? implode(', ', $topik_arr) : '-');
                        ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Ingin Tour</label>
                        <div class="col-sm-8"><?php echo _ent($row['ingin_tour'] ? 'Ya' : 'Tidak'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Tanggal Kunjungan</label>
                        <div class="col-sm-8"><?php echo _ent($row['tanggal_kunjungan'] ? $row['tanggal_kunjungan'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Sesi Kunjungan</label>
                        <div class="col-sm-8"><?php echo _ent($row['sesi_kunjungan'] ? $row['sesi_kunjungan'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Jumlah Peserta</label>
                        <div class="col-sm-8"><?php echo _ent($row['jumlah_peserta'] !== NULL ? $row['jumlah_peserta'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Anak Ikut</label>
                        <div class="col-sm-8"><?php echo _ent(($row['anak_ikut'] === NULL || $row['anak_ikut'] === '') ? '-' : ($row['anak_ikut'] ? 'Ya' : 'Tidak')); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Sumber Informasi</label>
                        <div class="col-sm-8"><?php echo _ent($row['sumber_info'] ? $row['sumber_info'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Sumber (Lainnya)</label>
                        <div class="col-sm-8"><?php echo _ent($row['sumber_info_lainnya'] ? $row['sumber_info_lainnya'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Pesan</label>
                        <div class="col-sm-8"><?php echo _ent($row['pesan'] ? $row['pesan'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Check-in</label>
                        <div class="col-sm-8"><?php echo _ent($row['checkin_at'] ? $row['checkin_at'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Check-out</label>
                        <div class="col-sm-8"><?php echo _ent($row['checkout_at'] ? $row['checkout_at'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Consent</label>
                        <div class="col-sm-8"><?php echo _ent($row['consent_at'] ? $row['consent_at'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Dibuat</label>
                        <div class="col-sm-8"><?php echo _ent($row['created_at']); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Diubah</label>
                        <div class="col-sm-8"><?php echo _ent($row['updated_at'] ? $row['updated_at'] : '-'); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">IP / User Agent</label>
                        <div class="col-sm-8"><?php echo _ent($row['ip_address'] . ($row['user_agent'] ? ' — ' . $row['user_agent'] : '')); ?></div>
                     </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label">Catatan Admin</label>
                        <div class="col-sm-8"><?php echo _ent($row['catatan_admin'] ? $row['catatan_admin'] : '-'); ?></div>
                     </div>

                     <br>
                     <br>

                     <!-- Riwayat status -->
                     <div class="col-sm-offset-2 col-sm-8">
                        <div class="panel panel-default">
                           <div class="panel-heading"><i class="fa fa-history"></i> <strong>Riwayat Status</strong></div>
                           <div class="panel-body">
                              <ul style="margin:0;padding-left:18px">
                                 <?php if ( ! empty($row['status_changed_at'])): ?>
                                 <li><strong><?php echo _ent($row['status']); ?></strong> — <?php echo _ent($row['status_changed_at']); ?><?php echo _ent($row['status_changed_by'] ? (' (oleh user id ' . $row['status_changed_by'] . ')') : ''); ?></li>
                                 <?php endif; ?>
                                 <?php if ( ! empty($row['checkin_at'])): ?>
                                 <li><i class="fa fa-sign-in text-green"></i> Check-in: <?php echo _ent($row['checkin_at']); ?></li>
                                 <?php endif; ?>
                                 <?php if ( ! empty($row['checkout_at'])): ?>
                                 <li><i class="fa fa-sign-out text-red"></i> Check-out: <?php echo _ent($row['checkout_at']); ?></li>
                                 <?php endif; ?>
                                 <li><i class="fa fa-plus text-blue"></i> Dibuat: <?php echo _ent($row['created_at']); ?></li>
                                 <?php if ( ! empty($row['updated_at'])): ?>
                                 <li><i class="fa fa-edit text-yellow"></i> Terakhir diubah: <?php echo _ent($row['updated_at']); ?></li>
                                 <?php endif; ?>
                              </ul>
                           </div>
                        </div>
                     </div>

                     <!-- Aksi (transisi/checkin/checkout/catatan/hapus) -->
                     <?php is_allowed('bukutamu_update', function() use ($row, $transisi, $badge) { ?>
                     <div class="col-sm-offset-2 col-sm-8">
                        <div class="panel panel-success">
                           <div class="panel-heading"><i class="fa fa-bolt"></i> <strong>Aksi</strong></div>
                           <div class="panel-body">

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

                        <div class="panel panel-info">
                           <div class="panel-heading"><i class="fa fa-pencil"></i> <strong>Ubah Catatan Admin</strong></div>
                           <div class="panel-body">
                              <form action="<?php echo site_url('administrator/buku_tamu/catatan_save'); ?>" method="post">
                                 <input type="hidden" name="id" value="<?php echo _ent($row['id']); ?>">
                                 <textarea name="catatan_admin" class="form-control" rows="3" maxlength="2000" placeholder="Catatan internal (maks 2000 karakter)..."><?php echo _ent($row['catatan_admin'] ? $row['catatan_admin'] : ''); ?></textarea>
                                 <button type="submit" class="btn btn-info" style="margin-top:8px"><i class="fa fa-save"></i> Simpan Catatan</button>
                              </form>
                           </div>
                        </div>
                     </div>
                     <?php }); ?>
                  </div>
               </div>
               <!-- /.widget-user -->

               <div class="view-nav" style="margin-top:10px">
                  <a class="btn btn-flat btn-default btn_action" id="btn_back" title="back" href="<?php echo site_url('administrator/buku_tamu'); ?>"><i class="fa fa-undo"></i> Kembali ke Daftar</a>
               </div>

            </div>
            <!--/box body -->
         </div>
         <!--/box -->
      </div>
   </div>
</section>
<!-- /.content -->
