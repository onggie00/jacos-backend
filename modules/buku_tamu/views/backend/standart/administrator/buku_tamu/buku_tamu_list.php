<style>
.table th { background: #f8f9fa; font-weight: 600; font-size: 13px; vertical-align: middle; text-align: center; }
.table td { font-size: 13px; vertical-align: middle; }
.padd-left-0 { padding-left: 0; }
@media (max-width: 768px) {
   .content-header > h1 { font-size:18px; }
   .table th, .table td { white-space:nowrap; }
}
</style>

<!-- Content Header (Page header) -->
<section class="content-header">
   <h1>
      <i class="fa fa-users"></i> Buku Tamu <small><?php echo cclang('list_all'); ?></small>
   </h1>
   <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Buku Tamu</li>
   </ol>
</section>

<!-- Main content -->
<section class="content">

   <!-- Tab: Daftar Tamu / Dashboard -->
   <ul class="nav nav-tabs" style="margin-bottom:15px">
      <li>
         <a href="<?php echo site_url('administrator/buku_tamu/dashboard'); ?>"><i class="fa fa-dashboard"></i> Dashboard</a>
      </li>
      <li class="active">
         <a href="<?php echo site_url('administrator/buku_tamu'); ?>"><i class="fa fa-list"></i> Daftar Tamu</a>
      </li>
   </ul>

   <div class="row">
      <div class="col-md-12">
         <div class="box box-warning">

            <!-- Box Header -->
            <div class="box-header with-border">
               <h3 class="box-title">
                  <i class="fa fa-list-alt"></i> Daftar Tamu
                  <span class="label bg-yellow" style="margin-left:10px"><?php echo _ent($total); ?> Data</span>
               </h3>
               <div class="box-tools pull-right">
                  <?php is_allowed('bukutamu_export', function() use ($flt) { ?>
                  <a class="btn btn-sm btn-success" title="Export XLS"
                     href="<?php echo site_url('apibukutamu/admin/export') . '?' . http_build_query($flt); ?>" target="_blank">
                     <i class="fa fa-file-excel-o"></i> Export XLS
                  </a>
                  <?php }); ?>
               </div>
            </div>

            <div class="box-body">

               <!-- Form filter standar Cicool -->
               <form name="form_buku_tamu" id="form_buku_tamu" action="<?php echo base_url('administrator/buku_tamu'); ?>" method="get" class="form-horizontal">

                  <div class="form-group">
                     <label for="q" class="col-sm-2 control-label">Cari</label>
                     <div class="col-sm-8">
                        <input type="text" class="form-control" name="q" id="q" placeholder="Cari nama orangtua / anak / kode tiket..."
                               value="<?php echo isset($flt['q']) ? _ent($flt['q']) : ''; ?>">
                     </div>
                  </div>

                  <div class="form-group">
                     <label for="status" class="col-sm-2 control-label">Status</label>
                     <div class="col-sm-8">
                        <select class="form-control" name="status" id="status">
                           <option value="">Semua</option>
                           <?php foreach ($statuses as $st): ?>
                           <option value="<?php echo _ent($st); ?>" <?php echo (isset($flt['status']) && $flt['status'] === $st) ? 'selected' : ''; ?>><?php echo _ent($st); ?></option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                  </div>

                  <div class="form-group">
                     <label for="jenjang_minat" class="col-sm-2 control-label">Jenjang Minat</label>
                     <div class="col-sm-8">
                        <select class="form-control" name="jenjang_minat" id="jenjang_minat">
                           <option value="">Semua</option>
                           <?php foreach ($options['jenjang_minat'] as $op): ?>
                           <option value="<?php echo _ent($op); ?>" <?php echo (isset($flt['jenjang_minat']) && $flt['jenjang_minat'] === $op) ? 'selected' : ''; ?>><?php echo _ent($op); ?></option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                  </div>

                  <div class="form-group">
                     <label for="tahun_ajaran" class="col-sm-2 control-label">Tahun Ajaran</label>
                     <div class="col-sm-8">
                        <select class="form-control" name="tahun_ajaran" id="tahun_ajaran">
                           <option value="">Semua</option>
                           <?php foreach ($options['tahun_ajaran'] as $op): ?>
                           <option value="<?php echo _ent($op); ?>" <?php echo (isset($flt['tahun_ajaran']) && $flt['tahun_ajaran'] === $op) ? 'selected' : ''; ?>><?php echo _ent($op); ?></option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                  </div>

                  <div class="form-group">
                     <label for="sumber_info" class="col-sm-2 control-label">Sumber Info</label>
                     <div class="col-sm-8">
                        <select class="form-control" name="sumber_info" id="sumber_info">
                           <option value="">Semua</option>
                           <?php foreach ($options['sumber_info'] as $op): ?>
                           <option value="<?php echo _ent($op); ?>" <?php echo (isset($flt['sumber_info']) && $flt['sumber_info'] === $op) ? 'selected' : ''; ?>><?php echo _ent($op); ?></option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                  </div>

                  <div class="form-group">
                     <label class="col-sm-2 control-label">Tanggal Dibuat</label>
                     <div class="col-sm-4">
                        <input type="date" class="form-control" name="tanggal_dibuat_awal" value="<?php echo isset($flt['tanggal_dibuat_awal']) ? _ent($flt['tanggal_dibuat_awal']) : ''; ?>">
                        <small class="text-muted">Dari</small>
                     </div>
                     <div class="col-sm-4">
                        <input type="date" class="form-control" name="tanggal_dibuat_akhir" value="<?php echo isset($flt['tanggal_dibuat_akhir']) ? _ent($flt['tanggal_dibuat_akhir']) : ''; ?>">
                        <small class="text-muted">Sampai</small>
                     </div>
                  </div>

                  <div class="form-group">
                     <label class="col-sm-2 control-label">Tanggal Kunjungan</label>
                     <div class="col-sm-4">
                        <input type="date" class="form-control" name="kunjungan_awal" value="<?php echo isset($flt['kunjungan_awal']) ? _ent($flt['kunjungan_awal']) : ''; ?>">
                        <small class="text-muted">Dari</small>
                     </div>
                     <div class="col-sm-4">
                        <input type="date" class="form-control" name="kunjungan_akhir" value="<?php echo isset($flt['kunjungan_akhir']) ? _ent($flt['kunjungan_akhir']) : ''; ?>">
                        <small class="text-muted">Sampai</small>
                     </div>
                  </div>

                  <div class="form-group">
                     <div class="col-sm-offset-2 col-sm-8">
                        <button type="submit" class="btn btn-flat btn-primary"><i class="fa fa-search"></i> Terapkan Filter</button>
                        <a class="btn btn-flat btn-default" href="<?php echo base_url('administrator/buku_tamu'); ?>"><i class="fa fa-undo"></i> Reset</a>
                     </div>
                  </div>
               </form>

               <hr>

               <!-- Data Table -->
               <div class="table-responsive">
                  <table class="table table-bordered table-striped table-hover dataTable">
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
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody id="tbody_buku_tamu">
                        <?php if (empty($rows)): ?>
                        <tr>
                           <td colspan="11" class="text-center" style="padding:30px">
                              <i class="fa fa-inbox" style="font-size:40px;color:#ddd"></i><br>
                              <span style="color:#999">Data buku tamu tidak tersedia</span>
                           </td>
                        </tr>
                        <?php endif; ?>
                        <?php $no = 1 + (int) $this->uri->segment(4); ?>
                        <?php foreach ($rows as $r): ?>
                        <tr>
                           <td class="text-center"><?php echo _ent($no++); ?></td>
                           <td class="text-center"><?php echo _ent($r['kode_tiket']); ?></td>
                           <td>
                              <a href="<?php echo site_url('administrator/buku_tamu/view/' . $r['id']); ?>" title="Lihat detail">
                                 <i class="fa fa-user"></i> <?php echo _ent($r['nama_orangtua']); ?>
                              </a>
                           </td>
                           <td><?php echo _ent($r['nama_panggilan_anak']); ?></td>
                           <td class="text-center"><?php echo _ent($r['jenjang_minat']); ?></td>
                           <td class="text-center"><?php echo _ent($r['tahun_ajaran']); ?></td>
                           <td class="text-center"><?php echo _ent($r['tanggal_kunjungan'] ? $r['tanggal_kunjungan'] . ($r['sesi_kunjungan'] ? ' ' . $r['sesi_kunjungan'] : '') : '-'); ?></td>
                           <td class="text-center"><?php echo _ent($r['sumber_info'] ? $r['sumber_info'] : '-'); ?></td>
                           <td class="text-center"><span class="label bg-<?php echo isset($badge[$r['status']]) ? _ent($badge[$r['status']]) : 'default'; ?>"><?php echo _ent($r['status']); ?></span></td>
                           <td class="text-center"><?php echo _ent($r['created_at']); ?></td>
                           <td class="text-center">
                              <a class="btn btn-sm btn-info" href="<?php echo site_url('administrator/buku_tamu/view/' . $r['id']); ?>" title="Lihat detail">
                                 <i class="fa fa-eye"></i> Detail
                              </a>
                           </td>
                        </tr>
                        <?php endforeach; ?>
                     </tbody>
                  </table>
               </div>

               <!-- Pagination -->
               <div class="row" style="margin-top:15px">
                  <div class="col-md-6 col-md-offset-6 text-right">
                     <div class="dataTables_paginate paging_simple_numbers">
                        <?php echo $pagination; ?>
                     </div>
                  </div>
               </div>

            </div>
            <!--/box body -->
         </div>
         <!--/box -->
      </div>
   </div>
</section>
