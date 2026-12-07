<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Kendala JACOS Hub | JACOS</title>
<meta name="description" content="Form laporan kendala layanan digital JACOS. Kirim laporan, tim IT akan tindak lanjut.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_ASSET; ?>css/form-kendala-jacos.css">
</head>
<body>
<div class="fka-root">

  <header class="fka-header">
    <div class="fka-header__inner">
      <div class="fka-brand">
        <img class="fka-brand__logo" src="<?= BASE_ASSET; ?>img/icon-wide.png" alt="Logo JACOS">
        <div>
          <div class="fka-brand__name">JACOS</div>
          <div class="fka-brand__tag">Jakarta Cosmopolite Islamic School</div>
        </div>
      </div>
      <h1 class="fka-title">Form Kendala</h1>
      <p class="fka-lead">
        Ada kendala saat memakai layanan digital JACOS (app mobile, website, portal pendaftaran/karier)? Sampaikan di sini. Tim IT kami akan
        menindaklanjuti laporan Anda.
      </p>
      <span class="fka-chip">Gratis &amp; Tanpa Login</span>
    </div>
  </header>

  <main class="fka-card">

    <div class="fka-alert fka-alert--error" id="fka-alert-error">
      <span id="fka-alert-error-msg">Terjadi kesalahan. Silakan coba lagi.</span>
    </div>
    <div class="fka-alert fka-alert--success" id="fka-alert-success">
      <span id="fka-alert-success-msg">Laporan Anda terkirim.</span>
    </div>

    <form id="fka-form" action="<?= base_url('form-kendala-jacos-hub/submit'); ?>" method="post" enctype="multipart/form-data" novalidate>

      <div class="fka-grid">
        <div class="fka-field">
          <label class="fka-label" for="fka-nama">Nama <span class="fka-req">*</span></label>
          <input type="text" class="fka-input" id="fka-nama" name="nama" maxlength="100" placeholder="Nama lengkap Anda" required>
          <div class="fka-error" data-error-for="nama"></div>
        </div>

        <div class="fka-field">
          <label class="fka-label" for="fka-peran">Peran <span class="fka-req">*</span></label>
          <select class="fka-select" id="fka-peran" name="peran" required>
            <option value="">— Pilih peran —</option>
<?php foreach ($peran_list as $peran): ?>
            <option value="<?= htmlspecialchars($peran, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($peran, ENT_QUOTES, 'UTF-8'); ?></option>
<?php endforeach; ?>
          </select>
          <div class="fka-error" data-error-for="peran"></div>
        </div>

        <div class="fka-field">
          <label class="fka-label" for="fka-email">Email</label>
          <input type="email" class="fka-input" id="fka-email" name="email" maxlength="150" placeholder="email@sekolah.sch.id">
          <div class="fka-hint">Isi email atau nomor HP (minimal salah satu).</div>
          <div class="fka-error" data-error-for="email"></div>
        </div>

        <div class="fka-field">
          <label class="fka-label" for="fka-no-hp">Nomor HP</label>
          <input type="text" class="fka-input" id="fka-no-hp" name="no_hp" maxlength="30" placeholder="08xxxxxxxxxx">
          <div class="fka-error" data-error-for="kontak"></div>
        </div>

        <div class="fka-field fka-field--full">
          <label class="fka-label" for="fka-jenis">Jenis Kendala <span class="fka-req">*</span></label>
          <select class="fka-select" id="fka-jenis" name="jenis_kendala" required>
            <option value="">— Pilih jenis kendala —</option>
<?php foreach ($jenis_list as $jenis): ?>
            <option value="<?= htmlspecialchars($jenis, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($jenis, ENT_QUOTES, 'UTF-8'); ?></option>
