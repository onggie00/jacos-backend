<section class="content-header">
    <h1>
        Biaya Cicilan Admission
        <small>Edit <?= _ent($jenjang); ?> — <?= _ent(ucfirst($tipe)); ?></small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="<?= site_url('administrator/biaya_cicilan_admission'); ?>">Biaya Cicilan Admission</a></li>
        <li class="active">Edit</li>
    </ol>
</section>
<section class="content">
    <div class="row">
        <div class="col-md-8">
            <div class="box box-warning">
                <div class="box-body">
                    <div class="callout callout-info" style="margin-top:0">
                        Total admission (biaya_pendaftaran):
                        <b class="labs-mono"><?= number_format($tot['total_raw'], 0, ',', '.'); ?></b>
                        — diskon pelunasan <?= _ent($tot['diskon_pelunasan_persen']); ?>% → sesudah diskon
                        <b class="labs-mono"><?= number_format($tot['total_sesudah_diskon'], 0, ',', '.'); ?></b>
                    </div>
                    <form id="form_edit">
                        <div class="form-group">
                            <label>Basis Diskon (pembanding total)</label>
                            <?php $basis_now = count($terms) ? $terms[0]->basis_diskon : 'sesudah_diskon'; ?>
                            <select class="form-control" name="basis_diskon">
                                <option value="sesudah_diskon" <?= $basis_now === 'sesudah_diskon' ? 'selected' : ''; ?>>Sesudah diskon (total = daftar ulang × (1 − diskon pelunasan))</option>
                                <option value="sebelum_diskon" <?= $basis_now === 'sebelum_diskon' ? 'selected' : ''; ?>>Sebelum diskon (total = nominal daftar ulang)</option>
                            </select>
                        </div>
                        <div class="row">
                            <?php foreach ([1,2,3] as $i): $t = isset($terms[$i-1]) && $terms[$i-1]->term == $i ? $terms[$i-1] : null; ?>
                            <div class="col-md-4 form-group">
                                <label>Term <?= $i; ?></label>
                                <input type="text" class="form-control labs-mono input-nominal" name="term<?= $i; ?>" value="<?= $t ? number_format($t->nominal, 0, '', '') : '0'; ?>" required>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Term 1-3: <b id="sum_terms" class="labs-mono">0</b></label>
                        </div>
                        <button type="submit" class="btn btn-success">Simpan</button>
                        <a class="btn btn-default" href="<?= site_url('administrator/biaya_cicilan_admission'); ?>">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
$(document).ready(function(){
   function sum(){
      var s = 0;
      $('.input-nominal').each(function(){ s += parseInt($(this).val().replace(/[^0-9]/g,'')) || 0; });
      $('#sum_terms').text(s.toLocaleString('id-ID'));
   }
   $('.input-nominal').on('input', function(){
      var v = $(this).val().replace(/[^0-9]/g,'');
      $(this).val(v ? parseInt(v).toLocaleString('id-ID') : '');
      sum();
   });
   sum();
   $('#form_edit').submit(function(e){
      e.preventDefault();
      var data = {};
      $(this).serializeArray().forEach(function(x){ data[x.name] = x.value; });
      $.post('<?= site_url('administrator/biaya_cicilan_admission/edit_save/'.urlencode($jenjang.'_'.$tipe)); ?>', data, function(res){
         if (res.success) {
            swal({title: 'Tersimpan', text: res.message, type: 'success'}, function(){ window.location.href = res.redirect; });
         } else {
            swal('Gagal', res.message, 'error');
         }
      }, 'json').fail(function(xhr){ swal('Error', 'Request gagal: ' + xhr.status, 'error'); });
      return false;
   });
});
</script>
