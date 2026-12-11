

<script type="text/javascript">
</script>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Transaksi        <small>Edit Transaksi</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class=""><a  href="<?= site_url('administrator/transaksi'); ?>">Transaksi</a></li>
        <li class="active">Edit</li>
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
                            <div class="widget-user-image">
                                <img class="img-circle" src="<?= BASE_ASSET; ?>/img/add2.png" alt="User Avatar">
                            </div>
                            <!-- /.widget-user-image -->
                            <h3 class="widget-user-username">Transaksi</h3>
                            <h5 class="widget-user-desc">Edit Transaksi</h5>
                            <hr>
                        </div>
                        <?= form_open(base_url('administrator/transaksi/edit_save/'.$this->uri->segment(4)), [
                            'name'    => 'form_transaksi', 
                            'class'   => 'form-horizontal form-step', 
                            'id'      => 'form_transaksi', 
                            'method'  => 'POST'
                            ]); ?>
                                                
                        <!-- Info tagihan VA (read-only) -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Info Tagihan</label>
                            <div class="col-sm-8">
                                <table class="table table-bordered table-condensed" style="margin-bottom:5px;">
                                    <tr><th width="180">No. Transaksi</th><td><?= _ent($transaksi->no_transaksi); ?></td></tr>
                                    <tr><th>Virtual Account</th><td><?= $transaksi->va_number ? _ent($transaksi->va_number) : '-'; ?></td></tr>
                                    <tr><th>Bank</th><td><?= $transaksi->nama_bank ? _ent($transaksi->nama_bank) : '-'; ?></td></tr>
                                    <?php $pilihan_label = array(1 => 'Uang Pendaftaran', 2 => 'Cicilan', 3 => 'Pelunasan'); ?>
                                    <tr><th>Paket Pilihan</th><td><?= isset($pilihan_label[(int)$transaksi->pilihan_pembayaran]) ? $pilihan_label[(int)$transaksi->pilihan_pembayaran] : 'Belum memilih paket'; ?></td></tr>
                                    <tr><th>Kadaluarsa VA</th><td><?= $transaksi->expired_datetime ? date('d-m-Y H:i', strtotime($transaksi->expired_datetime)) : '-'; ?></td></tr>
                                </table>
                                <?php if ($transaksi->status_transaksi == "0" && !empty($transaksi->va_number)) { ?>
                                <button type="button" class="btn btn-flat btn-danger" id="btn_batalkan_va" data-id="<?= $transaksi->id_transaksi; ?>">
                                    <i class="fa fa-ban"></i> Batalkan VA
                                </button>
                                <small class="info help-block">
                                <b>Batalkan VA</b> mengosongkan Virtual Account dan mereset pilihan paket orangtua, sehingga orangtua bisa memilih ulang paket+metode di halaman cek data. VA lama di bank masih aktif sampai kadaluarsa; bila dibayar pada jendela itu, pembayaran tetap diproses.</small>
                                <?php } ?>
                            </div>
                        </div>
                                                
                                                <div class="form-group ">
                            <label for="description" class="col-sm-2 control-label">Description 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="description" id="description" placeholder="Description" value="<?= set_value('description', $transaksi->description); ?>">
                                <small class="info help-block">
                                <b>Input Description</b> Max Length : 255.</small>
                            </div>
                        </div>

                        <div class="form-group ">
                            <label for="total_biaya" class="col-sm-2 control-label">Total Tagihan 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="total_biaya" id="total_biaya" placeholder="Total Tagihan" value="<?= set_value('total_biaya', $transaksi->total_biaya); ?>">
                                <small class="info help-block">
                                <b> (Pastikan input nominal sudah tepat, jika 2x pembayaran pastikan sudah melunasi tagihan pertama kemudian silahkan ubah nominal lalu reactivate virtual number tagihan ini agar mendapatkan kode tagihan yg baru.)</b></small>
                            </div>
                        </div>

                        <div class="form-group ">
                            <label for="payment_amount" class="col-sm-2 control-label">Total Dibayar
                            </label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control" name="payment_amount" id="payment_amount" placeholder="Total Dibayar" value="<?= set_value('payment_amount', $transaksi->payment_amount); ?>">
                                <small class="info help-block">
                                <b>Total yang sudah dibayar (tanpa titik/koma). Untuk tagihan open (paket 2) terisi bertahap dari pembayaran VA; sisa tagihan = Total Tagihan − Total Dibayar.</b></small>
                            </div>
                        </div>
                                                 
                        <div class="form-group  wrapper-options-crud">
                            <label for="status_transaksi" class="col-sm-2 control-label">Status Transaksi 
                            <i class="required">*</i>
                            </label>
                            <div class="col-sm-8">
                                    <div class="col-md-3 padding-left-0">
                                    <label>
                                    <input <?= $transaksi->status_transaksi == "1" ? "checked" : ""; ?> type="radio" class="flat-red" name="status_transaksi" value="1"> Sudah Membayar                                    </label>
                                    </div>
                                    <div class="col-md-3 padding-left-0">
                                    <label>
                                    <input <?= $transaksi->status_transaksi == "0" ? "checked" : ""; ?> type="radio" class="flat-red" name="status_transaksi" value="0"> Belum Membayar                                    </label>
                                    </div>
                                    </select>
                                <div class="row-fluid clear-both">
                                <small class="info help-block">
                                <b>Input Status Transaksi</b> Max Length : 1.</small>
                                </div>
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="payment_method_id" class="col-sm-2 control-label">Metode Pembayaran
                            </label>
                            <div class="col-sm-8">
                                <select class="form-control" name="payment_method_id" id="payment_method_id">
                                    <option value="">- Pilih Metode -</option>
                                    <?php if (!empty($payment_methods)) { foreach ($payment_methods as $pm) { ?>
                                    <option value="<?= $pm->id; ?>" <?= $transaksi->payment_method_id == $pm->id || (empty($transaksi->payment_method_id) && !empty($transaksi->va_number) && strtolower($pm->nama) == 'virtual account') ? 'selected' : ''; ?>><?= _ent($pm->nama); ?></option>
                                    <?php } } ?>
                                </select>
                                <small class="info help-block">
                                <b>Metode pembayaran untuk kwitansi (kosong berarti Cash di kwitansi).</b>
                                </small>
                            </div>
                        </div>

                        <div class="form-group ">
                            <label for="va_number" class="col-sm-2 control-label">Tampilkan data
                            </label>
                            <div class="col-sm-8">
                                <select class="form-control chosen chosen-select-deselect" name="is_show" id="is_show" data-placeholder="Pilih status">
                                    <option value=""></option>
                                    <option value="1" selected>Iya</option>
                                    <option value="0">Tidak</option>
                                </select>                                
                                <small class="info help-block text-danger">
                                    *Perhatian hati-hati untuk menampilkan data kembali perlu update secara langsung pada database
                                </small>
                            </div>
                        </div>
                                                 
                                                 <div class="message"></div>
                                                <div class="row-fluid col-md-7 container-button-bottom">
                            <button class="btn btn-flat btn-primary btn_save btn_action" id="btn_save" data-stype='stay' title="<?= cclang('save_button'); ?> (Ctrl+s)">
                            <i class="fa fa-save" ></i> <?= cclang('save_button'); ?>
                            </button>
                            <a class="btn btn-flat btn-info btn_save btn_action btn_save_back" id="btn_save" data-stype='back' title="<?= cclang('save_and_go_the_list_button'); ?> (Ctrl+d)">
                            <i class="ion ion-ios-list-outline" ></i> <?= cclang('save_and_go_the_list_button'); ?>
                            </a>
                            <a class="btn btn-flat btn-default btn_action" id="btn_cancel" title="<?= cclang('cancel_button'); ?> (Ctrl+x)">
                            <i class="fa fa-undo" ></i> <?= cclang('cancel_button'); ?>
                            </a>
                            <?php is_allowed('transaksi_delete', function() use ($transaksi){?>
                            <a class="btn btn-flat btn-danger btn_action" id="btn_delete" data-href="<?= site_url('administrator/transaksi/delete/' . $transaksi->id_transaksi); ?>" title="<?= cclang('remove_button'); ?>">
                            <i class="fa fa-trash" ></i> <?= cclang('remove_button'); ?>
                            </a>
                            <?php }) ?>
                            <span class="loading loading-hide">
                            <img src="<?= BASE_ASSET; ?>/img/loading-spin-primary.svg"> 
                            <i><?= cclang('loading_saving_data'); ?></i>
                            </span>
                        </div>
                                                 <?= form_close(); ?>
                    </div>
                </div>
                <!--/box body -->
            </div>
            <!--/box -->
        </div>
    </div>