<?php endforeach; ?>
          </select>
          <div class="fka-error" data-error-for="jenis_kendala"></div>
        </div>

        <div class="fka-field">
          <label class="fka-label" for="fka-modul">Modul / Fitur</label>
          <input type="text" class="fka-input" id="fka-modul" name="modul" maxlength="100" placeholder="Contoh: Presensi, Rapor, SPP">
          <div class="fka-hint">Opsional — fitur yang bermasalah.</div>
          <div class="fka-error" data-error-for="modul"></div>
        </div>

        <div class="fka-field">
          <label class="fka-label" for="fka-versi">Versi Aplikasi</label>
          <input type="text" class="fka-input" id="fka-versi" name="versi_app" maxlength="30" placeholder="Contoh: 1.4.2">
          <div class="fka-hint">Opsional — bisa dilihat di menu aplikasi.</div>
          <div class="fka-error" data-error-for="versi_app"></div>
        </div>

        <div class="fka-field fka-field--full">
          <label class="fka-label" for="fka-deskripsi">Deskripsi Kendala <span class="fka-req">*</span></label>
          <textarea class="fka-textarea" id="fka-deskripsi" name="deskripsi" rows="6" maxlength="2000"
                    placeholder="Ceritakan kendalanya sedetail mungkin: apa yang terjadi, kapan, dan pesan galat yang muncul." required></textarea>
          <div class="fka-hint">Minimal 10 karakter, maksimal 2000 karakter. <span id="fka-count">0</span>/2000</div>
          <div class="fka-error" data-error-for="deskripsi"></div>
        </div>

        <div class="fka-field fka-field--full">
          <label class="fka-label" for="fka-screenshot">Screenshot</label>
          <input type="file" class="fka-file" id="fka-screenshot" name="screenshot" accept="image/*">
          <div class="fka-hint">Opsional — maksimal 2 MB (JPG, PNG, WEBP).</div>
          <div class="fka-error" data-error-for="screenshot"></div>
        </div>
      </div>

      <div class="fka-actions">
        <button type="submit" class="fka-btn fka-btn--primary" id="fka-submit">Kirim Laporan</button>
        <a href="<?= site_url('privacy_policy'); ?>" class="fka-btn fka-btn--ghost">Lihat Kebijakan Privasi</a>
      </div>
    </form>

  </main>

  <footer class="fka-footer">
    <div class="fka-footer__nav">
      <a href="<?= site_url('privacy_policy'); ?>">Kebijakan Privasi</a>
      <a href="https://jacos.sch.id" target="_blank" rel="noopener">Website Sekolah</a>
    </div>
    © <?= date('Y'); ?> Jakarta Cosmopolite Islamic School (JACOS).
  </footer>

</div>

<script>
(function () {
    var form = document.getElementById('fka-form');
    var alertError = document.getElementById('fka-alert-error');
    var alertErrorMsg = document.getElementById('fka-alert-error-msg');
    var alertSuccess = document.getElementById('fka-alert-success');
    var alertSuccessMsg = document.getElementById('fka-alert-success-msg');
    var btn = document.getElementById('fka-submit');
    var deskripsi = document.getElementById('fka-deskripsi');
    var counter = document.getElementById('fka-count');

    function clearErrors() {
        var nodes = form.querySelectorAll('.fka-error');
        for (var i = 0; i < nodes.length; i++) {
            nodes[i].textContent = '';
            nodes[i].classList.remove('is-visible');
        }
        var fields = form.querySelectorAll('.is-error');
        for (var j = 0; j < fields.length; j++) {
            fields[j].classList.remove('is-error');
        }
    }

    function showError(key, message) {
        var node = form.querySelector('[data-error-for="' + key + '"]');
        if (node) {
            node.textContent = message;
            node.classList.add('is-visible');
        }
    }

    function setErrorClass(name, on) {
        var el = form.querySelector('[name="' + name + '"]');
        if (el) {
            if (on) { el.classList.add('is-error'); } else { el.classList.remove('is-error'); }
        }
    }

    function hideAlerts() {
        alertError.classList.remove('is-visible');
        alertSuccess.classList.remove('is-visible');
    }

    function updateCount() {
        counter.textContent = String(deskripsi.value.length);
    }

    deskripsi.addEventListener('input', updateCount);
    updateCount();

    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        clearErrors();
        hideAlerts();

        var fd = new FormData(form);
        var xhr = new XMLHttpRequest();
        xhr.open('POST', form.getAttribute('action'), true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        btn.disabled = true;
        btn.textContent = 'Mengirim...';

        xhr.onload = function () {
            btn.disabled = false;
            btn.textContent = 'Kirim Laporan';

            var res = null;
            try { res = JSON.parse(xhr.responseText); } catch (e) { res = null; }

            if (!res) {
                alertErrorMsg.textContent = 'Terjadi kesalahan pada server. Silakan coba lagi.';
                alertError.classList.add('is-visible');
                return;
            }

            if (res.status === 1) {
                alertSuccessMsg.textContent = res.message;
                alertSuccess.classList.add('is-visible');
                form.reset();
                updateCount();
                window.scrollTo(0, 0);
                return;
            }

            var errors = res.errors || {};
            for (var key in errors) {
                if (Object.prototype.hasOwnProperty.call(errors, key)) {
                    showError(key, errors[key]);
                    if (key !== 'kontak') { setErrorClass(key, true); }
                }
            }
            if (key === 'kontak') { setErrorClass('no_hp', true); setErrorClass('email', true); }

            alertErrorMsg.textContent = res.message || 'Periksa kembali isian Anda.';
            alertError.classList.add('is-visible');
            window.scrollTo(0, 0);
        };

        xhr.onerror = function () {
            btn.disabled = false;
            btn.textContent = 'Kirim Laporan';
            alertErrorMsg.textContent = 'Gagal terhubung ke server. Periksa koneksi internet Anda.';
            alertError.classList.add('is-visible');
        };

        xhr.send(fd);
    });
})();
</script>
</body>
</html>
