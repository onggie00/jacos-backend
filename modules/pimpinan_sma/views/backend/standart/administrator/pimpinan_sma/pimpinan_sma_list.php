
<script type="text/javascript">
</script>
<!-- Content Header (Page header) -->
<section class="content-header">
   <h1>
      <?= cclang('pimpinan_sma') ?><small><?= cclang('list_all'); ?></small>
   </h1>
   <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><?= cclang('pimpinan_sma') ?></li>
   </ol>
</section>
<!-- Main content -->
<section class="content">
   <div class="row" >
      
      <div class="col-md-12">
         <div class="box box-warning">
            <div class="box-body ">
               <!-- Widget: user widget style 1 -->
               <div class="box box-widget widget-user-2">
                  <!-- Add the bg color to the header using any of the bg-* classes -->
                  <div class="widget-user-header ">
                     <div class="row pull-right">
                        <?php is_allowed('pimpinan_sma_add', function(){?>
                        <a class="btn btn-flat btn-success btn_add_new" id="btn_add_new" title="<?= cclang('add_new_button', [cclang('pimpinan_sma')]); ?>  (Ctrl+a)" href="<?=  site_url('administrator/pimpinan_sma/add'); ?>"><i class="fa fa-plus-square-o" ></i> <?= cclang('add_new_button', [cclang('pimpinan_sma')]); ?></a>
                        <a class="btn btn-flat btn-success btn_add_new" id="btn_add_new" title="<?= cclang('add_new_button', [cclang('pimpinan_sma')]); ?>  (Ctrl+a)" href="<?=  site_url('administrator/pimpinan_sma/add_slip_gaji'); ?>"><i class="fa fa-plus-square-o" ></i> Tambah Slip Gaji</a>
                        <a class="btn btn-flat btn-success" title="Import Excel" data-toggle="modal" data-target="#modal_import"><i class="fa fa-file-excel-o"></i> Import Pimpinan SMA</a>

                        <?php }) ?>
                        <?php is_allowed('pimpinan_sma_export', function(){?>
                        <a class="btn btn-flat btn-success" title="<?= cclang('export'); ?> <?= cclang('pimpinan_sma') ?>']); ?>" href="<?= site_url('administrator/pimpinan_sma/export'); ?>"><i class="fa fa-file-excel-o" ></i> <?= cclang('export'); ?> XLS</a>
                        <?php }) ?>
                        <?php is_allowed('pimpinan_sma_export', function(){?>
                        <a class="btn btn-flat btn-success" title="<?= cclang('export'); ?> pdf <?= cclang('pimpinan_sma') ?>']); ?>" href="<?= site_url('administrator/pimpinan_sma/export_pdf'); ?>"><i class="fa fa-file-pdf-o" ></i> <?= cclang('export'); ?> PDF</a>
                        <?php }) ?>
                     </div>
                     <div class="widget-user-image">
                        <img class="img-circle" src="<?= BASE_ASSET; ?>/img/list.png" alt="User Avatar">
                     </div>
                     <!-- /.widget-user-image -->
                     <h3 class="widget-user-username"><?= cclang('pimpinan_sma') ?></h3>
                     <h5 class="widget-user-desc"><?= cclang('list_all', [cclang('pimpinan_sma')]); ?>  <i class="label bg-yellow"><?= $pimpinan_sma_counts; ?>  <?= cclang('items'); ?></i></h5>
                  </div>

                  <form name="form_pimpinan_sma" id="form_pimpinan_sma" action="<?= base_url('administrator/pimpinan_sma/index'); ?>">
                  

                  <div class="table-responsive"> 
                  <table class="table table-bordered table-striped dataTable">
                     <thead>
                        <tr class="">
                                                     <th>
                            <input type="checkbox" class="flat-red toltip" id="check_all" name="check_all" title="check all">
                           </th>
                                                    <th> <?= cclang('nama_lengkap') ?></th>
                           <th> <?= cclang('nik') ?></th>
                           <th> <?= cclang('nuptk') ?></th>
                           <th> <?= cclang('npp') ?></th>
                           <th> <?= cclang('npwp') ?></th>
                           <th> <?= cclang('alamat') ?></th>
                           <th> <?= cclang('agama') ?></th>
                           <th> <?= cclang('jenis_kelamin') ?></th>
                           <th> <?= cclang('status_menikah') ?></th>
                           <th> <?= cclang('jumlah_anak') ?></th>
                           <th> <?= cclang('no_telp') ?></th>
                           <th> <?= cclang('email') ?></th>
                           <th> <?= cclang('id_posisi') ?></th>
                           <th> <?= cclang('satuan_pendidikan') ?></th>
                           <th> <?= cclang('unit') ?></th>
                           <th> <?= cclang('id_mapel') ?></th>
                           <th> <?= cclang('status_kepegawaian') ?></th>
                           <th> <?= cclang('informasi_kepala_pimpinan') ?></th>
                           <th> <?= cclang('emp_code') ?></th>
                           <th> <?= cclang('token') ?></th>
                           <th> <?= cclang('token_expired') ?></th>
                           <th> <?= cclang('email_ms_office') ?></th>
                           <th> <?= cclang('foto_profil') ?></th>
                           <th> <?= cclang('no_kk') ?></th>
                           <th> <?= cclang('tempat_lahir') ?></th>
                           <th> <?= cclang('tgl_lahir') ?></th>
                           <th> <?= cclang('slip_gaji') ?></th>
                           <th>Action</th>                        </tr>
                     </thead>
                     <tbody id="tbody_pimpinan_sma">
                     <?php foreach($pimpinan_smas as $pimpinan_sma): ?>
                        <tr>
                                                       <td width="5">
                              <input type="checkbox" class="flat-red check" name="id[]" value="<?= $pimpinan_sma->id_pimpinan; ?>">
                           </td>
                                                       
                           <td><?= _ent($pimpinan_sma->nama_lengkap); ?></td> 
                           <td><?= _ent($pimpinan_sma->nik); ?></td> 
                           <td><?= _ent($pimpinan_sma->nuptk); ?></td> 
                           <td><?= _ent($pimpinan_sma->npp); ?></td> 
                           <td><?= _ent($pimpinan_sma->npwp); ?></td> 
                           <td><?= _ent($pimpinan_sma->alamat); ?></td> 
                           <td><?php if  ($pimpinan_sma->agama) {

                              echo anchor('administrator/agama/view/'.$pimpinan_sma->agama.'?popup=show', $pimpinan_sma->agama_label, ['class' => 'popup-view']); }?> </td>
                             
                           <td><?= _ent($pimpinan_sma->jenis_kelamin); ?></td> 
                           <td><?= _ent($pimpinan_sma->status_menikah); ?></td> 
                           <td><?= _ent($pimpinan_sma->jumlah_anak); ?></td> 
                           <td><?= _ent($pimpinan_sma->no_telp); ?></td> 
                           <td><?= _ent($pimpinan_sma->email); ?></td> 
                           <td><?php if  ($pimpinan_sma->id_posisi) {

                              echo anchor('administrator/posisi_pimpinan/view/'.$pimpinan_sma->id_posisi.'?popup=show', $pimpinan_sma->posisi_pimpinan_nama_posisi, ['class' => 'popup-view']); }?> </td>
                             
                           <td><?= _ent($pimpinan_sma->satuan_pendidikan); ?></td> 
                           <td><?= _ent($pimpinan_sma->unit); ?></td> 
                           <td><?php if  ($pimpinan_sma->id_mapel) {

                              echo anchor('administrator/mata_pelajaran_sma/view/'.$pimpinan_sma->id_mapel.'?popup=show', $pimpinan_sma->mata_pelajaran_sma_nama_mapel, ['class' => 'popup-view']); }?> </td>
                             
                           <td><?= _ent($pimpinan_sma->status_kepegawaian); ?></td> 
                           <td><?= _ent($pimpinan_sma->informasi_kepala_pimpinan); ?></td> 
                           <td><?= _ent($pimpinan_sma->emp_code); ?></td> 
                           <td><?= _ent($pimpinan_sma->token); ?></td> 
                           <td><?= _ent($pimpinan_sma->token_expired); ?></td> 
                           <td><?= _ent($pimpinan_sma->email_ms_office); ?></td> 
                           <td>
                              <?php if (!empty($pimpinan_sma->foto_profil)): ?>
                                <?php if (is_image($pimpinan_sma->foto_profil)): ?>
                                <a class="fancybox" rel="group" href="<?= BASE_URL . 'uploads/pimpinan_sma/' . $pimpinan_sma->foto_profil; ?>">
                                  <img src="<?= BASE_URL . 'uploads/pimpinan_sma/' . $pimpinan_sma->foto_profil; ?>" class="image-responsive" alt="image pimpinan_sma" title="foto_profil pimpinan_sma" width="40px">
                                </a>
                                <?php else: ?>
                                  <a href="<?= BASE_URL . 'uploads/pimpinan_sma/' . $pimpinan_sma->foto_profil; ?>">
                                   <img src="<?= get_icon_file($pimpinan_sma->foto_profil); ?>" class="image-responsive image-icon" alt="image pimpinan_sma" title="foto_profil <?= $pimpinan_sma->foto_profil; ?>" width="40px"> 
                                 </a>
                                <?php endif; ?>
                              <?php endif; ?>
                           </td>
                            
                           <td><?= _ent($pimpinan_sma->no_kk); ?></td> 
                           <td><?= _ent($pimpinan_sma->tempat_lahir); ?></td> 
                           <td><?= _ent($pimpinan_sma->tgl_lahir); ?></td> 
                           <td>
                              <?php if (!empty($pimpinan_sma->slip_gaji)): ?>
                                <?php if (is_image($pimpinan_sma->slip_gaji)): ?>
                                <a class="fancybox" rel="group" href="<?= BASE_URL . 'uploads/pimpinan_sma/' . $pimpinan_sma->slip_gaji; ?>">
                                  <img src="<?= BASE_URL . 'uploads/pimpinan_sma/' . $pimpinan_sma->slip_gaji; ?>" class="image-responsive" alt="image pimpinan_sma" title="slip_gaji pimpinan_sma" width="40px">
                                </a>
                                <?php else: ?>
                                  <a href="<?= BASE_URL . 'uploads/pimpinan_sma/' . $pimpinan_sma->slip_gaji; ?>">
                                   <img src="<?= get_icon_file($pimpinan_sma->slip_gaji); ?>" class="image-responsive image-icon" alt="image pimpinan_sma" title="slip_gaji <?= $pimpinan_sma->slip_gaji; ?>" width="40px"> 
                                 </a>
                                <?php endif; ?>
                              <?php endif; ?>
                           </td>
                            
                           <td width="200">
                            
                                                              <?php is_allowed('pimpinan_sma_view', function() use ($pimpinan_sma){?>
                                 <a href="<?= site_url('administrator/pimpinan_sma/single_pdf/' .$pimpinan_sma->id_pimpinan); ?>" class="label-default"><i class="fa fa-file-pdf-o"></i> <?= cclang('PDF') ?>
                              <a href="<?= site_url('administrator/pimpinan_sma/view/' . $pimpinan_sma->id_pimpinan); ?>" class="label-default"><i class="fa fa-newspaper-o"></i> <?= cclang('view_button'); ?>
                              <?php }) ?>
                              <?php is_allowed('pimpinan_sma_update', function() use ($pimpinan_sma){?>
                              <a href="<?= site_url('administrator/pimpinan_sma/edit/' . $pimpinan_sma->id_pimpinan); ?>" class="label-default"><i class="fa fa-edit "></i> <?= cclang('update_button'); ?></a>
                              <?php }) ?>
                              <?php is_allowed('pimpinan_sma_delete', function() use ($pimpinan_sma){?>
                              <a href="javascript:void(0);" data-href="<?= site_url('administrator/pimpinan_sma/delete/' . $pimpinan_sma->id_pimpinan); ?>" class="label-default remove-data"><i class="fa fa-close"></i> <?= cclang('remove_button'); ?></a>
                               <?php }) ?>

                           </td>                        </tr>
                      <?php endforeach; ?>
                      <?php if ($pimpinan_sma_counts == 0) :?>
                         <tr>
                           <td colspan="100">
                           Pimpinan Sma data is not available
                           </td>
                         </tr>
                      <?php endif; ?>
                     </tbody>
                  </table>
                  </div>
               </div>
               <hr>
               <!-- /.widget-user -->
               <div class="row">
                  <div class="col-md-8">
                     <div class="col-sm-2 padd-left-0 " >
                        <select type="text" class="form-control chosen chosen-select" name="bulk" id="bulk" placeholder="Site Email" >
                           <option value="">Bulk</option>
                                                     <option value="delete">Delete</option>
                                                  </select>
                     </div>
                     <div class="col-sm-2 padd-left-0 ">
                        <button type="button" class="btn btn-flat" name="apply" id="apply" title="<?= cclang('apply_bulk_action'); ?>"><?= cclang('apply_button'); ?></button>
                     </div>
                     <div class="col-sm-2 padd-left-0  " >
                        <input type="text" class="form-control" name="q" id="filter" placeholder="<?= cclang('filter'); ?>" value="<?= $this->input->get('q'); ?>">
                     </div>
                     <div class="col-sm-2 padd-left-0 " >
                        <select type="text" class="form-control chosen chosen-select" name="f" id="field" >
                           <option value=""><?= cclang('all'); ?></option>
                            <option <?= $this->input->get('f') == 'nama_lengkap' ? 'selected' :''; ?> value="nama_lengkap">Nama Lengkap</option>
                           <option <?= $this->input->get('f') == 'nik' ? 'selected' :''; ?> value="nik">Nik</option>
                           <option <?= $this->input->get('f') == 'nuptk' ? 'selected' :''; ?> value="nuptk">Nuptk</option>
                           <option <?= $this->input->get('f') == 'npp' ? 'selected' :''; ?> value="npp">Npp</option>
                           <option <?= $this->input->get('f') == 'npwp' ? 'selected' :''; ?> value="npwp">Npwp</option>
                           <option <?= $this->input->get('f') == 'alamat' ? 'selected' :''; ?> value="alamat">Alamat</option>
                           <option <?= $this->input->get('f') == 'agama' ? 'selected' :''; ?> value="agama">Agama</option>
                           <option <?= $this->input->get('f') == 'jenis_kelamin' ? 'selected' :''; ?> value="jenis_kelamin">Jenis Kelamin</option>
                           <option <?= $this->input->get('f') == 'status_menikah' ? 'selected' :''; ?> value="status_menikah">Status Menikah</option>
                           <option <?= $this->input->get('f') == 'jumlah_anak' ? 'selected' :''; ?> value="jumlah_anak">Jumlah Anak</option>
                           <option <?= $this->input->get('f') == 'no_telp' ? 'selected' :''; ?> value="no_telp">No Telp</option>
                           <option <?= $this->input->get('f') == 'email' ? 'selected' :''; ?> value="email">Email</option>
                           <option <?= $this->input->get('f') == 'id_posisi' ? 'selected' :''; ?> value="id_posisi">Id Posisi</option>
                           <option <?= $this->input->get('f') == 'satuan_pendidikan' ? 'selected' :''; ?> value="satuan_pendidikan">Satuan Pendidikan</option>
                           <option <?= $this->input->get('f') == 'unit' ? 'selected' :''; ?> value="unit">Unit</option>
                           <option <?= $this->input->get('f') == 'id_mapel' ? 'selected' :''; ?> value="id_mapel">Id Mapel</option>
                           <option <?= $this->input->get('f') == 'status_kepegawaian' ? 'selected' :''; ?> value="status_kepegawaian">Status Kepegawaian</option>
                           <option <?= $this->input->get('f') == 'informasi_kepala_pimpinan' ? 'selected' :''; ?> value="informasi_kepala_pimpinan">Informasi Kepala Pimpinan</option>
                           <option <?= $this->input->get('f') == 'emp_code' ? 'selected' :''; ?> value="emp_code">Emp Code</option>
                           <option <?= $this->input->get('f') == 'token' ? 'selected' :''; ?> value="token">Token</option>
                           <option <?= $this->input->get('f') == 'token_expired' ? 'selected' :''; ?> value="token_expired">Token Expired</option>
                           <option <?= $this->input->get('f') == 'email_ms_office' ? 'selected' :''; ?> value="email_ms_office">Email Ms Office</option>
                           <option <?= $this->input->get('f') == 'foto_profil' ? 'selected' :''; ?> value="foto_profil">Foto Profil</option>
                           <option <?= $this->input->get('f') == 'no_kk' ? 'selected' :''; ?> value="no_kk">No Kk</option>
                           <option <?= $this->input->get('f') == 'tempat_lahir' ? 'selected' :''; ?> value="tempat_lahir">Tempat Lahir</option>
                           <option <?= $this->input->get('f') == 'tgl_lahir' ? 'selected' :''; ?> value="tgl_lahir">Tgl Lahir</option>
                           <option <?= $this->input->get('f') == 'slip_gaji' ? 'selected' :''; ?> value="slip_gaji">Slip Gaji</option>
                          </select>
                     </div>
                     <div class="col-sm-2 padd-left-0 ">
                        <select type="text" class="form-control chosen chosen-select" name="s" id="sort">
                           <option value="">Sort By</option>
                           <option <?= $this->input->get('s') == 'id_pimpinan' ? 'selected' : ''; ?> value="id_pimpinan">ID Pimpinan</option>
                           <option <?= $this->input->get('s') == 'nama_lengkap' ? 'selected' : ''; ?> value="nama_lengkap">Nama Lengkap</option>
                        </select>
                     </div>
                     <div class="col-sm-2 padd-left-0 ">
                        <select type="text" class="form-control chosen chosen-select" name="d" id="sort_type">
                           <option <?= $this->input->get('d') == 'desc' ? 'selected' : ''; ?> value="desc">Descending</option>
                           <option <?= $this->input->get('d') == 'asc' ? 'selected' : ''; ?> value="asc">Ascending</option>
                        </select>
                     </div>
                     <div class="col-sm-1 padd-left-0 ">
                        <button type="submit" class="btn btn-flat" name="sbtn" id="sbtn" value="Apply" title="<?= cclang('filter_search'); ?>">
                        Filter
                        </button>
                     </div>
                     <div class="col-sm-1 padd-left-0 ">
                        <a class="btn btn-default btn-flat" name="reset" id="reset" value="Apply" href="<?= base_url('administrator/pimpinan_sma');?>" title="<?= cclang('reset_filter'); ?>">
                        <i class="fa fa-undo"></i>
                        </a>
                     </div>
                  </div>
                  </form>                  <div class="col-md-4">
                     <div class="dataTables_paginate paging_simple_numbers pull-right" id="example2_paginate" >
                        <?= $pagination; ?>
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
<!-- /.content -->

