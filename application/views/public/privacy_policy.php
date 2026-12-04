<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title) ?> — Jakos</title>
  <link rel="stylesheet" href="<?= BASE_ASSET; ?>css/labs-ui/labs-ui.min.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      background: var(--labs-bg-page, #FAFAF9);
      color: var(--labs-text, #1C1917);
      min-height: 100vh;
      padding: 24px 16px 48px;
    }
    .pp-wrap { max-width: 800px; margin: 0 auto; }
    .pp-header {
      background: linear-gradient(135deg, var(--labs-primary, #C2410C) 0%, var(--labs-primary-dark, #9A3412) 100%);
      border-radius: var(--labs-radius-lg, 14px);
      padding: 28px 30px;
      color: #fff;
      margin-bottom: 20px;
    }
    .pp-header h1 { font-size: 24px; font-weight: 700; margin: 0 0 6px; }
    .pp-header p  { font-size: 13px; opacity: .9; margin: 0; }
    .pp-card { margin-bottom: 16px; }
    .pp-card h2 {
      font-size: 16px; font-weight: 700;
      color: var(--labs-primary, #C2410C);
      margin-bottom: 8px;
    }
    .pp-card p, .pp-card li { font-size: 14px; line-height: 1.7; color: var(--labs-text-muted, #57534E); }
    .pp-card ul { padding-left: 20px; margin-top: 6px; }
    .pp-footer { text-align: center; font-size: 12px; color: var(--labs-text-light, #A8A29E); margin-top: 24px; }
  </style>
</head>
<body>
  <div class="pp-wrap">
    <div class="pp-header">
      <h1>Kebijakan Privasi</h1>
      <p>Jakarta Cosmopolite Islamic School (Jacos) — terakhir diperbarui: 4 Desember 2026</p>
    </div>

    <div class="labs-card pp-card">
      <div class="labs-card__body">
        <h2>1. Data yang Kami Kumpulkan</h2>
        <p>Tergantung layanan yang Anda gunakan (website sekolah, aplikasi mobile, dan pendaftaran karier/penerimaan), kami dapat mengumpulkan:</p>
        <ul>
          <li><strong>Akun &amp; identitas:</strong> nama lengkap, alamat email, nomor telepon, dan kata sandi (disimpan dalam bentuk ter-hash, tidak pernah sebagai teks biasa).</li>
          <li><strong>Pendaftaran sekolah (PSB):</strong> data siswa dan orang tua/wali, dokumen persyaratan, dan data pembayaran yang relevan.</li>
          <li><strong>Rekrutmen/karier:</strong> data pelamar (pendidikan, riwayat kerja) dan dokumen lamaran yang Anda unggah.</li>
          <li><strong>Aktivitas aplikasi:</strong> presensi, aktivitas akademik, dan log teknis (waktu akses, alamat IP) untuk keamanan layanan.</li>
        </ul>
      </div>
    </div>

    <div class="labs-card pp-card">
      <div class="labs-card__body">
        <h2>2. Penggunaan Data</h2>
        <ul>
          <li>Memproses pendaftaran, seleksi, dan administrasi layanan sekolah/karier.</li>
          <li>Komunikasi terkait status pendaftaran, pengumuman, dan layanan akun.</li>
          <li>Keamanan sistem: pencegahan penyalahgunaan (mis. pembatasan percobaan pendaftaran/login) dan audit.</li>
          <li>Peningkatan kualitas layanan berdasarkan data agregat.</li>
        </ul>
        <p>Kami <strong>tidak</strong> menjual atau membagikan data pribadi kepada pihak ketiga untuk tujuan iklan/komersial.</p>
      </div>
    </div>

    <div class="labs-card pp-card">
      <div class="labs-card__body">
        <h2>3. Penyimpanan &amp; Keamanan</h2>
        <p>Data disimpan di server yang dikelola sekolah dengan akses terbatas pada personel yang berkepentingan. Kata sandi disimpan terenkripsi, komunikasi menggunakan koneksi terenkripsi (HTTPS), dan dokumen yang diunggah hanya dapat diakses oleh pemilik akun serta petugas yang berwenang.</p>
      </div>
    </div>

    <div class="labs-card pp-card">
      <div class="labs-card__body">
        <h2>4. Retensi Data</h2>
        <p>Data disimpan selama diperlukan untuk tujuan layanan atau sesuai ketentuan hukum dan regulasi pendidikan yang berlaku. Log keamanan dibersihkan secara berkala. Bila akun dinonaktifkan/dihapus, data terkait dianonimkan atau dihapus dalam batas waktu yang wajar, kecuali yang wajib disimpan oleh regulasi.</p>
      </div>
    </div>

    <div class="labs-card pp-card">
      <div class="labs-card__body">
        <h2>5. Hak Anda</h2>
        <ul>
          <li>Mengakses dan memperbaiki data pribadi Anda melalui profil akun atau menghubungi kami.</li>
          <li>Menghapus akun: pengguna aplikasi dapat menghapus akun melalui menu yang tersedia di aplikasi, atau menghubungi kontak di bawah.</li>
          <li>Mencabut persetujuan pemrosesan data yang bersifat opsional.</li>
        </ul>
      </div>
    </div>

    <div class="labs-card pp-card">
      <div class="labs-card__body">
        <h2>6. Kontak</h2>
        <p>Pertanyaan atau permintaan terkait data pribadi dapat dikirim ke <strong>info@jacos.sch.id</strong>.</p>
      </div>
    </div>

    <p class="pp-footer">© <?php echo date('Y'); ?> Jakarta Cosmopolite Islamic School (Jacos)</p>
  </div>
</body>
</html>
