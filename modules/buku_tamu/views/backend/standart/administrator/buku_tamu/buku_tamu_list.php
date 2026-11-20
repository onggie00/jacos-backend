<style>
.btn-action {
  border: 1px solid;
  background: transparent;
  transition: all 0.2s ease;
  margin: 2px 1px;
  padding: 4px 10px;
  font-size: 12px;
  border-radius: 3px;
}
.btn-action i { margin-right: 4px; }
.btn-action-view { border-color: #3498db; color: #3498db !important; }
.btn-action-view:hover { background: #3498db; color: #fff !important; }
.table th { background: #f8f9fa; font-weight: 600; font-size: 13px; vertical-align: middle; }
.table td { font-size: 13px; vertical-align: middle; }
.table-wrap { overflow-x: auto; }
@media (max-width: 768px) {
   .content-header > h1 { font-size:18px; }
   .table { font-size:12px; }
   .table th, .table td { white-space:nowrap; }
   .filter-row .form-control { font-size:12px; }
}
</style>

<!-- Content Header -->
<section class="content-header">
   <h1>Buku Tamu <small>Daftar Tamu</small></h1>
   <ol class="breadcrumb">
      <li><a href="<?php echo site_url('administrator/dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url('administrator/buku_tamu'); ?>">Buku Tamu</a></li>
      <li class="active">Daftar</li>
   </ol>
</section>

<!-- Main content -->
<section class="content">
   <div class="row">
      <div class="col-md-12">
         <div class="box box-warning">

            <div class="box-header with-border">
               <h3 class="box-title">
                  <i class="fa fa-users"></i> Daftar Tamu
                  <span class="label bg-yellow" style="margin-left:10px"><?php echo _ent($total); ?> Data</span>
               </h3>
               <div class="box-tools pull-right">
                  <?php is_allowed('bukutamu_export', function() use ($flt) { ?>
                  <a class="btn btn-sm btn-success" target="_blank"
                     href="<?php echo site_url('apibukutamu/admin/export') . '?' . http_build_query($flt); ?>">
                     <i class="fa fa-file-excel-o"></i> Export XLS
                  </a>
                  <?php }); ?>
                  <a class="btn btn-sm btn-default" href="<?php echo site_url('administrator/buku_tamu'); ?>">
                     <i class="fa fa-dashboard"></i> Dashboard
                  </a>
               </div>
            </div>

            <div class="box-body">

               <form name="form_buku_tamu" id="form_buku_tamu" action="<?php echo base_url('administrator/buku_tamu/tamu'); ?>" method="get">

                  <!-- Keyword -->
                  <div class="row" style="margin-bottom:15px">
                     <div class="col-md-5">
                        <div class="input-group">
                           <input type="text" class="form-control" name="q" placeholder="Cari nama orangtua / anak / kode tiket..."
                                  value="<?php echo htmlspecialchars($this->input->get('q'), ENT_QUOTES, 'UTF-8'); ?>">
                           <span class="input-group-btn">
                              <button type="submit" class="btn btn-flat btn-primary"><i class="fa fa-search"></i> Cari</button>
                              <a class="btn btn-flat btn-default" href="<?php echo base_url('administrator/buku_tamu/tamu'); ?>"><i class="fa fa-undo"></i></a>
                           </span>
                        </div>
                     </div>
                     <div class="col-md-4 text-right">
                        <?php if ( ! empty($flt['status']) || ! empty($flt['jenjang_minat']) || ! empty($flt['tahun_ajaran']) || ! empty($flt['sumber_info']) || ! empty($flt['tanggal_dibuat_awal']) || ! empty($flt['tanggal_dibuat_akhir']) || ! empty($flt['kunjungan_awal']) || ! empty($flt['kunjungan_akhir'])): ?>
                        <span class="text-muted" style="line-height:34px">Filter aktif — kosongkan lalu Cari untuk reset.</span>
                        <?php endif; ?>
                     </div>
                  </div>

                  <!-- Filter dropdown -->
                  <div class="row filter-row">
                     <div class="col-md-2 col-sm-4 col-xs-6">
                        <label>Status</label>
                        <select class="form-control" name="status">
                           <option value="">Semua</option>
                           <?php foreach ($statuses as $st): ?>
                           <option value="<?php echo _ent($st); ?>" <?php echo (isset($flt['status']) && $flt['status'] === $st) ? 'selected' : ''; ?>><?php echo _ent($st); ?></option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                     <div class="col-md-2 col-sm-4 col-xs-6">
                        <label>Jenjang Minat</label>
                        <select class="form-control" name="jenjang_minat">
                           <option value="">Semua</option>
                           <?php foreach ($options['jenjang_minat'] as $op): ?>
                           <option value="<?php echo _ent($op); ?>" <?php echo (isset($flt['jenjang_minat']) && $flt['jenjang_minat'] === $op) ? 'selected' : ''; ?>><?php echo _ent($op); ?></option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                     <div class="col-md-2 col-sm-4 col-xs-6">
                        <label>Tahun Ajaran</label>
                        <select class="form-control" name="tahun_ajaran">
                           <option value="">Semua</option>
                           <?php foreach ($options['tahun_ajaran'] as $op): ?>
                           <option value="<?php echo _ent($op); ?>" <?php echo (isset($flt['tahun_ajaran']) && $flt['tahun_ajaran'] === $op) ? 'selected' : ''; ?>><?php echo _ent($op); ?></option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                     <div class="col-md-2 col-sm-4 col-xs-6">
                        <label>Sumber Info</label>
                        <select class="form-control" name="sumber_info">
                           <option value="">Semua</option>
                           <?php foreach ($options['sumber_info'] as $op): ?>
                           <option value="<?php echo _ent($op); ?>" <?php echo (isset($flt['sumber_info']) && $flt['sumber_info'] === $op) ? 'selected' : ''; ?>><?php echo _ent($op); ?></option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                     <div class="col-md-2 col-sm-4 col-xs-6">
                        <label>Dibuat Dari</label>
                        <input type="date" class="form-control" name="tanggal_dibuat_awal" value="<?php echo isset($flt['tanggal_dibuat_awal']) ? _ent($flt['tanggal_dibuat_awal']) : ''; ?>">
                     </div>
                     <div class="col-md-2 col-sm-4 col-xs-6">
                        <label>Dibuat S/d</label>
                        <input type="date" class="form-control" name="tanggal_dibuat_akhir" value="<?php echo isset($flt['tanggal_dibuat_akhir']) ? _ent($flt['tanggal_dibuat_akhir']) : ''; ?>">
                     </div>
                     <div class="col-md-2 col-sm-4 col-xs-6">
                        <label>Kunjungan Dari</label>
                        <input type="date" class="form-control" name="kunjungan_awal" value="<?php echo isset($flt['kunjungan_awal']) ? _ent($flt['kunjungan_awal']) : ''; ?>">
                     </div>
                     <div class="col-md-2 col-sm-4 col-xs-6">
                        <label>Kunjungan S/d</label>
                        <input type="date" class="form-control" name="kunjungan_akhir" value="<?php echo isset($flt['kunjungan_akhir']) ? _ent($flt['kunjungan_akhir']) : ''; ?>">
                     </div>
                     <div class="col-md-12" style="margin-top:8px">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Terapkan Filter</button>
                     </div>
                  </div>
               </form>

               <hr>

               <div class="table-wrap">
                  <table class="table table-hover table-striped">
                     <thead>
                        <tr>
                           <th>#</th>
                           <th>Kode Tiket</th>
                           <th>Nama Orangtua</th>
                           <th>Nama Anak</th>
                           <th>Jenjang</th>
                           <th>Tahun Ajaran</th>
                           <th>Kunjungan</th>
                           <th>Sumber</th>
                           <th>Status</th>
                           <th>Dibuat</th>
                           <th></th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php if (empty($rows)): ?>
                        <tr><td colspan="11" class="text-center text-muted">Tidak ada data.</td></tr>
                        <?php endif; ?>
                        <?php $no = 1 + (int) $this->uri->segment(4); ?>
                        <?php foreach ($rows as $r): ?>
                        <tr>
                           <td><?php echo _ent($no++); ?></td>
                           <td><?php echo _ent($r['kode_tiket']); ?></td>
                           <td><a href="<?php echo site_url('administrator/buku_tamu/view/' . $r['id']); ?>"><?php echo _ent($r['nama_orangtua']); ?></a></td>
                           <td><?php echo _ent($r['nama_panggilan_anak']); ?></td>
                           <td><?php echo _ent($r['jenjang_minat']); ?></td>
                           <td><?php echo _ent($r['tahun_ajaran']); ?></td>
                           <td><?php echo _ent(($r['tanggal_kunjungan'] ? $r['tanggal_kunjungan'] . ($r['sesi_kunjungan'] ? ' ' . $r['sesi_kunjungan'] : '') : '-')); ?></td>
                           <td><?php echo _ent($r['sumber_info'] ? $r['sumber_info'] : '-'); ?></td>
                           <td><span class="label bg-<?php echo isset($badge[$r['status']]) ? _ent($badge[$r['status']]) : 'default'; ?>"><?php echo _ent($r['status']); ?></span></td>
                           <td><?php echo _ent($r['created_at']); ?></td>
                           <td>
                              <a class="btn-action btn-action-view" href="<?php echo site_url('administrator/buku_tamu/view/' . $r['id']); ?>">
                                 <i class="fa fa-eye"></i> Detail
                              </a>
                           </td>
                        </tr>
                        <?php endforeach; ?>
                     </tbody>
                  </table>
               </div>

               <div class="row">
                  <div class="col-md-12">
                     <?php echo $pagination; ?>
                  </div>
               </div>

            </div>
         </div>
      </div>
   </div>
</section>
