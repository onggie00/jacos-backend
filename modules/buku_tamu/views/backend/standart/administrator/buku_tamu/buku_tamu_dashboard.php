<style>
@media (max-width: 768px) {
   .content-header > h1 { font-size:18px; }
   .info-box { margin-bottom:10px; }
   .info-box-icon { height:auto; }
   .box-grafik .box-body { height:auto !important; }
   canvas.chart-canvas { height:220px !important; }
}
</style>

<!-- Content Header -->
<section class="content-header">
   <h1>Buku Tamu <small>Dashboard</small></h1>
   <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Buku Tamu</li>
   </ol>
</section>

<!-- Main content -->
<section class="content">
   <!-- 4 kartu statistik -->
   <div class="row">
      <div class="col-md-3 col-sm-6 col-xs-12">
         <div class="info-box">
            <span class="info-box-icon bg-blue"><i class="fa fa-users"></i></span>
            <div class="info-box-content">
               <span class="info-box-text">Tamu Hari Ini</span>
               <span class="info-box-number"><?php echo _ent($stats['hari_ini']); ?></span>
            </div>
         </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xs-12">
         <div class="info-box">
            <span class="info-box-icon bg-yellow"><i class="fa fa-calendar"></i></span>
            <div class="info-box-content">
               <span class="info-box-text">Kunjungan Mendatang</span>
               <span class="info-box-number"><?php echo _ent($stats['mendatang']); ?></span>
            </div>
         </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xs-12">
         <div class="info-box">
            <span class="info-box-icon bg-green"><i class="fa fa-user-plus"></i></span>
            <div class="info-box-content">
               <span class="info-box-text">Total Bulan Ini</span>
               <span class="info-box-number"><?php echo _ent($stats['bulan_ini']); ?></span>
            </div>
         </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xs-12">
         <a href="<?php echo site_url('administrator/buku_tamu/tamu'); ?>?status=baru">
            <div class="info-box">
               <span class="info-box-icon bg-red"><i class="fa fa-bell"></i></span>
               <div class="info-box-content">
                  <span class="info-box-text">Perlu Follow-up</span>
                  <span class="info-box-number"><?php echo _ent($followup_count); ?></span>
               </div>
            </div>
         </a>
      </div>
   </div>

   <!-- Grafik -->
   <div class="row">
      <div class="col-md-6 col-xs-12">
         <div class="box box-primary box-grafik">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-graduation-cap"></i> Pendaftar per Jenjang (Bulan Ini)</h3></div>
            <div class="box-body"><canvas id="chart_jenjang" class="chart-canvas" height="240"></canvas></div>
         </div>
      </div>
      <div class="col-md-6 col-xs-12">
         <div class="box box-info box-grafik">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-bullhorn"></i> Sumber Informasi (Bulan Ini)</h3></div>
            <div class="box-body"><canvas id="chart_sumber" class="chart-canvas" height="240"></canvas></div>
         </div>
      </div>
      <div class="col-md-6 col-xs-12">
         <div class="box box-success box-grafik">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-comments"></i> Topik Ditanyakan (Bulan Ini)</h3></div>
            <div class="box-body"><canvas id="chart_topik" class="chart-canvas" height="240"></canvas></div>
         </div>
      </div>
      <div class="col-md-6 col-xs-12">
         <div class="box box-warning box-grafik">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-line-chart"></i> Tren Pendaftar 14 Hari</h3></div>
            <div class="box-body"><canvas id="chart_tren" class="chart-canvas" height="240"></canvas></div>
         </div>
      </div>
   </div>
</section>

<!-- Chart.js local (fallback CDN) -->
<script src="<?= BASE_ASSET; ?>/admin-lte/plugins/chartjs/Chart.min.js"></script>
<script>window.Chart || document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"><\/script>');</script>

<script>
// Data JSON dari controller — HEX_TAG/APOS/QUOT/AMP mencegah XSS di dalam <script>.
var grafik = <?php echo json_encode($grafik, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

var PALETTE = ['#00a65a', '#f39c12', '#dd4b39', '#00c0ef', '#605ca8', '#f012be', '#001f3f', '#3c8dbc'];

function _labels(obj) { return Object.keys(obj); }
function _values(obj) { return Object.keys(obj).map(function(k) { return obj[k]; }); }

document.addEventListener('DOMContentLoaded', function() {
   if (typeof Chart === 'undefined') return;

   // 1. Bar per jenjang
   new Chart(document.getElementById('chart_jenjang'), {
      type: 'bar',
      data: { labels: _labels(grafik.per_jenjang), datasets: [{
         label: 'Pendaftar',
         backgroundColor: '#3c8dbc',
         data: _values(grafik.per_jenjang)
      }]},
      options: { responsive: true, maintainAspectRatio: false }
   });

   // 2. Doughnut sumber informasi
   new Chart(document.getElementById('chart_sumber'), {
      type: 'doughnut',
      data: { labels: _labels(grafik.sumber), datasets: [{
         backgroundColor: PALETTE,
         data: _values(grafik.sumber)
      }]},
      options: { responsive: true, maintainAspectRatio: false }
   });

   // 3. Bar topik
   new Chart(document.getElementById('chart_topik'), {
      type: 'bar',
      data: { labels: _labels(grafik.topik), datasets: [{
         label: 'Frekuensi',
         backgroundColor: '#00a65a',
         data: _values(grafik.topik)
      }]},
      options: { responsive: true, maintainAspectRatio: false }
   });

   // 4. Line tren 14 hari
   new Chart(document.getElementById('chart_tren'), {
      type: 'line',
      data: {
         labels: grafik.tren.map(function(r) { return r.tanggal; }),
         datasets: [{
            label: 'Pendaftar',
            borderColor: '#f39c12',
            backgroundColor: 'rgba(243, 156, 18, 0.2)',
            fill: true,
            data: grafik.tren.map(function(r) { return r.total; })
         }]
      },
      options: { responsive: true, maintainAspectRatio: false }
   });
});
</script>
