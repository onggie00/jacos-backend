<section class="content-header">
    <h1>
        Biaya Cicilan Admission
        <small>Tambah</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="<?= site_url('administrator/biaya_cicilan_admission'); ?>">Biaya Cicilan Admission</a></li>
        <li class="active">Tambah</li>
    </ol>
</section>
<section class="content">
    <div class="row">
        <div class="col-md-8">
            <div class="box box-warning">
                <div class="box-body">
                    <form id="form_add">
                        <div class="form-group">
                            <label>Jenjang</label>
                            <select class="form-control" name="jenjang" required>
                                <?php foreach ($jenjangs as $code => $label): ?>
                                    <option value="<?= $code; ?>"><?= _ent($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tipe</label>
                            <select class="form-control" name="tipe" required>
                                <option value="eksternal">Eksternal</option>
                                <option value="internal">Internal</option>
                            </select>
                            <p class="help-block">Internal hanya tersedia utk SD. P/K internal menunggu konfirmasi sekolah (poin #12) — akan ditolak.</p>
                        </div>
                        <div class="form-group">
                            <label>Basis Diskon (pembanding total)</label>
                            <select class="form-control" name="basis_diskon">
                                <option value="sesudah_diskon">Sesudah diskon (total = daftar ulang × (1 − diskon pelunasan))</option>
                                <option value="sebelum_diskon">Sebelum diskon (total = nominal daftar ulang)</option>
                            </select>
                        </div>
                        <div class="row">
                            <?php for ($i = 1; $i <= 3; $i++): ?>
                            <div class="col-md-4 form-group">
                                <label>Term <?= $i; ?></label>
                                <input type="text" class="form-control labs-mono input-nominal" name="term<?= $i; ?>" placeholder="0" required>
                            </div>
                            <?php endfor; ?>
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
   $('#form_add').submit(function(e){
      e.preventDefault();
      var data = {};
      $(this).serializeArray().forEach(function(x){ data[x.name] = x.value; });
      $.post('<?= site_url('administrator/biaya_cicilan_admission/add_save'); ?>', data, function(res){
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