<!-- ============ MODAL IMPORT PIMPINAN SMA =============== -->
<div class="modal fade" id="modal_import" tabindex="-1" role="dialog" aria-labelledby="largeModal" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
            <h3 class="modal-title" id="myModalLabel">Import Pimpinan SMA</h3>
         </div>
         <form action="<?= base_url('administrator/pimpinan_sma/import/'); ?>" method="post" enctype="multipart/form-data" class="form-horizontal">
            <div class="modal-body">
               <div class="form-group">
                  <label class="control-label col-xs-3">File</label>
                  <div class="col-xs-8">
                     <input name="file_pimpinan" class="form-control" type="file" accept=".xls,.xlsx" required>
                     <span>*Kolom excel: nama_lengkap, email_ms_office, password. Password kosong = default JACOS25. Email yang sudah terdaftar akan ditolak.</span>
                  </div>
               </div>
            </div>
            <div class="modal-footer">
               <button class="btn" data-dismiss="modal" aria-hidden="true">Tutup</button>
               <button class="btn btn-info btn_save">Simpan</button>
            </div>
         </form>
      </div>
   </div>
</div>
<!--END MODAL IMPORT PIMPINAN SMA-->

<!-- Page script -->
<script>
  $(document).ready(function(){
   
    $('.remove-data').click(function(){

      var url = $(this).attr('data-href');

      swal({
          title: "<?= cclang('are_you_sure'); ?>",
          text: "<?= cclang('data_to_be_deleted_can_not_be_restored'); ?>",
          type: "warning",
          showCancelButton: true,
          confirmButtonColor: "#DD6B55",
          confirmButtonText: "<?= cclang('yes_delete_it'); ?>",
          cancelButtonText: "<?= cclang('no_cancel_plx'); ?>",
          closeOnConfirm: true,
          closeOnCancel: true
        },
        function(isConfirm){
          if (isConfirm) {
            document.location.href = url;            
          }
        });

      return false;
    });


    $('#apply').click(function(){

      var bulk = $('#bulk');
      var serialize_bulk = $('#form_pimpinan_sma').serialize();

      if (bulk.val() == 'delete') {
         swal({
            title: "<?= cclang('are_you_sure'); ?>",
            text: "<?= cclang('data_to_be_deleted_can_not_be_restored'); ?>",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "<?= cclang('yes_delete_it'); ?>",
            cancelButtonText: "<?= cclang('no_cancel_plx'); ?>",
            closeOnConfirm: true,
            closeOnCancel: true
          },
          function(isConfirm){
            if (isConfirm) {
               document.location.href = BASE_URL + '/administrator/pimpinan_sma/delete?' + serialize_bulk;      
            }
          });

        return false;

      } else if(bulk.val() == '')  {
          swal({
            title: "Upss",
            text: "<?= cclang('please_choose_bulk_action_first'); ?>",
            type: "warning",
            showCancelButton: false,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Okay!",
            closeOnConfirm: true,
            closeOnCancel: true
          });

        return false;
      }

      return false;

    });/*end appliy click*/


    //check all
    var checkAll = $('#check_all');
    var checkboxes = $('input.check');

    checkAll.on('ifChecked ifUnchecked', function(event) {   
        if (event.type == 'ifChecked') {
            checkboxes.iCheck('check');
        } else {
            checkboxes.iCheck('uncheck');
        }
    });

    checkboxes.on('ifChanged', function(event){
        if(checkboxes.filter(':checked').length == checkboxes.length) {
            checkAll.prop('checked', 'checked');
        } else {
            checkAll.removeProp('checked');
        }
        checkAll.iCheck('update');
    });

  }); /*end doc ready*/
</script>