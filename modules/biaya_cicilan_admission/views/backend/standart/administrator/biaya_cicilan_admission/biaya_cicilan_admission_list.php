<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Biaya Cicilan Admission
        <small>3 term per jenjang &amp; tipe</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Biaya Cicilan Admission</li>
    </ol>
</section>
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-warning">
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-8">
                            <p class="labs-text-light" style="margin-bottom:0">Validasi: Term1 + Term2 + Term3 = Total Admission pada basis diskon pilihan. Cicilan P/K <b>internal</b> belum boleh diisi (tidak ada di dokumen — menunggu konfirmasi sekolah).</p>
                        </div>
                        <div class="col-sm-4 labs-pull-right">
                            <div class="btn-group labs-pull-right">
                                <?php is_allowed('biaya_cicilan_admission_add', function(){?>
                                <a class="btn btn-flat btn-success btn_add" href="<?= site_url('administrator/biaya_cicilan_admission/add'); ?>"><i class="fa fa-plus"></i> Tambah</a>
                                <?php }) ?>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <table class="labs-table dataTable">
                        <thead>
                            <tr>
                                <th>Jenjang</th>
                                <th>Tipe</th>
                                <th>Basis Diskon</th>
                                <th>Term 1</th>
                                <th>Term 2</th>
                                <th>Term 3</th>
                                <th>Total (term)</th>
                                <th>Total Admission</th>
                                <th>Status</th>
                                <th width="120" class="labs-text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (count($groups) > 0): foreach ($groups as $g): ?>
                            <tr>
                                <td><span class="labs-badge labs-badge--primary labs-badge--solid"><?= _ent($g->jenjang); ?></span></td>
                                <td><?= _ent(ucfirst($g->tipe)); ?></td>
                                <td><?= _ent(str_replace('_', ' ', $g->basis_diskon)); ?></td>
                                <?php foreach ([1,2,3] as $i): ?>
                                    <td class="labs-mono"><?= isset($g->terms[$i]) ? number_format($g->terms[$i]->nominal, 0, ',', '.') : '-'; ?></td>
                                <?php endforeach; ?>
                                <td class="labs-fw-semi labs-mono"><?= number_format($g->sum_terms, 0, ',', '.'); ?></td>
                                <td class="labs-mono">
                                    <?= $g->total_raw !== null ? number_format($g->basis_diskon === 'sebelum_diskon' ? $g->total_raw : $g->total_sesudah_diskon, 0, ',', '.') : '-'; ?>
                                </td>
                                <td>
                                    <?php if ($g->valid): ?>
                                        <span class="labs-badge labs-badge--success">Valid</span>
                                    <?php else: ?>
                                        <span class="labs-badge labs-badge--danger">Tidak valid</span>
                                    <?php endif; ?>
                                </td>
                                <td class="labs-text-center">
                                    <?php is_allowed('biaya_cicilan_admission_update', function() use ($g){?>
                                    <a class="btn btn-flat btn-info btn_sm" title="edit" href="<?= site_url('administrator/biaya_cicilan_admission/edit/'.urlencode($g->jenjang.'_'.$g->tipe)); ?>"><i class="fa fa-edit"></i></a>
                                    <?php }) ?>
                                    <?php is_allowed('biaya_cicilan_admission_delete', function() use ($g){?>
                                    <a class="btn btn-flat btn-danger btn_sm btn_delete" title="hapus" href="<?= site_url('administrator/biaya_cicilan_admission/delete/'.urlencode($g->jenjang.'_'.$g->tipe)); ?>"><i class="fa fa-trash"></i></a>
                                    <?php }) ?>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="10" class="labs-text-center labs-text-light">Belum ada konfigurasi cicilan</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
   $(document).ready(function(){
      $('.btn_delete').click(function(){
         var href = $(this).attr('href');
         swal({
            title: "<?= cclang('are_you_sure'); ?>",
            text: "<?= cclang('data_to_be_deleted_can_not_be_restored'); ?>",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
            closeOnConfirm: true,
            closeOnCancel: true
         }, function(isConfirm){
            if (isConfirm) { window.location.href = href; }
         });
         return false;
      });
   });
</script>
