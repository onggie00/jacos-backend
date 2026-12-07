<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kebijakan Privasi — JACOS | Jakarta Cosmopolite Islamic School</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      /* Warna dari logo JACOS: navy + emas (header SOLID, bukan gradient) */
      --pp-biru: #2B3990;
      --pp-biru-dark: #232D75;
      --pp-biru-soft: #E9EBF8;
      --pp-gold: #F7C948;
      --pp-chip-text: #6B4E00;
      --pp-text: #23323D;
      --pp-text-soft: #5B6B78;
      --pp-garis: #DBE2F1;
      --pp-bg: #F3F5FB;
      --pp-radius: 18px;
      --pp-shadow: 0 10px 30px rgba(43, 57, 144, 0.10);
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
      background: var(--pp-bg);
      color: var(--pp-text);
      min-height: 100vh;
      padding-bottom: 40px;
    }

    /* ===== HEADER (solid navy) ===== */
    .pp-header {
      background: var(--pp-biru);
      padding: 28px 20px 56px;
      border-radius: 0 0 28px 28px;
      color: #fff;
      position: relative;
      overflow: hidden;
      text-align: center;
    }
    .pp-header::after {
      content: '';
      position: absolute; top: -40px; right: -40px;
      width: 190px; height: 190px; border-radius: 50%;
      background: var(--pp-biru-dark); opacity: .55;
    }
    .pp-header::before {
      content: '';
      position: absolute; bottom: -50px; left: -30px;
      width: 140px; height: 140px; border-radius: 50%;
      background: #5B8DEF; opacity: .35;
    }
    .pp-header > * { position: relative; z-index: 1; }
    .pp-brand {
      display: inline-flex; align-items: center; gap: 10px;
      margin-bottom: 14px;
    }
    .pp-brand img {
      width: 46px; height: 46px; object-fit: contain;
      background: #fff; padding: 5px; border-radius: 14px;
    }
    .pp-brand-name  { font-size: 20px; font-weight: 800; line-height: 1.1; text-align: left; }
    .pp-brand-name small { display: block; font-size: 11px; font-weight: 600; opacity: .85; }
    .pp-header h1 { font-size: 26px; font-weight: 800; margin-bottom: 8px; }
    .pp-header p  { font-size: 13.5px; opacity: .92; max-width: 560px; margin: 0 auto; line-height: 1.6; }
    .pp-chip {
      display: inline-block; margin-top: 14px;
      background: var(--pp-gold); color: var(--pp-chip-text);
      font-size: 12px; font-weight: 800; letter-spacing: .3px;
      padding: 7px 16px; border-radius: 999px;
    }

    /* ===== CARD ===== */
    .pp-card {
      max-width: 760px;
      margin: -18px auto 0;
      background: #fff;
      border-radius: var(--pp-radius);
      box-shadow: var(--pp-shadow);
      padding: 28px 30px 32px;
      position: relative; z-index: 2;
    }
    .pp-sec { margin-bottom: 26px; }
    .pp-sec:last-child { margin-bottom: 0; }
    .pp-sec h2 {
      font-size: 16px; font-weight: 800; color: var(--pp-biru-dark);
      margin-bottom: 10px; display: flex; align-items: center; gap: 10px;
    }
    .pp-sec h2::before {
      content: '';
      display: inline-block; width: 6px; height: 20px;
      background: var(--pp-gold); border-radius: 4px; flex: none;
    }
    .pp-sec p { font-size: 14px; line-height: 1.75; color: var(--pp-text-soft); margin-bottom: 8px; }
    .pp-sec ul { padding-left: 20px; margin: 4px 0 8px; }
    .pp-sec li { font-size: 14px; line-height: 1.8; color: var(--pp-text-soft); }
    .pp-sec li strong { color: var(--pp-text); }
    .pp-sec p strong { color: var(--pp-text); }
    .pp-sec a { color: var(--pp-biru); font-weight: 700; text-decoration: none; }
    .pp-sec a:hover { text-decoration: underline; }

    .pp-table-wrap { border: 1px solid var(--pp-garis); border-radius: 12px; overflow-x: auto; }
    .pp-table-wrap table { width: 100%; border-collapse: collapse; min-width: 480px; }
    .pp-table-wrap th {
      background: var(--pp-biru-soft); color: var(--pp-biru-dark);
      font-size: 13px; font-weight: 800; text-align: left; padding: 10px 14px;
    }
    .pp-table-wrap td {
      font-size: 13.5px; color: var(--pp-text-soft);
      padding: 10px 14px; border-top: 1px solid var(--pp-garis); line-height: 1.6;
    }

    /* ===== FOOTER ===== */
    .pp-footer { max-width: 760px; margin: 22px auto 0; text-align: center; }
    .pp-footer-nav {
      display: flex; flex-wrap: wrap; justify-content: center;
      gap: 6px 18px; margin-bottom: 10px;
    }
    .pp-footer-nav a { font-size: 13.5px; font-weight: 700; color: var(--pp-biru); text-decoration: none; }
    .pp-footer-nav a:hover { text-decoration: underline; }
    .pp-footer small { font-size: 12px; color: var(--pp-text-soft); opacity: .8; }

    @media (max-width: 640px) {
      .pp-header { padding: 22px 16px 44px; border-radius: 0 0 22px 22px; }
      .pp-header h1 { font-size: 22px; }
      .pp-card { margin: -14px 12px 0; padding: 22px 18px 24px; border-radius: 16px; }
    }
  </style>
