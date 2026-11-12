<style type="text/css">
   .widget-user-header { padding-left: 20px !important; }
   .info-box-psb { min-height: 78px; padding: 10px; }
   .info-box-psb .info-box-icon { width: 60px; height: 60px; line-height: 60px; font-size: 26px; }
   .info-box-psb .info-box-content { margin-left: 70px; padding: 4px 0 0 0; }
   .info-box-psb .info-box-text { font-size: 12px; }
   .info-box-psb .info-box-number { font-size: 22px; font-weight: 600; }
   .info-box-custom { min-height: 64px; border-radius: 6px; margin-bottom: 8px; display: flex; align-items: center; padding: 8px 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.08); color: #fff; position: relative; overflow: hidden; }
   .info-box-custom .info-icon { font-size: 30px; opacity: 0.35; position: absolute; right: 12px; top: 50%; transform: translateY(-50%); }
   .info-box-custom .info-label { font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; margin-bottom: 2px; display: block; font-weight: 600; }
   .info-box-custom .info-value { font-size: 22px; font-weight: 700; line-height: 1.1; display: block; color: #fff; }
   .bg-grad-blue   { background: linear-gradient(135deg, #3c8dbc 0%, #367fa9 100%); }
   .bg-grad-green  { background: linear-gradient(135deg, #00a65a 0%, #008d4c 100%); }
   .bg-grad-yellow { background: linear-gradient(135deg, #f39c12 0%, #db8b0a 100%); }
   .bg-grad-red    { background: linear-gradient(135deg, #dd4b39 0%, #c0432f 100%); }
   .modal-detail-siswa .modal-header { background: linear-gradient(135deg, #3c8dbc 0%, #367fa9 100%); color: #fff; }
   .modal-detail-siswa .modal-header .close { color: #fff; opacity: 0.8; }
   .modal-detail-siswa .modal-title { font-weight: 600; }
   .modal-detail-siswa .table-detail th { background: #f4f4f4; width: 22%; font-weight: 600; }
   .modal-detail-siswa .table-detail td { vertical-align: middle; }
   .chart-psb-header { background: linear-gradient(135deg, #3c8dbc 0%, #367fa9 100%); color: #fff; }
   .chart-psb-header .box-title { color: #fff; font-weight: 600; }
   .chart-psb-header .btn-box-tool { color: #fff; }
   .box-grafik { border-top: 3px solid #3c8dbc; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-radius: 4px; }
   .box-grafik-gelombang { border-top: 3px solid #00a65a; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-radius: 4px; }
   .box-grafik-gelombang .chart-psb-header { background: linear-gradient(135deg, #00a65a 0%, #008d4c 100%); }
   .table-psb thead th { background: #f4f4f4; font-weight: 600; text-align: center; }
   .table-psb tbody td { vertical-align: middle; }
   .table-psb td.col-truncate { max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
   .chart-wrap { position: relative; }
   .chart-loading { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.75); z-index: 10; display: none; align-items: center; justify-content: center; }
   .chart-loading.active { display: flex; }
   .chart-empty { padding: 40px 10px; text-align: center; color: #999; font-style: italic; display: none; }
   .chart-empty.active { display: block; }
   .date-error { color: #a94442; font-size: 11px; margin-top: 4px; display: none; }
   .date-error.active { display: block; }
   .badge { display: inline-block; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 3px; color: #fff; }
   .badge.bg-green  { background: #00a65a; }
   .badge.bg-yellow { background: #f39c12; }
   .badge.bg-red    { background: #dd4b39; }
   .badge.bg-grey, .badge.bg-gray { background: #6c757d; }
   /* Modal detail bertab */
   .modal-detail-siswa .nav-tabs { margin: 0; padding: 0 10px; border-bottom: 1px solid #ddd; background: #fafafa; }
   .modal-detail-siswa .nav-tabs > li > a { font-weight: 600; color: #555; border-radius: 4px 4px 0 0; }
   .modal-detail-siswa .nav-tabs > li.active > a { border-top: 2px solid #3c8dbc; font-weight: 700; }
   .modal-detail-siswa .tab-content { padding: 15px 5px 5px 5px; }
   .modal-detail-siswa .table-detail { margin-bottom: 0; }
   .modal-detail-siswa .table-detail th { width: 18%; }
   .modal-detail-siswa .foto-kosong { border: 1px dashed #ccc; padding: 28px 0; border-radius: 4px; color: #bbb; }
   /* Responsive */
   @media (max-width: 767px) {
     .modal-detail-siswa .modal-dialog { width: 96%; margin: 8px auto; }
     .modal-detail-siswa .modal-body { max-height: 72vh; overflow-y: auto; }
     .modal-detail-siswa .nav-tabs > li > a { padding: 8px 6px; font-size: 12px; }
     .modal-detail-siswa .table-detail th, .modal-detail-siswa .table-detail td { display: block; width: 100% !important; }
     .modal-detail-siswa .table-detail th { border-bottom: 0; padding-bottom: 2px; }
     .modal-detail-siswa .table-detail td { border-top: 0; padding-top: 2px; }
     #form_filter, #form_filter_gelombang { display: block; }
     #form_filter .form-group, #form_filter_gelombang .form-group { display: block; width: 100%; margin: 0 0 8px 0 !important; }
     #form_filter .form-group .form-control, #form_filter_gelombang .form-group .form-control { width: 100%; }
     .info-box-custom { min-height: 56px; }
     .info-box-custom .info-value { font-size: 18px; }
     .chart-psb-header .box-title { font-size: 14px; white-space: normal; line-height: 1.3; padding-right: 60px; }
   }
</style>
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap.min.css">
<link rel="stylesheet" href="<?= BASE_ASSET; ?>admin-lte/plugins/morris/morris.css">

<section class="content-header">
    <h1>
        <?= cclang('dashboard') ?>
        <small><?= cclang('chart') ?></small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> <?= cclang('home') ?></a></li>
        <li><?= cclang('dashboard') ?></li>
        <li class="active"><?= 'Grafik PSB' ?></li>
    </ol>
</section>

<section class="content">

  <div class="row">
    <!-- CHART 1: Filter Tanggal -->
    <div class="col-md-6">
      <div class="box box-info box-grafik">
        <div class="box-header with-border chart-psb-header">
          <h3 class="box-title"><i class="fa fa-line-chart"></i> Grafik Pendaftar (berdasarkan tanggal daftar)</h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
          </div>
        </div>
        <div class="box-body">
          <div class="row">
            <div class="col-sm-6">
              <div class="info-box-custom bg-grad-blue">
                <i class="fa fa-users info-icon"></i>
                <div>
                  <span class="info-label">Total Pendaftar</span>
                  <span class="info-value" id="info-psb-pendaftar">0</span>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="info-box-custom bg-grad-green">
                <i class="fa fa-money info-icon"></i>
                <div>
                  <span class="info-label">Sudah Membayar</span>
                  <span class="info-value" id="info-psb-bayar">0</span>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="info-box-custom bg-grad-yellow">
                <i class="fa fa-graduation-cap info-icon"></i>
                <div>
                  <span class="info-label">Calon Siswa (Lolos)</span>
                  <span class="info-value" id="info-psb-lolos">0</span>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="info-box-custom bg-grad-red">
                <i class="fa fa-check-circle info-icon"></i>
                <div>
                  <span class="info-label">Sudah Daftar Ulang</span>
                  <span class="info-value" id="info-psb-daftar-ulang">0</span>
                </div>
              </div>
            </div>
          </div>

          <form id="form_filter" method="post" class="form-inline" style="margin: 10px 0 5px 0;">
            <input id="jenjang" type="hidden" name="jenjang" value="<?= $jenjang; ?>">
            <div class="form-group" style="margin-right: 8px;">
              <label style="display:block; font-size:11px; color:#666;">Start Date</label>
              <input type="date" name="start_date" id="start_date" class="form-control input-sm">
            </div>
            <div class="form-group" style="margin-right: 8px;">
              <label style="display:block; font-size:11px; color:#666;">End Date</label>
              <input type="date" name="end_date" id="end_date" class="form-control input-sm">
            </div>
            <div class="form-group" style="vertical-align: bottom;">
              <button id="btn_filter" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
              <button id="btn_reset" class="btn btn-default btn-sm"><i class="fa fa-undo"></i> Reset</button>
              <button id="btn_export" class="btn btn-success btn-sm"><i class="fa fa-file-excel-o"></i> Export XLS</button>
            </div>
          </form>
          <div class="date-error" id="date-error">Start date tidak boleh melebihi end date.</div>

          <div class="chart-wrap">
            <div class="chart-loading" id="chart-psb-loading"><i class="fa fa-spinner fa-spin fa-2x"></i></div>
            <div class="chart-empty" id="chart-psb-empty">Tidak ada data untuk filter ini.</div>
            <div class="chart" id="chart-psb" style="height: 280px;"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- CHART 2: Filter Gelombang -->
    <div class="col-md-6">
      <div class="box box-info box-grafik-gelombang">
        <div class="box-header with-border chart-psb-header">
          <h3 class="box-title"><i class="fa fa-bar-chart"></i> Grafik Pendaftar (berdasarkan tahun ajaran &amp; gelombang)</h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
          </div>
        </div>
        <div class="box-body">
          <div class="row">
            <div class="col-sm-6">
              <div class="info-box-custom bg-grad-blue">
                <i class="fa fa-users info-icon"></i>
                <div>
                  <span class="info-label">Total Pendaftar</span>
                  <span class="info-value" id="info-gel-pendaftar">0</span>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="info-box-custom bg-grad-green">
                <i class="fa fa-money info-icon"></i>
                <div>
                  <span class="info-label">Sudah Membayar</span>
                  <span class="info-value" id="info-gel-bayar">0</span>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="info-box-custom bg-grad-yellow">
                <i class="fa fa-graduation-cap info-icon"></i>
                <div>
                  <span class="info-label">Calon Siswa (Lolos)</span>
                  <span class="info-value" id="info-gel-lolos">0</span>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="info-box-custom bg-grad-red">
                <i class="fa fa-check-circle info-icon"></i>
                <div>
                  <span class="info-label">Sudah Daftar Ulang</span>
                  <span class="info-value" id="info-gel-daftar-ulang">0</span>
                </div>
              </div>
            </div>
          </div>

          <form id="form_filter_gelombang" method="post" class="form-inline" style="margin: 10px 0 15px 0;">
            <input id="jenjang_gelombang" type="hidden" name="jenjang" value="<?= $jenjang; ?>">
            <div class="form-group" style="margin-right: 8px;">
              <label style="display:block; font-size:11px; color:#666;">Tahun Ajaran</label>
              <?php
                $get_tahun_ajaran = $this->db->order_by('tanggal_mulai', 'desc')->get('tahun_ajaran')->result();
                // ponytail: batas filter TA = TA saat ini + 1 (tahun depan); ganti logika bulan jika cutoff berbeda
                $ta_awal = ((int) date("n") >= 7) ? (int) date("Y") : (int) date("Y") - 1;
                $ta_max = ($ta_awal + 1)."/".($ta_awal + 2);
                echo "<select class='form-control input-sm' id='tahun_ajaran' name='tahun_ajaran'>";
                echo "<option value=''>Pilih Tahun Ajaran</option>";
                if (!empty($get_tahun_ajaran)) {
                  $ada_max = false;
                  foreach ($get_tahun_ajaran as $key => $value) {
                    if (strcmp($value->label, $ta_max) > 0) { continue; }
                    if ($value->label == $ta_max) { $ada_max = true; }
                    echo "<option value='".$value->label."'".($value->label == $ta_max ? " selected" : "").">".$value->label."</option>";
                  }
                  if (!$ada_max) {
                    echo "<option value='".$ta_max."' selected>".$ta_max."</option>";
                  }
                }
                echo "</select>";
              ?>
            </div>
            <div class="form-group" style="margin-right: 8px;">
              <label style="display:block; font-size:11px; color:#666;">Gelombang</label>
              <select name="gelombang" id="gelombang" class="form-control input-sm">
                <option value="">Pilih Gelombang</option>
                <option value="1">Gelombang 1</option>
                <option value="2">Gelombang 2</option>
                <option value="3">Gelombang 3</option>
              </select>
            </div>
            <div class="form-group" style="vertical-align: bottom;">
              <button id="btn_filter_gelombang" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
              <button id="btn_reset_gelombang" class="btn btn-default btn-sm"><i class="fa fa-undo"></i> Reset</button>
              <button id="btn_export_gelombang" class="btn btn-success btn-sm"><i class="fa fa-file-excel-o"></i> Export XLS</button>
            </div>
          </form>

          <div class="chart-wrap">
            <div class="chart-loading" id="chart-gel-loading"><i class="fa fa-spinner fa-spin fa-2x"></i></div>
            <div class="chart-empty" id="chart-gel-empty">Tidak ada data untuk filter ini.</div>
            <div class="chart" id="chart-psb-gelombang" style="height: 280px;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12" style="margin-top: 20px;">
      <div class="box box-info" style="border-top: 3px solid #f39c12; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-radius: 4px;">
        <div class="box-header with-border" style="background: #f39c12; color: #fff;">
          <h3 class="box-title" style="color: #fff; font-weight: 600;"><i class="fa fa-table"></i> Detail Pendaftar</h3>
          <div style="float:right; margin: 2px 15px 0 0;">
            <select id="filter_status_du" class="form-control input-sm" style="display:inline-block; width:auto;">
              <option value="">Semua Status DU</option>
              <option value="Lunas">DU Lunas</option>
              <option value="Belum">DU Belum</option>
            </select>
          </div>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" style="color:#fff;"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" style="color:#fff;"><i class="fa fa-times"></i></button>
          </div>
        </div>
        <div class="box-body">
          <table id="detail_table" class="table table-striped table-bordered table-hover table-psb" cellspacing="0" width="100%">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Nomor Peserta</th>
                <th>Jenis Kelamin</th>
                <th>No. Telepon Ibu</th>
                <th>No. Telepon Ayah</th>
                <th>Email</th>
                <th>Asal Sekolah</th>
                <th>Status Kelulusan</th>
                <th>Pembayaran Pendaftaran</th>
                <th>Pembayaran Daftar Ulang</th>
                <th>Tgl Bayar DU</th>
                <th>TA</th>
                <th>Gel</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</section>

<!-- Modal Detail Siswa -->
<div class="modal fade modal-detail-siswa" id="modal-detail-siswa" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-user"></i> Detail Siswa</h4>
      </div>
      <div class="modal-body" id="modal-detail-siswa-body">
        <div class="text-center text-muted" style="padding: 30px 0;"><i class="fa fa-spinner fa-spin"></i> Memuat data...</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="<?= BASE_ASSET; ?>admin-lte/plugins/morris/morris.min.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.bootstrap.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.5/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.bootstrap.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.html5.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.print.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.5/js/buttons.colVis.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

<script>
$(function () {
  "use strict";

  // --- Helper: render badge untuk status ---
  function badgeLulus(val) {
    if (val === 'Lulus')        return '<span class="badge bg-green"><i class="fa fa-check"></i> Lulus</span>';
    if (val === 'Cadangan')     return '<span class="badge bg-yellow"><i class="fa fa-clock-o"></i> Cadangan</span>';
    if (val === 'Tidak Lulus')  return '<span class="badge bg-red"><i class="fa fa-times"></i> Tidak Lulus</span>';
    if (val === 'Mutasi')       return '<span class="badge bg-grey"><i class="fa fa-exchange"></i> Mutasi</span>';
    return '<span class="badge bg-gray">Menunggu</span>';
  }
  function badgeBayar(val) {
    if (val === 'Lunas')  return '<span class="badge bg-green"><i class="fa fa-check"></i> Lunas</span>';
    if (val === 'Mutasi') return '<span class="badge bg-grey"><i class="fa fa-exchange"></i> Mutasi</span>';
    return '<span class="badge bg-yellow"><i class="fa fa-clock-o"></i> Belum</span>';
  }

  // --- Helper: update 4 info-boxes dari data chart ---
  function updateInfoBoxes(prefix, json) {
    var data = (typeof json === 'string') ? JSON.parse(json) : json;
    var row = (data && data.length) ? data[0] : {};
    $('#info-' + prefix + '-pendaftar').text(row.total_siswa || 0);
    $('#info-' + prefix + '-bayar').text(row.total_siswa_daftar || 0);
    $('#info-' + prefix + '-lolos').text(row.total_siswa_daftar_ulang || 0);
    $('#info-' + prefix + '-daftar-ulang').text(row.total_sudah_daftar_ulang || 0);
  }

  // --- Chart 1: tanggal ---
  function loadChartTanggal(startDate, endDate) {
    var params = { jenjang: $('#jenjang').val() };
    if (startDate) params.start_date = startDate;
    if (endDate)   params.end_date   = endDate;
    $('#chart-psb-loading').addClass('active');
    $('#chart-psb-empty').removeClass('active');
    $.ajax({
      type: "POST",
      url: "<?= site_url('administrator/dashboard_psb/chart_psb'); ?>",
      data: params,
      success: function(data) {
        var parsed = JSON.parse(data);
        updateInfoBoxes('psb', parsed);
        $("#chart-psb").empty();
        //opsi B: rentang bisa berisi pembayar DU saja (pendaftar 0) — render bila salah satu angka > 0
        if (!parsed || !parsed.length || (!parsed[0].total_siswa && !parsed[0].total_sudah_daftar_ulang)) {
          $('#chart-psb-empty').addClass('active');
        } else {
          new Morris.Bar({
            element: 'chart-psb',
            resize: true,
            data: parsed,
            barColors: ['#00A65A', '#4285F4', '#EA4335', '#FF8000'],
            xkey: 'keterangan',
            ykeys: ['total_siswa', 'total_siswa_daftar', 'total_siswa_daftar_ulang', 'total_sudah_daftar_ulang'],
            labels: ['Total Pendaftar', 'Sudah Membayar', 'Calon Siswa (Lolos)', 'Sudah Daftar Ulang'],
            xLabelsAngle: 30,
            hideHover: 'false'
          });
        }
      },
      error: function() { alert('Gagal memuat grafik'); },
      complete: function() { $('#chart-psb-loading').removeClass('active'); }
    });
  }

  // --- Chart 2: gelombang ---
  function loadChartGelombang(gelombang, tahunAjaran) {
    var params = { jenjang: $('#jenjang_gelombang').val() };
    if (gelombang)    params.gelombang    = gelombang;
    if (tahunAjaran)  params.tahun_ajaran = tahunAjaran;
    $('#chart-gel-loading').addClass('active');
    $('#chart-gel-empty').removeClass('active');
    $.ajax({
      type: "POST",
      url: "<?= site_url('administrator/dashboard_psb/chart_psb_gelombang'); ?>",
      data: params,
      success: function(data) {
        var parsed = JSON.parse(data);
        updateInfoBoxes('gel', parsed);
        $("#chart-psb-gelombang").empty();
        if (!parsed || !parsed.length || !parsed[0].total_siswa) {
          $('#chart-gel-empty').addClass('active');
        } else {
          new Morris.Bar({
            element: 'chart-psb-gelombang',
            resize: true,
            data: parsed,
            barColors: ['#00A65A', '#4285F4', '#EA4335', '#FF8000'],
            xkey: 'keterangan',
            ykeys: ['total_siswa', 'total_siswa_daftar', 'total_siswa_daftar_ulang', 'total_sudah_daftar_ulang'],
            labels: ['Total Pendaftar', 'Sudah Membayar', 'Calon Siswa (Lolos)', 'Sudah Daftar Ulang'],
            xLabelsAngle: 30,
            hideHover: 'false'
          });
        }
      },
      error: function() { alert('Gagal memuat grafik'); },
      complete: function() { $('#chart-gel-loading').removeClass('active'); }
    });
  }

  // --- Initial load ---
  loadChartTanggal();
  loadChartGelombang();

  // --- DataTable init ---
  var currentFilter = { tipe: 'tanggal' };
  function buildTableParams() {
    if (currentFilter.tipe === 'gelombang') {
      return {
        jenjang: $('#jenjang_gelombang').val(),
        gelombang: $('#gelombang').val(),
        tahun_ajaran: $('#tahun_ajaran').val(),
        tipe: "gelombang",
      };
    }
    return {
      jenjang: $('#jenjang').val(),
      start_date: $('#start_date').val(),
      end_date: $('#end_date').val(),
      tipe: "tanggal",
    };
  }

  var detailTable = $('#detail_table').DataTable({
    ajax: {
      url: "<?= site_url('administrator/dashboard_psb/detail_table'); ?>",
      type: 'POST',
      data: function(d) { return buildTableParams(); }
    },
    columns: [
      { data: 'no', name: 'no' },
      { data: 'nama_lengkap', name: 'nama_lengkap' },
      { data: 'no_peserta', name: 'no_peserta' },
      { data: 'jenis_kelamin', name: 'jenis_kelamin' },
      { data: 'notelp_ibu', name: 'notelp_ibu' },
      { data: 'notelp_ayah', name: 'notelp_ayah' },
      { data: 'email', name: 'email' },
      { data: 'sekolah_asal', name: 'sekolah_asal' },
      { data: 'status_lulus', name: 'status_lulus' },
      { data: 'status_pendaftaran', name: 'status_pendaftaran' },
      { data: 'status_daftar_ulang', name: 'status_daftar_ulang' },
      { data: 'tgl_bayar', name: 'tgl_bayar' },
      { data: 'tahun_ajaran', name: 'tahun_ajaran' },
      { data: 'gelombang', name: 'gelombang' },
      { data: 'id_siswa', name: 'id_siswa', visible: false, searchable: false },
      { data: null, name: 'aksi', orderable: false, searchable: false, defaultContent: '' },
    ],
    columnDefs: [
      { targets: 0, orderable: false, className: 'text-center' },
      { targets: [2,3,4,5,8,9,10,11,12,13,15], className: 'text-center' },
      { targets: [4,5,6,7], className: 'text-center col-truncate' },
      { targets: '_all', className: 'dt-head-center' },
      { targets: 8,  render: function(d) { return badgeLulus(d); } },
      { targets: 9,  render: function(d) { return badgeBayar(d); } },
      { targets: 10, render: function(d) { return badgeBayar(d); } },
      { targets: 11, render: function(d) { return d || '-'; } },
      { targets: 15, render: function(d, t, row) {
        var id = row.id_siswa || '';
        if (!id) return '';
        return '<button class="btn btn-xs btn-info btn-detail-siswa" data-id="' + id + '" title="Lihat Detail"><i class="fa fa-eye"></i></button>';
      } },
    ],
    order: [[0, 'asc']],
    pageLength: 25,
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
    scrollX: true,
    responsive: true,
    processing: true,
    language: { url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json" }
  });

  // --- Filter Status DU (kolom status_daftar_ulang) ---
  $('#filter_status_du').on('change', function() {
    var val = this.value || '';
    detailTable.column(10).search(val, true, false).draw();
  });

  // --- Filter tanggal ---
  function isValidDateRange(s, e) {
    if (!s || !e) return true;
    return new Date(s) <= new Date(e);
  }

  $("#btn_filter").click(function(e) {
    e.preventDefault();
    if (!isValidDateRange($('#start_date').val(), $('#end_date').val())) {
      $('#date-error').addClass('active');
      return;
    }
    $('#date-error').removeClass('active');
    currentFilter.tipe = 'tanggal';
    loadChartTanggal($('#start_date').val(), $('#end_date').val());
    detailTable.ajax.reload();
  });

  $("#btn_reset").click(function(e) {
    e.preventDefault();
    $('#start_date').val('');
    $('#end_date').val('');
    $('#date-error').removeClass('active');
    currentFilter.tipe = 'tanggal';
    loadChartTanggal();
    detailTable.ajax.reload();
  });

  $("#btn_export").click(function(e) {
    e.preventDefault();
    if (!isValidDateRange($('#start_date').val(), $('#end_date').val())) {
      $('#date-error').addClass('active');
      return;
    }
    window.location.href = '<?= base_url('administrator/dashboard_psb/export_chart_psb'); ?>?jenjang='+$('#jenjang').val()+'&start_date='+$('#start_date').val()+'&end_date='+$('#end_date').val();
  });

  // --- Filter gelombang ---
  $("#btn_filter_gelombang").click(function(e) {
    e.preventDefault();
    currentFilter.tipe = 'gelombang';
    loadChartGelombang($('#gelombang').val(), $('#tahun_ajaran').val());
    detailTable.ajax.reload();
  });

  $("#btn_reset_gelombang").click(function(e) {
    e.preventDefault();
    $('#tahun_ajaran').val('');
    $('#gelombang').val('');
    currentFilter.tipe = 'gelombang';
    loadChartGelombang();
    detailTable.ajax.reload();
  });

  $("#btn_export_gelombang").click(function(e) {
    e.preventDefault();
    var tahun_ajaran_url = $('#tahun_ajaran').val().replace(/\//g, '_');
    window.location.href = '<?= base_url('administrator/dashboard_psb/export_chart_psb_gelombang'); ?>?jenjang='+$('#jenjang_gelombang').val()+'&gelombang='+$('#gelombang').val()+'&tahun_ajaran='+tahun_ajaran_url;
  });

  // --- Modal Detail Siswa (bertab) ---
  function esc(v) { return (v === null || v === undefined) ? '' : $('<div>').text(String(v)).html(); }
  function dash(v) { return (v === null || v === undefined || String(v) === '') ? '-' : esc(v); }
  function fileLink(url, label) {
    if (!url) return '-';
    return '<a href="' + url + '" target="_blank"><i class="fa fa-download"></i> ' + label + '</a>';
  }
  function pairRows(rows) {
    var html = '<table class="table table-bordered table-striped table-detail"><tbody>';
    for (var i = 0; i < rows.length; i += 2) {
      html += '<tr><th>' + rows[i][0] + '</th><td>' + (rows[i][1] || '-') + '</td>';
      if (rows[i+1]) {
        html += '<th>' + rows[i+1][0] + '</th><td>' + (rows[i+1][1] || '-') + '</td>';
      } else {
        html += '<th></th><td></td>';
      }
      html += '</tr>';
    }
    return html + '</tbody></table>';
  }

  function tabDiri(s, files, wil, resp) {
    var alamat = (s.alamat ? esc(s.alamat) : '');
    var wilParts = [];
    if (wil && wil.kelurahan) wilParts.push(esc(wil.kelurahan));
    if (wil && wil.kecamatan) wilParts.push(esc(wil.kecamatan));
    if (wil && wil.kota)      wilParts.push(esc(wil.kota));
    if (wil && wil.provinsi)  wilParts.push(esc(wil.provinsi));
    if (wilParts.length) alamat += (alamat ? ', ' : '') + wilParts.join(', ');
    if (s.kode_pos) alamat += (alamat ? ' ' : '') + esc(s.kode_pos);

    var html = '<div class="row" style="margin-bottom: 12px;">';
    var foto = files.foto_peserta || '';
    html += '<div class="col-sm-3 col-xs-4 text-center">';
    if (foto) {
      html += '<a href="' + foto + '" target="_blank"><img src="' + foto + '" class="img-thumbnail" style="max-width: 100%; max-height: 170px;"></a>';
      html += '<div style="font-size:11px;color:#888;margin-top:4px;">Foto Peserta</div>';
    } else {
      html += '<div class="foto-kosong"><i class="fa fa-user fa-2x"></i><div style="font-size:11px;">Tanpa Foto</div></div>';
    }
    html += '</div><div class="col-sm-9 col-xs-8">';
    html += '<h4 style="margin: 2px 0 6px 0;"><b>' + dash(s.nama_lengkap) + '</b></h4>';
    html += '<div style="font-size:13px;color:#555;margin-bottom:4px;">No Peserta: <b>' + dash(s.no_peserta) + '</b></div>';
    html += '<div style="margin-bottom:4px;">' + badgeLulus(s.status_lulus) + '</div>';
    html += '<div style="font-size:12px;color:#777;">' + dash(resp.sekolah_nama) + ' &middot; TA ' + dash(s.tahun_ajaran) + ' &middot; Gel. ' + dash(s.gelombang) + '</div>';
    html += '</div></div>';

    var peminatan = s.peminatan_ft || s.peminatan_sma || '';
    var ppsbb = (String(s.ppsbb) === '1') ? 'Ya' : 'Tidak';
    var rows = [
      ['NISN', dash(s.nisn)],                          ['NIK', dash(s.nik)],
      ['Jenis Kelamin', dash(s.jenis_kelamin)],        ['Agama', dash(s.agama)],
      ['Tempat Lahir', dash(s.tempat_lahir)],          ['Tanggal Lahir', dash(s.tgl_lahir)],
      ['Email', dash(s.email)],                        ['NPSN', dash(s.npsn)],
      ['Alamat Lengkap', alamat || '-'],               ['Asal Sekolah', dash(resp.sekolah_nama)],
      ['Sumber Informasi', dash(s.sumber_informasi)],  ['Peminatan', dash(peminatan)],
      ['PPSBB', ppsbb],                                ['Mutasi', dash(s.is_mutasi)],
      ['Kelas Mutasi', dash(s.kelas_mutasi)],          ['Gelombang', dash(s.gelombang)],
      ['Akte Lahir', fileLink(files.akte_lahir, 'Lihat file')], ['Kartu Keluarga', fileLink(files.kartu_keluarga, 'Lihat file')]
    ];
    html += pairRows(rows);
    return html;
  }

  function tabOrtu(s) {
    var rows = [
      ['Nama Ayah', dash(s.nama_ayah)],            ['Nama Ibu', dash(s.nama_ibu)],
      ['Pekerjaan Ayah', dash(s.pekerjaan_ayah)],  ['Pekerjaan Ibu', dash(s.pekerjaan_ibu)],
      ['No. Telp Ayah', dash(s.notelp_ayah)],      ['No. Telp Ibu', dash(s.notelp_ibu)],
      ['Email Orang Tua', dash(s.email_ms_office_ortu)]
    ];
    return pairRows(rows);
  }

  function tabRapor(rapor) {
    if (!rapor || !rapor.nilai) {
      return '<div class="text-muted" style="padding: 20px 0; text-align:center;">Tidak ada data nilai rapor.</div>';
    }
    var n = rapor.nilai;
    var mk = [
      ['B. Inggris', 'b_inggris'], ['B. Indonesia', 'b_indonesia'],
      ['IPA', 'ipa'], ['IPS', 'ips'], ['Matematika', 'matematika']
    ];
    // Ambil nilai per mapel per semester; sembunyikan mapel yang nilainya 0/kosong di SEMUA semester
    function nilaiMapel(key, sem) { var v = n[key + (sem > 1 ? sem : '')]; return (v === null || v === undefined || v === '' || Number(v) === 0) ? null : Number(v); }
    var mkAktif = [];
    for (var a = 0; a < mk.length; a++) {
      var ada = false;
      for (var s = 1; s <= 4; s++) { if (nilaiMapel(mk[a][1], s) !== null) { ada = true; break; } }
      if (ada) { mkAktif.push(mk[a]); }
    }
    if (!mkAktif.length) {
      return '<div class="text-muted" style="padding: 20px 0; text-align:center;">Tidak ada data nilai rapor.</div>';
    }
    var html = '<div class="table-responsive"><table class="table table-bordered table-striped table-detail"><thead><tr>';
    html += '<th>Semester</th>';
    for (var m = 0; m < mkAktif.length; m++) { html += '<th class="text-center">' + esc(mkAktif[m][0]) + '</th>'; }
    html += '<th class="text-center"><b>Rata-rata</b></th>';
    html += '</tr></thead><tbody>';
    var totalSemua = 0, jmlSemua = 0;
    for (var i = 1; i <= 4; i++) {
      html += '<tr><td><b>Semester ' + i + '</b></td>';
      var totalSem = 0, jmlSem = 0;
      for (var m2 = 0; m2 < mkAktif.length; m2++) {
        var v = nilaiMapel(mkAktif[m2][1], i);
        if (v !== null) { totalSem += v; jmlSem++; totalSemua += v; jmlSemua++; }
        html += '<td class="text-center">' + (v === null ? '-' : esc(v)) + '</td>';
      }
      var rataSem = jmlSem > 0 ? (totalSem / jmlSem) : null;
      html += '<td class="text-center"><b>' + (rataSem === null ? '-' : rataSem.toFixed(2)) + '</b></td>';
      html += '</tr>';
    }
    var rataAll = jmlSemua > 0 ? (totalSemua / jmlSemua) : null;
    html += '<tr><td><b>Rata-rata Keseluruhan</b></td>';
    for (var c = 0; c < mkAktif.length; c++) { html += '<td></td>'; }
    html += '<td class="text-center"><b>' + (rataAll === null ? '-' : rataAll.toFixed(2)) + '</b></td></tr>';
    html += '</tbody></table></div>';
    html += '<h5 style="margin-top: 14px;"><b>File Rapor</b></h5><div>';
    for (var f = 1; f <= 4; f++) {
      html += '<span style="margin-right: 14px; display:inline-block;">Semester ' + f + ': ' + fileLink((rapor.file_raport && rapor.file_raport[f]) || '', 'Unduh') + '</span>';
    }
    html += '</div>';
    return html;
  }

  function tabPrestasi(prestasi) {
    if (!prestasi || !prestasi.length) {
      return '<div class="text-muted" style="padding: 20px 0; text-align:center;">Tidak ada data prestasi.</div>';
    }
    var html = '<div class="table-responsive"><table class="table table-bordered table-striped table-detail"><thead><tr>';
    html += '<th class="text-center">No</th><th>Nama Prestasi</th><th>Jenis Lomba</th><th class="text-center">Tahun</th><th>File</th>';
    html += '</tr></thead><tbody>';
    for (var i = 0; i < prestasi.length; i++) {
      html += '<tr>';
      html += '<td class="text-center">' + (i + 1) + '</td>';
      html += '<td>' + dash(prestasi[i].nama_prestasi) + '</td>';
      html += '<td>' + dash(prestasi[i].jenis_lomba) + '</td>';
      html += '<td class="text-center">' + dash(prestasi[i].tahun) + '</td>';
      html += '<td>' + fileLink(prestasi[i].file, 'Sertifikat') + '</td>';
      html += '</tr>';
    }
    html += '</tbody></table></div>';
    return html;
  }

  function renderDetailTabs(resp) {
    var s = resp.data, files = resp.files || {}, rapor = resp.rapor || null;
    var prestasi = resp.prestasi || [], wil = resp.wilayah || {};
    var tabs = [
      { id: 'diri',     icon: 'fa-user',        label: 'Data Diri',      html: tabDiri(s, files, wil, resp) },
      { id: 'ortu',     icon: 'fa-users',       label: 'Data Orang Tua', html: tabOrtu(s) },
      { id: 'rapor',    icon: 'fa-file-text-o', label: 'Nilai Rapor',    html: tabRapor(rapor) },
      { id: 'prestasi', icon: 'fa-trophy',      label: 'Prestasi',       html: tabPrestasi(prestasi) }
    ];
    var html = '<ul class="nav nav-tabs" role="tablist">';
    for (var i = 0; i < tabs.length; i++) {
      html += '<li role="presentation"' + (i === 0 ? ' class="active"' : '') + '>';
      html += '<a href="#mdt-' + tabs[i].id + '" role="tab" data-toggle="tab"><i class="fa ' + tabs[i].icon + '"></i> ' + tabs[i].label + '</a></li>';
    }
    html += '</ul><div class="tab-content">';
    for (var j = 0; j < tabs.length; j++) {
      html += '<div role="tabpanel" class="tab-pane' + (j === 0 ? ' active' : '') + '" id="mdt-' + tabs[j].id + '">' + tabs[j].html + '</div>';
    }
    html += '</div>';
    $('#modal-detail-siswa-body').html(html);
    $('.modal-detail-siswa .modal-title').html('<i class="fa fa-user"></i> Detail Siswa: ' + esc(s.nama_lengkap || ''));
  }

  $(document).on('click', '.btn-detail-siswa', function() {
    var id = $(this).data('id');
    if (!id) return;
    $('#modal-detail-siswa-body').html('<div class="text-center text-muted" style="padding: 30px 0;"><i class="fa fa-spinner fa-spin"></i> Memuat data...</div>');
    $('.modal-detail-siswa .modal-title').html('<i class="fa fa-user"></i> Detail Siswa');
    $('#modal-detail-siswa').modal('show');
    $.ajax({
      url: '<?= site_url('administrator/dashboard_psb/detail_siswa'); ?>',
      type: 'POST',
      dataType: 'json',
      data: { id_siswa: id, jenjang: '<?= $jenjang; ?>' },
      success: function(resp) {
        if (!resp || !resp.status) {
          $('#modal-detail-siswa-body').html('<div class="alert alert-warning" style="margin: 15px;">' + (resp && resp.message ? resp.message : 'Data tidak ditemukan') + '</div>');
          return;
        }
        renderDetailTabs(resp);
      },
      error: function() {
        $('#modal-detail-siswa-body').html('<div class="alert alert-danger" style="margin: 15px;">Gagal memuat data siswa.</div>');
      }
    });
  });
});
</script>
