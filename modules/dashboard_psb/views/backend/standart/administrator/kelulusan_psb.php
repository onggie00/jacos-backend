<style>
  .box-kelulusan { border-top: 3px solid #3c8dbc; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-radius: 4px; }
  .kelulusan-header { background: linear-gradient(135deg, #3c8dbc 0%, #367fa9 100%); color: #fff; }
  .kelulusan-header .box-title { color: #fff; font-weight: 600; }
  .kelulusan-header .btn-box-tool { color: #fff; }
  .badge { display: inline-block; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 3px; color: #fff; }
  .badge.bg-green  { background: #00a65a; }
  .badge.bg-yellow { background: #f39c12; }
  .badge.bg-red    { background: #dd4b39; }
  .badge.bg-blue   { background: #3c8dbc; }
  .badge.bg-grey, .badge.bg-gray { background: #6c757d; }
  .table-psb thead th { background: #f4f4f4; font-weight: 600; text-align: center; }
  .table-psb tbody td { vertical-align: middle; }
  .table-psb td.col-truncate { max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  tr.row-selected { background-color: #fdf6e3 !important; }
  /* Filter */
  .filter-bar { background: #fbfbfb; border: 1px solid #eee; border-radius: 4px; padding: 10px 12px 12px 12px; margin-bottom: 14px; }
  .filter-field { display: flex; flex-direction: column; }
  .filter-field .filter-label { display: block; font-size: 11px; color: #666; font-weight: 600; margin-bottom: 4px; }
  .filter-field.filter-grow { flex: 1 1 200px; max-width: 320px; }
  .filter-actions { margin-left: auto; flex-direction: row; align-items: flex-end; padding-bottom: 1px; }
  .filter-actions .btn { margin-left: 0; }
  .filter-actions .btn + .btn { margin-left: 6px; }
  /* Bulk bar */
  #bulk-bar {
    display: none; margin-bottom: 14px;
    background: #fcf8e3; border: 1px solid #faebcc; border-radius: 4px;
    padding: 10px 14px;
  }
  #bulk-bar .bulk-label { display: block; font-size: 11px; color: #8a6d3b; font-weight: 600; margin-bottom: 2px; }
  #bulk-bar .bulk-count-box { font-size: 15px; font-weight: 700; color: #8a6d3b; }
  /* Modal detail bertab (clone dari grafik_psb) */
  .modal-detail-siswa .modal-header { background: linear-gradient(135deg, #3c8dbc 0%, #367fa9 100%); color: #fff; }
  .modal-detail-siswa .modal-header .close { color: #fff; opacity: 0.8; }
  .modal-detail-siswa .modal-title { font-weight: 600; }
  .modal-detail-siswa .nav-tabs { margin: 0; padding: 0 10px; border-bottom: 1px solid #ddd; background: #fafafa; }
  .modal-detail-siswa .nav-tabs > li > a { font-weight: 600; color: #555; border-radius: 4px 4px 0 0; }
  .modal-detail-siswa .nav-tabs > li.active > a { border-top: 2px solid #3c8dbc; font-weight: 700; }
  .modal-detail-siswa .tab-content { padding: 15px 5px 5px 5px; }
  .modal-detail-siswa .table-detail { margin-bottom: 0; }
  .modal-detail-siswa .table-detail th { background: #f4f4f4; width: 18%; font-weight: 600; }
  .modal-detail-siswa .table-detail td { vertical-align: middle; }
  .modal-detail-siswa .foto-kosong { border: 1px dashed #ccc; padding: 28px 0; border-radius: 4px; color: #bbb; }
  /* Tab kelulusan form */
  .kelulusan-form label { font-weight: 600; color: #555; }
  .kelulusan-form .form-control { max-width: 300px; }
  .kelulusan-info-box { background: #f7f9fc; border: 1px solid #e3eaf3; border-radius: 4px; padding: 10px 14px; margin-bottom: 12px; }
  .kelulusan-info-box h5 { margin: 0 0 6px 0; font-weight: 700; color: #3c8dbc; }
  @media (max-width: 767px) {
    .modal-detail-siswa .modal-dialog { width: 96%; margin: 8px auto; }
    .modal-detail-siswa .modal-body { max-height: 72vh; overflow-y: auto; }
    .modal-detail-siswa .nav-tabs > li > a { padding: 8px 6px; font-size: 12px; }
    .modal-detail-siswa .table-detail th, .modal-detail-siswa .table-detail td { display: block; width: 100% !important; }
    .modal-detail-siswa .table-detail th { border-bottom: 0; padding-bottom: 2px; }
    .modal-detail-siswa .table-detail td { border-top: 0; padding-top: 2px; }
    .filter-field { display: flex; flex-direction: column; width: 100%; margin: 0 0 8px 0; }
    .filter-field .form-control { width: 100%; }
    .filter-actions { margin-left: 0; }
    .filter-actions .btn { margin-bottom: 4px; }
    #bulk-bar .form-group { display: block; width: 100%; margin: 0 0 8px 0 !important; }
  }
</style>

<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap.min.css">

<section class="content-header">
    <?php $is_sd = in_array($jenjang, array('sd', 'kb', 'tk')); ?>
    <h1>
        Kelulusan
        <small><?= $jenjang == 'sd' ? 'PSB SD' : ($jenjang == 'kb' ? 'PSB KB' : ($jenjang == 'tk' ? 'PSB TK' : 'PSB France Track')); ?></small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li>Data PSB</li>
        <li class="active">Kelulusan</li>
    </ol>
</section>

<section class="content">

  <div class="row">
    <?php if (in_array($jenjang, array('sd', 'kb', 'tk'))): ?>
    <div class="col-md-12">
      <div class="alert alert-info"><i class="fa fa-info-circle"></i> Daftar pendaftar <?= strtoupper($jenjang); ?>. Aktivasi VA tagihan daftar ulang menggunakan <b>bank BNI</b>.</div>
    </div>
    <?php endif; ?>
    <div class="col-md-12">
      <div class="box box-info box-kelulusan">
        <div class="box-header with-border kelulusan-header">
          <h3 class="box-title"><i class="fa fa-graduation-cap"></i> Daftar Pendaftar</h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
          </div>
        </div>
        <div class="box-body">
          <form class="filter-bar" id="form-filter-kelulusan">
            <div style="display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px;">
              <div class="filter-field">
                <label class="filter-label">Tahun Ajaran</label>
              <?php
                $get_tahun_ajaran = $this->db->order_by('tanggal_mulai', 'desc')->get('tahun_ajaran')->result();
                echo "<select class='form-control input-sm' id='filter_ta' name='tahun_ajaran' style='min-width:160px;'>";
                echo "<option value=''>Semua Tahun Ajaran</option>";
                if (!empty($get_tahun_ajaran)) {
                  foreach ($get_tahun_ajaran as $key => $value) {
                    echo "<option value='".str_replace('/', '_', $value->label)."'>".$value->label."</option>";
                  }
                }
                echo "</select>";
              ?>
              </div>
              <div class="filter-field">
                <label class="filter-label">Gelombang</label>
                <select id="filter_gelombang" class="form-control input-sm" style="min-width:140px;">
                  <option value="">Semua Gelombang</option>
                  <option value="1">Gelombang 1</option>
                  <option value="2">Gelombang 2</option>
                  <option value="3">Gelombang 3</option>
                </select>
              </div>
              <div class="filter-field">
                <label class="filter-label">Status Kelulusan</label>
                <select id="filter_status_lulus" class="form-control input-sm" style="min-width:160px;">
                  <option value="">Semua Status</option>
                  <option value="1">Menunggu Konfirmasi</option>
                  <option value="2">Lulus</option>
                  <option value="3">Tidak Lulus</option>
                  <option value="4">Cadangan</option>
                  <?php if ($jenjang == 'ppsbbft') { ?><option value="5">Lulus Seleksi Berkas</option><?php } ?>
                </select>
              </div>
              <div class="filter-field filter-grow">
                <label class="filter-label">Cari</label>
                <input type="text" id="filter_q" class="form-control input-sm" placeholder="Nama / No. Peserta / Email" style="width:100%;">
              </div>
              <div class="filter-field filter-actions">
                <button id="btn_filter_kelulusan" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
                <button id="btn_reset_kelulusan" class="btn btn-default btn-sm"><i class="fa fa-undo"></i> Reset</button>
                <button id="btn_export_kelulusan" class="btn btn-success btn-sm"><i class="fa fa-file-excel-o"></i> Export Excel</button>
              </div>
            </div>
          </form>

          <!-- Bulk bar -->
          <div id="bulk-bar">
            <form class="form-inline" id="form_bulk">
              <div class="form-group" style="margin-right: 16px; vertical-align: bottom; padding-bottom: 10px;">
                <span class="bulk-count-box"><i class="fa fa-check-square-o"></i> <span id="bulk-count">0</span> siswa dipilih</span>
              </div>
              <div class="form-group" style="margin-right: 8px;">
                <label class="bulk-label" for="bulk_status_lulus">Status Lulus</label>
                <select id="bulk_status_lulus" class="form-control input-sm">
                  <option value="1">Menunggu Konfirmasi</option>
                  <option value="2" selected>Lulus</option>
                  <option value="3">Tidak Lulus</option>
                  <option value="4">Cadangan</option>
                  <?php if ($jenjang == 'ppsbbft') { ?><option value="5">Lulus Seleksi Berkas</option><?php } ?>
                </select>
              </div>
              <div class="form-group" style="margin-right: 8px; display:none;" id="bulk_cadangan_wrap">
                <label class="bulk-label" for="bulk_cadangan_no">No. Urut Cadangan</label>
                <input type="number" id="bulk_cadangan_no" class="form-control input-sm" min="1" max="100" style="max-width:110px;">
              </div>
              <div class="form-group" style="margin-right: 8px;">
                <label class="bulk-label" for="bulk_tgl_daftar_ulang">Tanggal Daftar Ulang (opsional)</label>
                <input type="date" id="bulk_tgl_daftar_ulang" class="form-control input-sm">
              </div>
              <div class="form-group" style="vertical-align: bottom; padding-bottom: 10px;">
                <button type="button" id="btn_bulk_submit" class="btn btn-success btn-sm"><i class="fa fa-save"></i> Update Terpilih</button>
              </div>
            </form>
          </div>

          <table id="kelulusan_table" class="table table-striped table-bordered table-hover table-psb" cellspacing="0" width="100%">
            <thead>
              <tr>
                <th><input type="checkbox" id="chk-all"></th>
                <th>No</th>
                <th>Nama</th>
                <th>Nomor Peserta</th>
                <th>Email</th>
                <th>TA</th>
                <th>Gel</th>
                <th>Status Kelulusan</th>
                <th>Cadangan</th>
                <th>Status Daftar Ulang</th>
                <th>No. Transaksi / VA</th>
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
      <div class="modal-footer" style="position: relative;">
        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Konfirmasi (Ya/Tidak) -->
<div class="modal fade" id="modal-confirm" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #f39c12 0%, #db8b0a 100%); color: #fff;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:0.8;"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" style="font-weight:600;"><i class="fa fa-question-circle"></i> Konfirmasi</h4>
      </div>
      <div class="modal-body" id="modal-confirm-body">Apakah anda yakin melakukan aksi tersebut?</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Tidak</button>
        <button type="button" class="btn btn-primary" id="btn-confirm-yes">Ya</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.3.5/js/dataTables.bootstrap.js"></script>

<script>
$(function () {
  "use strict";

  var JENJANG = '<?= $jenjang; ?>';
  var IS_SD = (JENJANG === 'sd');
  var KARTU_TIPE = (JENJANG === 'ppsbbft') ? 'ft' : JENJANG;
  var URL_TABLE = '<?= site_url('administrator/dashboard_psb/kelulusan_table'); ?>';
  var URL_DETAIL = '<?= site_url('administrator/dashboard_psb/detail_siswa'); ?>';
  var URL_UPDATE_LULUS = '<?= site_url('administrator/dashboard_psb/update_status_lulus'); ?>';
  var URL_BULK_LULUS = '<?= site_url('administrator/dashboard_psb/bulk_update_status_lulus'); ?>';
  var URL_AKTIVASI_VA = '<?= site_url('administrator/dashboard_psb/aktivasi_va_daftar_ulang'); ?>';
  var URL_KARTU = '<?= site_url('apiapp/siswa/export_kartu_siswa_sementara'); ?>';
  var URL_EXPORT = '<?= site_url('administrator/dashboard_psb/kelulusan_export'); ?>';

  var LULUS_LABEL = { 1: 'Menunggu Konfirmasi', 2: 'Lulus', 3: 'Tidak Lulus', 4: 'Cadangan', 5: 'Lulus Seleksi Berkas' };

  // --- Helper (clone dari grafik_psb) ---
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

  function badgeLulus(row) {
    var id = row.status_lulus;
    if (id == 2) return '<span class="badge bg-green"><i class="fa fa-check"></i> Lulus</span>';
    if (id == 3) return '<span class="badge bg-red"><i class="fa fa-times"></i> Tidak Lulus</span>';
    if (id == 4) return '<span class="badge bg-yellow"><i class="fa fa-clock-o"></i> Cadangan' + (row.cadangan_no ? ' #' + row.cadangan_no : '') + '</span>';
    if (id == 5) return '<span class="badge bg-blue"><i class="fa fa-file-text-o"></i> Lulus Seleksi Berkas</span>';
    return '<span class="badge bg-gray">Menunggu</span>';
  }
  function badgeDU(row) {
    if (row.status_bayar_du == '1') return '<span class="badge bg-green"><i class="fa fa-check"></i> Lunas</span>';
    if (row.status_bayar_du == '0' && row.status_du >= 1 && row.tgl_aktivasi) return '<span class="badge bg-yellow"><i class="fa fa-clock-o"></i> Belum Bayar</span>';
    if (row.status_du >= 1) return '<span class="badge bg-blue">Belum Aktif</span>';
    return '<span class="badge bg-gray">-</span>';
  }

  function buildParams() {
    return {
      jenjang: JENJANG,
      tahun_ajaran: $('#filter_ta').val(),
      gelombang: $('#filter_gelombang').val(),
      status_lulus: $('#filter_status_lulus').val(),
      q: $.trim($('#filter_q').val())
    };
  }

  var kelulusanTable = $('#kelulusan_table').DataTable({
    ajax: {
      url: URL_TABLE,
      type: 'POST',
      data: function(d) { return buildParams(); }
    },
    searching: false,
    columns: [
      { data: null, orderable: false, searchable: false, defaultContent: '', className: 'text-center chk-col' },
      { data: 'no' },
      { data: 'nama_lengkap' },
      { data: 'no_peserta', className: 'text-center' },
      { data: 'email' },
      { data: 'tahun_ajaran', className: 'text-center' },
      { data: 'gelombang', className: 'text-center' },
      { data: 'status_lulus', className: 'text-center' },
      { data: 'cadangan_no', className: 'text-center', orderable: false },
      { data: null, className: 'text-center', orderable: false },
      { data: 'no_transaksi', className: 'text-center' },
      { data: null, className: 'text-center', orderable: false, searchable: false }
    ],
    columnDefs: [
      { targets: 7, render: function(d, t, row) { return badgeLulus(row); } },
      { targets: 8, render: function(d, t, row) {
          return (parseInt(row.status_lulus, 10) === 4 && row.cadangan_no) ? '#' + esc(row.cadangan_no) : '-';
        } },
      { targets: 9, render: function(d, t, row) { return badgeDU(row); } },
      { targets: 10, render: function(d, t, row) {
          if (!row.no_transaksi || row.no_transaksi.indexOf('LDUI') === -1) return '-';
          return '<span class="col-truncate" style="display:inline-block;">' + esc(row.no_transaksi) + '</span><br><small>VA: ' + esc(row.va_number) + '</small>';
        } },
      { targets: 11, render: function(d, t, row) {
          var id = row.id_siswa || '';
          if (!id) return '';
          var html = '<button class="btn btn-xs btn-info btn-detail-siswa" data-id="' + id + '" data-row="' + encodeURIComponent(JSON.stringify(row)) + '" title="Lihat Detail"><i class="fa fa-eye"></i></button> ';
          if (row.lunas_du) {
            html += '<a class="btn btn-xs btn-success" href="' + URL_KARTU + '?id_siswa=' + id + '&tipe_siswa=' + KARTU_TIPE + '" target="_blank" title="Cetak Kartu Siswa Sementara"><i class="fa fa-print"></i></a>';
          }
          return html;
        } }
    ],
    order: [[1, 'asc']],
    pageLength: 25,
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
    scrollX: true,
    processing: true,
    language: { url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json" }
  });

  // checkbox render pada baris
  kelulusanTable.on('draw', function() {
    kelulusanTable.rows({ page: 'current' }).every(function() {
      var data = this.data();
      $(this.node()).find('.chk-col').html('<input type="checkbox" class="chk-siswa" value="' + data.id_siswa + '"' + (data.status_lulus == 2 && data.status_bayar_du == '1' ? ' disabled title="Sudah lulus & lunas"' : '') + '>');
    });
    updateBulkCount();
  });

  function selectedIds() {
    var ids = [];
    $('.chk-siswa:checked').each(function() { ids.push($(this).val()); });
    return ids;
  }
  function updateBulkCount() {
    var n = selectedIds().length;
    $('#bulk-count').text(n);
    var $bar = $('#bulk-bar');
    if (n > 0 && !$bar.is(':visible')) { $bar.css('display', 'block').hide().slideDown(150); }
    if (n === 0) { $bar.slideUp(150); }
    $('.chk-siswa').closest('tr').toggleClass('row-selected', false);
    $('.chk-siswa:checked').closest('tr').addClass('row-selected');
  }
  $(document).on('change', '.chk-siswa', function() {
    $(this).closest('tr').toggleClass('row-selected', $(this).prop('checked'));
    updateBulkCount();
  });
  $('#chk-all').on('change', function() {
    var on = $(this).prop('checked');
    $('.chk-siswa:not(:disabled)').prop('checked', on).closest('tr').toggleClass('row-selected', on);
    updateBulkCount();
  });

  // --- Filter ---
  $('#btn_filter_kelulusan').click(function(e) {
    e.preventDefault();
    kelulusanTable.ajax.reload();
  });
  $('#btn_reset_kelulusan').click(function(e) {
    e.preventDefault();
    $('#filter_ta').val('');
    $('#filter_gelombang').val('');
    $('#filter_status_lulus').val('');
    $('#filter_q').val('');
    kelulusanTable.ajax.reload();
  });
  $('#filter_q').on('keyup', function(e) {
    if (e.keyCode === 13) { kelulusanTable.ajax.reload(); }
  });

  // --- Export excel (filter aktif, POST form supaya respon = download) ---
  $('#btn_export_kelulusan').click(function(e) {
    e.preventDefault();
    var p = buildParams();
    var form = $('<form method="POST" action="' + URL_EXPORT + '">').appendTo('body');
    $.each(p, function(k, v) { form.append($('<input type="hidden" name="' + k + '">').val(v || '')); });
    form.submit();
    form.remove();
  });

  // --- Modal konfirmasi generik ---
  var confirmAction = null;
  function askConfirm(message, onYes) {
    $('#modal-confirm-body').html(message);
    confirmAction = onYes;
    $('#modal-confirm').modal('show');
  }
  $('#btn-confirm-yes').click(function() {
    $('#modal-confirm').modal('hide');
    if (typeof confirmAction === 'function') { confirmAction(); }
    confirmAction = null;
  });

  // ===== Tab-tab detail (clone dari grafik_psb) + tab Kelulusan =====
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
    html += '<div style="margin-bottom:4px;">' + badgeLulus(s) + '</div>';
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
    // SD: sembunyikan field khusus FT (Peminatan & PPSBB)
    if (IS_SD) {
      rows = rows.filter(function(r) { return r[0] !== 'Peminatan' && r[0] !== 'PPSBB'; });
    }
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

  // --- Tab kelulusan (khusus modul ini) ---
  function tabKelulusan(row) {
    var s = row.status_lulus;
    var html = '<div class="kelulusan-form">';
    html += '<div class="kelulusan-info-box"><h5><i class="fa fa-pencil-square-o"></i> Konfirmasi Kelulusan</h5>';
    html += '<div class="form-group"><label>Status Kelulusan</label>';
    html += '<select id="kl-status" class="form-control">';
    for (var k in LULUS_LABEL) {
      // ppsbbft saja: status 5 (Lulus Seleksi Berkas)
      if (k === '5' && JENJANG !== 'ppsbbft') { continue; }
      html += '<option value="' + k + '"' + (parseInt(s, 10) === parseInt(k, 10) ? ' selected' : '') + '>' + LULUS_LABEL[k] + '</option>';
    }
    html += '</select></div>';
    html += '<div class="form-group" id="kl-cadangan-wrap" style="display:' + (parseInt(s, 10) === 4 ? 'block' : 'none') + '"><label>Nomor Urut Cadangan (1-100)</label><input type="number" id="kl-cadangan" class="form-control" style="max-width:150px;" min="1" max="100" value="' + (row.cadangan_no ? esc(row.cadangan_no) : '') + '"></div>';
    html += '<div class="form-group"><label>Tanggal Daftar Ulang <span class="text-muted" style="font-weight:400;">(opsional)</span></label><input type="date" id="kl-tgl" class="form-control" style="max-width:220px;" value="' + (row.tgl_daftar_ulang ? row.tgl_daftar_ulang.substring(0, 10) : '') + '"></div>';
    html += '<button type="button" id="btn-kl-save" class="btn btn-primary btn-sm"><i class="fa fa-save"></i> Simpan</button>';
    html += '</div>';

    // info tagihan + aktivasi VA
    html += '<div class="kelulusan-info-box"><h5><i class="fa fa-money"></i> Tagihan Daftar Ulang (VA)</h5>';
    if (row.no_transaksi && row.no_transaksi.indexOf('LDUI') !== -1) {
      html += '<p style="margin-bottom:8px;">No. Transaksi: <b>' + esc(row.no_transaksi) + '</b><br>VA: <b>' + esc(row.va_number) + '</b><br>Status: ' + badgeDU(row) + '</p>';
    } else {
      html += '<p class="text-muted" style="margin-bottom:8px;">Belum ada tagihan daftar ulang.</p>';
    }
    if (parseInt(s, 10) === 2) {
      var sudahAktif = row.no_transaksi && (row.no_transaksi.indexOf('LDUI') !== -1 || row.no_transaksi.indexOf('JDUI') !== -1) && row.tgl_aktivasi;
      if (!sudahAktif) {
        html += '<button type="button" id="btn-kl-aktivasi" class="btn btn-warning btn-sm"><i class="fa fa-bolt"></i> Aktivasi VA</button>';
      } else if (row.status_bayar_du !== '1') {
        // tagihan lama masih belum dibayar: boleh regenerate — tagihan lama
        // dibatalkan terlebih dahulu ke BNI oleh backend, lalu dibuat tagihan baru
        html += '<span class="text-success" style="font-weight:600; margin-right:8px;"><i class="fa fa-check-circle"></i> VA sudah diaktivasi</span>';
        html += '<button type="button" id="btn-kl-aktivasi-ulang" class="btn btn-warning btn-sm"><i class="fa fa-bolt"></i> Aktivasi Ulang VA</button>';
        html += '<p class="text-muted" style="font-size:12px; margin:6px 0 0;">Tagihan lama yang belum dibayar akan dibatalkan, lalu tagihan baru dibuat.</p>';
      } else {
        html += '<span class="text-success" style="font-weight:600;"><i class="fa fa-check-circle"></i> VA sudah diaktivasi</span>';
      }
    } else {
      html += '<p class="text-muted" style="font-size:12px; margin:0;">Aktivasi VA tersedia setelah siswa berstatus Lulus.</p>';
    }
    html += '</div></div>';
    return html;
  }

  var currentDetailRow = null;

  function renderDetailTabs(resp, row) {
    var s = resp.data, files = resp.files || {}, rapor = resp.rapor || null;
    var prestasi = resp.prestasi || [], wil = resp.wilayah || {};
    var tabs = [
      { id: 'diri',      icon: 'fa-user',           label: 'Data Diri',      html: tabDiri(s, files, wil, resp) },
      { id: 'ortu',      icon: 'fa-users',          label: 'Data Orang Tua', html: tabOrtu(s) },
      { id: 'rapor',     icon: 'fa-file-text-o',    label: 'Nilai Rapor',    html: tabRapor(rapor) },
      { id: 'prestasi',  icon: 'fa-trophy',         label: 'Prestasi',       html: tabPrestasi(prestasi) },
      { id: 'kelulusan', icon: 'fa-graduation-cap', label: 'Kelulusan',      html: tabKelulusan(row) }
    ];
    // SD tidak kumpulkan prestasi saat daftar (modul SD tidak punya form prestasi) — sembunyikan tab
    if (IS_SD) {
      tabs = tabs.filter(function(t) { return t.id !== 'prestasi'; });
    }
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

  function showFooterAlert(type, msg) {
    var $f = $('.modal-detail-siswa .modal-footer');
    $f.find('.alert').remove();
    $f.prepend('<div class="alert alert-' + type + '" style="position:absolute; left:15px; bottom:60px; padding:6px 12px; margin:0; z-index:10;">' + msg + '</div>');
    setTimeout(function() { $f.find('.alert').fadeOut(function() { $(this).remove(); }); }, 3500);
  }

  $(document).on('click', '.btn-detail-siswa', function() {
    var id = $(this).data('id');
    var row = JSON.parse(decodeURIComponent($(this).data('row')));
    currentDetailRow = row;
    if (!id) return;
    $('#modal-detail-siswa-body').html('<div class="text-center text-muted" style="padding: 30px 0;"><i class="fa fa-spinner fa-spin"></i> Memuat data...</div>');
    $('.modal-detail-siswa .modal-title').html('<i class="fa fa-user"></i> Detail Siswa');
    $('#modal-detail-siswa').modal('show');
    $.ajax({
      url: URL_DETAIL,
      type: 'POST',
      dataType: 'json',
      data: { id_siswa: id, jenjang: JENJANG },
      success: function(resp) {
        if (!resp || !resp.status) {
          $('#modal-detail-siswa-body').html('<div class="alert alert-warning" style="margin: 15px;">' + (resp && resp.message ? resp.message : 'Data tidak ditemukan') + '</div>');
          return;
        }
        renderDetailTabs(resp, row);
      },
      error: function() {
        $('#modal-detail-siswa-body').html('<div class="alert alert-danger" style="margin: 15px;">Gagal memuat data siswa.</div>');
      }
    });
  });

  // toggle input nomor cadangan: hanya tampil saat status = Cadangan (4)
  $(document).on('change', '#kl-status', function() {
    $('#kl-cadangan-wrap').toggle(parseInt($(this).val(), 10) === 4);
  });

  // --- Simpan status lulus dari tab kelulusan ---
  $(document).on('click', '#btn-kl-save', function() {
    var $btn = $(this);
    var id = currentDetailRow ? currentDetailRow.id_siswa : null;
    if (!id) return;
    var status = $('#kl-status').val();
    var tgl = $('#kl-tgl').val();
    var cadanganNo = (parseInt(status, 10) === 4) ? $('#kl-cadangan').val() : '';
    if (parseInt(status, 10) === 4 && (!cadanganNo || parseInt(cadanganNo, 10) < 1 || parseInt(cadanganNo, 10) > 100)) {
      showFooterAlert('danger', 'Nomor Urut Cadangan wajib diisi (1-100).');
      return;
    }
    askConfirm('Apakah anda yakin melakukan aksi tersebut?', function() {
      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');
      $.ajax({
        url: URL_UPDATE_LULUS,
        type: 'POST',
        dataType: 'json',
        data: { id_siswa: id, status_lulus: status, tgl_daftar_ulang: tgl, cadangan_no: cadanganNo, jenjang: JENJANG },
        success: function(resp) {
          $btn.prop('disabled', false).html('<i class="fa fa-save"></i> Simpan');
          if (resp && resp.success) {
            kelulusanTable.ajax.reload(null, false);
            currentDetailRow.status_lulus = parseInt(status, 10);
            currentDetailRow.cadangan_no = (status == 4 && cadanganNo) ? parseInt(cadanganNo, 10) : null;
            if (status == 2) { currentDetailRow.status_du = 1; }
            $('#modal-detail-siswa-body').find('#mdt-kelulusan').html(tabKelulusan(currentDetailRow));
            showFooterAlert('success', esc(resp.message));
          } else {
            showFooterAlert('danger', esc(resp && resp.message ? resp.message : 'Gagal menyimpan'));
          }
        },
        error: function() {
          $btn.prop('disabled', false).html('<i class="fa fa-save"></i> Simpan');
          showFooterAlert('danger', 'Gagal menyimpan status kelulusan.');
        }
      });
    });
  });

  // --- Aktivasi VA dari tab kelulusan ---
  $(document).on('click', '#btn-kl-aktivasi, #btn-kl-aktivasi-ulang', function() {
    var $btn = $(this);
    var id = currentDetailRow ? currentDetailRow.id_siswa : null;
    if (!id) return;
    var pesan = ($btn.attr('id') === 'btn-kl-aktivasi-ulang')
      ? 'Tagihan lama yang belum dibayar akan DIBATALKAN terlebih dahulu, lalu tagihan VA baru dibuat dan slip dikirim via email. Lanjutkan?'
      : 'Apakah anda yakin melakukan aksi tersebut? Tagihan VA daftar ulang akan dibuat dan slip pembayaran dikirim via email.';
    askConfirm(pesan, function() {
      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memproses...');
      $.ajax({
        url: URL_AKTIVASI_VA,
        type: 'POST',
        dataType: 'json',
        data: { id_siswa: id, jenjang: JENJANG },
        success: function(resp) {
          $btn.prop('disabled', false);
          if (resp && resp.success) {
            kelulusanTable.ajax.reload(null, false);
            currentDetailRow.no_transaksi = resp.no_transaksi;
            currentDetailRow.va_number = resp.va_number;
            currentDetailRow.tgl_aktivasi = '1';
            currentDetailRow.status_bayar_du = '0';
            $('#modal-detail-siswa-body').find('#mdt-kelulusan').html(tabKelulusan(currentDetailRow));
            showFooterAlert('success', 'Tagihan ' + esc(resp.no_transaksi) + ' berhasil dibuat.');
          } else {
            showFooterAlert('danger', esc(resp && resp.message ? resp.message : 'Gagal aktivasi VA'));
          }
        },
        error: function() {
          $btn.prop('disabled', false).html('<i class="fa fa-bolt"></i> Aktivasi VA');
          showFooterAlert('danger', 'Gagal aktivasi VA.');
        }
      });
    });
  });

  // toggle input nomor cadangan bulk: hanya tampil saat status = Cadangan (4)
  $('#bulk_status_lulus').on('change', function() {
    $('#bulk_cadangan_wrap').toggle(parseInt($(this).val(), 10) === 4);
  });

  // --- Bulk submit ---
  $('#btn_bulk_submit').click(function(e) {
    e.preventDefault();
    var ids = selectedIds();
    if (!ids.length) { alert('Pilih minimal satu siswa.'); return; }
    var status = $('#bulk_status_lulus').val();
    var tgl = $('#bulk_tgl_daftar_ulang').val();
    var cadanganNo = (parseInt(status, 10) === 4) ? $('#bulk_cadangan_no').val() : '';
    if (parseInt(status, 10) === 4 && (!cadanganNo || parseInt(cadanganNo, 10) < 1 || parseInt(cadanganNo, 10) > 100)) {
      alert('Nomor Urut Cadangan wajib diisi (1-100) untuk status Cadangan.');
      return;
    }
    askConfirm('Apakah anda yakin melakukan aksi tersebut? (' + ids.length + ' siswa akan diupdate menjadi "' + LULUS_LABEL[status] + '")', function() {
      $.ajax({
        url: URL_BULK_LULUS,
        type: 'POST',
        dataType: 'json',
        data: { ids: JSON.stringify(ids), status_lulus: status, tgl_daftar_ulang: tgl, cadangan_no: cadanganNo, jenjang: JENJANG },
        success: function(resp) {
          if (resp && resp.success) {
            var msg = 'Berhasil: ' + resp.total_sukses + ' siswa.';
            if (resp.total_gagal > 0) {
              msg += ' Gagal: ' + resp.total_gagal + '.';
              for (var i = 0; i < resp.gagal.length && i < 5; i++) {
                msg += '\n- ' + (resp.gagal[i].nama || ('ID ' + resp.gagal[i].id)) + ': ' + resp.gagal[i].alasan;
              }
              if (resp.gagal.length > 5) { msg += '\n(dan ' + (resp.gagal.length - 5) + ' lainnya)'; }
            }
            alert(msg);
            $('.chk-siswa').prop('checked', false);
            $('#chk-all').prop('checked', false);
            kelulusanTable.ajax.reload(null, false);
            updateBulkCount();
          } else {
            alert(resp && resp.message ? resp.message : 'Gagal bulk update');
          }
        },
        error: function() { alert('Gagal bulk update.'); }
      });
    });
  });
});
</script>