</section>
<!-- /.content -->
<!-- Page script -->
<script>
    $(document).ready(function(){

      $('#btn_batalkan_va').click(function(){
        var btn = $(this);
        swal({
            title: "Batalkan VA ini?",
            text: "Virtual Account akan dikosongkan dan pilihan paket orangtua direset. Orangtua bisa memilih ulang di halaman cek data.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, batalkan!",
            cancelButtonText: "Batal",
            closeOnConfirm: true,
            closeOnCancel: true
          },
          function(isConfirm){
            if (!isConfirm) return;
            $.ajax({
              url: BASE_URL + 'administrator/transaksi/batalkan_va/' + btn.attr('data-id'),
              type: 'POST',
              dataType: 'json'
            })
            .done(function(res){
              swal({
                title: res.success ? "Berhasil" : "Gagal",
                text: res.message,
                type: res.success ? "success" : "warning"
              });
              if (res.success) {
                setTimeout(function(){ location.reload(); }, 2000);
              }
            })
            .fail(function(){
              swal({title: "Gagal", text: "Error membatalkan VA", type: "warning"});
            });
          });
        return false;
      });

      $('#btn_delete').click(function(){
        var url = $(this).attr('data-href');
        swal({
            title: "<?= cclang('are_you_sure'); ?>",
            text: "Transaksi akan DIHAPUS PERMANEN dari database (bukan disembunyikan). Data yang sudah dihapus tidak dapat dikembalikan.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal",
            closeOnConfirm: true,
            closeOnCancel: true
          },
          function(isConfirm){
            if (isConfirm) {
              window.location.href = url;
            }
          });
        return false;
      });

    $('#btn_cancel').click(function(){
        swal({
            title: "Are you sure?",
            text: "the data that you have created will be in the exhaust!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes!",
            cancelButtonText: "No!",
            closeOnConfirm: true,
            closeOnCancel: true
          },
          function(isConfirm){
            if (isConfirm) {
              window.location.href = BASE_URL + 'administrator/transaksi';
            }
          });
    
        return false;
      }); /*end btn cancel*/
    
      $('.btn_save').click(function(){
        $('.message').fadeOut();
            
        var form_transaksi = $('#form_transaksi');
        var data_post = form_transaksi.serializeArray();
        var save_type = $(this).attr('data-stype');
        data_post.push({name: 'save_type', value: save_type});
    
        $('.loading').show();
    
        $.ajax({
          url: form_transaksi.attr('action'),
          type: 'POST',
          dataType: 'json',
          data: data_post,
        })
        .done(function(res) {
          $('form').find('.form-group').removeClass('has-error');
          $('form').find('.error-input').remove();
          $('.steps li').removeClass('error');
          if(res.success) {
            var id = $('#transaksi_image_galery').find('li').attr('qq-file-id');
            if (save_type == 'back') {
              window.location.href = res.redirect;
              return;
            }
    
            $('.message').printMessage({message : res.message});
            $('.message').fadeIn();
            $('.data_file_uuid').val('');
    
          } else {
            if (res.errors) {
               parseErrorField(res.errors);
            }
            $('.message').printMessage({message : res.message, type : 'warning'});
          }
    
        })
        .fail(function() {
          $('.message').printMessage({message : 'Error save data', type : 'warning'});
        })
        .always(function() {
          $('.loading').hide();
          $('html, body').animate({ scrollTop: $(document).height() }, 2000);
        });
    
        return false;
      }); /*end btn save*/
      
       
       
       

      async function chain(){
      }
       
      chain();


    
    
    }); /*end doc ready*/
</script>