</head>
<body>
  <div class="pp-header">
    <div class="pp-brand">
      <img src="<?= BASE_ASSET; ?>img/icon-wide.png" alt="Logo JACOS">
      <div class="pp-brand-name">JACOS<small>Jakarta Cosmopolite Islamic School</small></div>
    </div>
    <h1>Kebijakan Privasi</h1>
    <p>Kami menghargai privasi setiap pengguna layanan digital JACOS. Halaman ini menjelaskan data apa yang kami kumpulkan, bagaimana kami menggunakannya, serta hak-hak Anda.</p>
    <span class="pp-chip">Berlaku untuk Semua Pengguna</span>
  </div>

  <div class="pp-card">
    <div class="pp-sec">
      <h2>1. Siapa Kami</h2>
      <p>JACOS (Jakarta Cosmopolite Islamic School) adalah lembaga pendidikan Islam yang menyelenggarakan layanan digital resmi, meliputi website sekolah, sistem administrasi akademik, aplikasi mobile untuk siswa dan orang tua, serta portal penerimaan murid baru dan karier.</p>
      <p>Kebijakan ini berlaku untuk seluruh pengguna layanan tersebut, termasuk calon siswa, siswa aktif, orang tua/wali, guru dan staf, pelamar kerja, serta pengunjung website.</p>
      <p>Jika ada pertanyaan mengenai kebijakan ini, silakan hubungi kami melalui kontak pada bagian akhir halaman ini.</p>
    </div>

    <div class="pp-sec">
      <h2>2. Data yang Kami Kumpulkan</h2>
      <p>Tergantung layanan yang Anda gunakan, kami dapat mengumpulkan data berikut:</p>
      <div class="pp-table-wrap">
        <table>
          <tr><th style="width:32%">Jenis Data</th><th>Keterangan</th></tr>
          <tr><td><strong>Data Akun</strong></td><td>Nama lengkap, email, nomor telepon, peran/relasi (siswa, orang tua, guru, pelamar), serta kata sandi yang disimpan dalam bentuk ter-hash.</td></tr>
          <tr><td><strong>Data Akademik &amp; Administrasi</strong></td><td>Data presensi, penilaian, data pendaftaran murid baru (PSB), dokumen persyaratan, dan data pembayaran SPP/tagihan.</td></tr>
          <tr><td><strong>Data Rekrutmen/Karier</strong></td><td>Data pelamar (pendidikan, riwayat kerja) dan dokumen lamaran yang Anda unggah.</td></tr>
          <tr><td><strong>Token Perangkat</strong></td><td>Token notifikasi (push) agar aplikasi dapat mengirimkan pengumuman dan informasi penting.</td></tr>
          <tr><td><strong>Foto Profil</strong></td><td>Foto yang Anda unggah untuk ditampilkan pada profil akun.</td></tr>
          <tr><td><strong>Log Aplikasi</strong></td><td>Waktu akses, alamat IP, dan aktivitas teknis lain untuk keamanan serta audit layanan.</td></tr>
        </table>
      </div>
    </div>

    <div class="pp-sec">
      <h2>3. Tujuan Penggunaan Data</h2>
      <ul>
        <li>Memproses pendaftaran murid baru, administrasi sekolah, dan seleksi karier.</li>
        <li>Komunikasi terkait status pendaftaran, pengumuman akademik, tagihan/pembayaran, dan layanan akun.</li>
        <li>Mengirimkan notifikasi penting melalui aplikasi (presensi, pengumuman, informasi sekolah).</li>
        <li>Keamanan sistem: pencegahan penyalahgunaan (mis. pembatasan percobaan pendaftaran/login) dan audit.</li>
        <li>Peningkatan kualitas layanan berdasarkan data agregat.</li>
      </ul>
      <p>Kami <strong>tidak</strong> menjual atau membagikan data pribadi Anda untuk tujuan iklan atau komersial.</p>
    </div>

    <div class="pp-sec">
      <h2>4. Berbagi Data dengan Pihak Ketiga</h2>
      <p>Dalam batas tertentu, data dapat dibagikan kepada penyedia layanan berikut, hanya sepanjang diperlukan untuk menjalankan layanan:</p>
      <ul>
        <li><strong>Microsoft Entra ID</strong> — penyediaan dan pengelolaan akun email Microsoft Office bagi warga sekolah.</li>
        <li><strong>Firebase Cloud Messaging</strong> — pengiriman notifikasi aplikasi mobile.</li>
        <li><strong>Bank BNI</strong> — pemrosesan pembayaran virtual account untuk SPP dan tagihan administrasi.</li>
        <li><strong>Instansi pemerintah/otoritas</strong> — apabila diwajibkan oleh peraturan perundang-undangan.</li>
      </ul>
      <p>Pihak ketiga tersebut terikat ketentuan perlindungan data masing-masing dan hanya memproses data sesuai fungsinya.</p>
    </div>

    <div class="pp-sec">
      <h2>5. Penyimpanan Data</h2>
      <p>Data disimpan pada server yang dikelola sekolah dan dijaga dengan pembatasan hak akses: setiap data hanya dapat diakses oleh pemilik akun serta petugas yang berwenang sesuai kebutuhan pekerjaannya.</p>
      <p>Data disimpan selama diperlukan untuk tujuan layanan, atau sesuai ketentuan hukum dan regulasi pendidikan yang berlaku. Log keamanan dibersihkan secara berkala. Bila akun dinonaktifkan atau dihapus, data terkait dianonimkan atau dihapus dalam batas waktu yang wajar, kecuali yang wajib disimpan oleh regulasi.</p>
    </div>

    <div class="pp-sec">
      <h2>6. Hak Pengguna</h2>
      <ul>
        <li>Mengakses dan memperbaiki data pribadi Anda melalui profil akun atau dengan menghubungi kami.</li>
        <li>Menghapus akun: pengguna aplikasi dapat menghapus akun melalui menu yang tersedia di aplikasi, atau melalui kontak pada bagian akhir halaman ini.</li>
        <li>Mencabut persetujuan atas pemrosesan data yang bersifat opsional.</li>
        <li>Mengajukan keberatan atau pertanyaan mengenai pemrosesan data Anda.</li>
      </ul>
    </div>

    <div class="pp-sec">
      <h2>7. Penghapusan Data</h2>
      <p>Permintaan penghapusan data dapat disampaikan melalui email pada bagian Kontak. Setelah permintaan diterima dan diverifikasi, data pribadi akan dihapus atau dianonimkan, dengan pengecualian data yang wajib disimpan berdasarkan regulasi pendidikan dan perpajakan yang berlaku.</p>
    </div>

    <div class="pp-sec">
      <h2>8. Privasi Anak</h2>
      <p>Data pribadi siswa di bawah umur (di bawah 18 tahun) diproses berdasarkan persetujuan dan atas nama orang tua/wali. Sekolah menjamin bahwa pemrosesan data siswa dilakukan semata-mata untuk kepentingan proses pendidikan dan tidak digunakan untuk tujuan komersial.</p>
    </div>

    <div class="pp-sec">
      <h2>9. Keamanan</h2>
      <p>Kami menerapkan langkah-langkah keamanan teknis dan organisasi, antara lain: kata sandi disimpan terenkripsi (hash), komunikasi melalui koneksi terenkripsi (HTTPS), dokumen yang diunggah dapat diakses hanya oleh pemilik akun dan petugas berwenang, serta pembatasan percobaan login/pendaftaran untuk mencegah penyalahgunaan.</p>
    </div>

    <div class="pp-sec">
      <h2>10. Perubahan Kebijakan</h2>
      <p>Kebijakan ini dapat diperbarui dari waktu ke waktu mengikuti perkembangan layanan dan regulasi. Perubahan yang bersifat material akan diinformasikan melalui aplikasi atau kanal resmi sekolah. Tanggal pembaruan terakhir selalu tercantum pada bagian atas halaman ini.</p>
    </div>

    <div class="pp-sec">
      <h2>11. Kontak</h2>
      <p>Jika Anda memiliki pertanyaan, permintaan, atau keluhan terkait data pribadi Anda, silakan hubungi:</p>
      <ul>
        <li><strong>Lembaga:</strong> Jakarta Cosmopolite Islamic School (JACOS)</li>
        <li><strong>Alamat:</strong> Jl. Swadaya Raya No.2, RT.8/RW.1, Duren Sawit, Jakarta Timur, DKI Jakarta 13440</li>
        <li><strong>Telepon:</strong> +62 821-4000-0477 / +62 813-7000-244</li>
        <li><strong>Email:</strong> <a href="mailto:admission@jacos.id">admission@jacos.id</a></li>
        <li><strong>Website:</strong> <a href="https://jacos.sch.id" rel="noopener" target="_blank">jacos.sch.id</a></li>
      </ul>
    </div>
  </div>

  <div class="pp-footer">
    <div class="pp-footer-nav">
      <a href="<?= site_url('privacy_policy'); ?>">Kebijakan Privasi</a>
      <a href="<?= site_url('form-kendala-jacos-hub'); ?>">Form Kendala</a>
      <a href="https://jacos.sch.id" rel="noopener" target="_blank">Website Sekolah</a>
    </div>
    <small>© <?php echo date('Y'); ?> Jakarta Cosmopolite Islamic School (JACOS). Seluruh hak cipta dilindungi.</small>
  </div>
</body>
</html>
