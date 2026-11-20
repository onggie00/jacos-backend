<style type="text/css">
   .info-box-custom { min-height: 64px; border-radius: 6px; margin-bottom: 8px; display: flex; align-items: center; padding: 8px 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.08); color: #fff; position: relative; overflow: hidden; }
   .info-box-custom .info-icon { font-size: 30px; opacity: 0.35; position: absolute; right: 12px; top: 50%; transform: translateY(-50%); }
   .info-box-custom .info-label { font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; margin-bottom: 2px; display: block; font-weight: 600; }
   .info-box-custom .info-value { font-size: 22px; font-weight: 700; line-height: 1.1; display: block; color: #fff; }
   .bg-grad-blue   { background: linear-gradient(135deg, #3c8dbc 0%, #367fa9 100%); }
   .bg-grad-green  { background: linear-gradient(135deg, #00a65a 0%, #008d4c 100%); }
   .bg-grad-yellow { background: linear-gradient(135deg, #f39c12 0%, #db8b0a 100%); }
   .bg-grad-red    { background: linear-gradient(135deg, #dd4b39 0%, #c0432f 100%); }
   .box-grafik { border-top: 3px solid #3c8dbc; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-radius: 4px; }
   .chart-psb-header { background: linear-gradient(135deg, #3c8dbc 0%, #367fa9 100%); color: #fff; }
   .chart-psb-header .box-title { color: #fff; font-weight: 600; }
   .chart-psb-header .btn-box-tool { color: #fff; }
   @media (max-width: 768px) {
      .content-header > h1 { font-size:18px; }
      .info-box-custom { min-height: 56px; }
      .info-box-custom .info-value { font-size: 18px; }
      .box-grafik .box-body { height:auto !important; }
      canvas.chart-canvas { height:220px !important; }
   }
</style>

<!-- Content Header -->
<section class="content-header">
   <h1>Buku Tamu <small>Dashboard</small></h1>
   <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li>Buku Tamu</li>
      <li class="active">Dashboard</li>
   </ol>
</section>

<!-- Main content -->
<section class="content">

   <!-- Tab: Daftar Tamu / Dashboard -->
   <ul class="nav nav-tabs" style="margin-bottom:15px">
      <li class="active">
         <a href="<?php echo site_url('administrator/buku_tamu/dashboard'); ?>"><i class="fa fa-dashboard"></i> Dashboard</a>
      </li>
      <li>
         <a href="<?php echo site_url('administrator/buku_tamu'); ?>"><i class="fa fa-list"></i> Daftar Tamu</a>
      </li>
   </ul>

   <!-- 4 kartu statistik (gaya dashboard_psb) -->
   <div class="row">
      <div class="col-md-3 col-sm-6 col-xs-12">
         <div class="info-box-custom bg-grad-blue">
            <i class="fa fa-users info-icon"></i>
            <div>
               <span class="info-label">Tamu Hari Ini</span>
               <span class="info-value"><?php echo _ent($stats['hari_ini']); ?></span>
            </div>
         </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xs-12">
         <div class="info-box-custom bg-grad-yellow">
            <i class="fa fa-calendar info-icon"></i>
            <div>
               <span class="info-label">Kunjungan Mendatang</span>
               <span class="info-value"><?php echo _ent($stats['mendatang']); ?></span>
            </div>
         </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xs-12">
         <div class="info-box-custom bg-grad-green">
            <i class="fa fa-user-plus info-icon"></i>
            <div>
               <span class="info-label">Total Bulan Ini</span>
               <span class="info-value"><?php echo _ent($stats['bulan_ini']); ?></span>
            </div>
         </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xs-12">
         <a href="<?php echo site_url('administrator/buku_tamu?status=baru'); ?>" style="text-decoration:none;color:#fff;display:block">
            <div class="info-box-custom bg-grad-red">
               <i class="fa fa-bell info-icon"></i>
               <div>
                  <span class="info-label">Perlu Follow-up</span>
                  <span class="info-value"><?php echo _ent($followup_count); ?></span>
               </div>
            </div>
         </a>
      </div>
   </div>

   <!-- Grafik -->
   <div class="row">
      <div class="col-md-6 col-xs-12">
         <div class="box box-info box-grafik">
            <div class="box-header with-border chart-psb-header">
               <h3 class="box-title"><i class="fa fa-bullhorn"></i> Sumber Informasi (Bulan Ini)</h3>
               <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
               </div>
            </div>
            <div class="box-body"><canvas id="chart_sumber" class="chart-canvas" height="240"></canvas></div>
         </div>
      </div>
      <div class="col-md-6 col-xs-12">
         <div class="box box-info box-grafik">
            <div class="box-header with-border chart-psb-header">
               <h3 class="box-title"><i class="fa fa-comments"></i> Topik Ditanyakan (Bulan Ini)</h3>
               <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
               </div>
            </div>
            <div class="box-body"><canvas id="chart_topik" class="chart-canvas" height="240"></canvas></div>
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

   // 1. Doughnut sumber informasi
   new Chart(document.getElementById('chart_sumber'), {
      type: 'doughnut',
      data: { labels: _labels(grafik.sumber), datasets: [{
         backgroundColor: PALETTE,
         data: _values(grafik.sumber)
      }]},
      options: { responsive: true, maintainAspectRatio: false }
   });

   // 2. Bar topik
   new Chart(document.getElementById('chart_topik'), {
      type: 'bar',
      data: { labels: _labels(grafik.topik), datasets: [{
         label: 'Frekuensi',
         backgroundColor: '#00a65a',
         data: _values(grafik.topik)
      }]},
      options: { responsive: true, maintainAspectRatio: false }
   });
});
</script>
