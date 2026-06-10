// =============================================
// FILE: js/script.js
// Validasi, Modal konfirmasi, Live search
// =============================================

/* ─── MODAL KONFIRMASI HAPUS ─────────────── */
function konfirmasiHapus(id, nama) {
  document.getElementById('modalNama').textContent    = nama;
  document.getElementById('btnHapusKonfirm').href     = 'hapus.php?id=' + id;
  document.getElementById('modalHapus').style.display = 'flex';
}

function tutupModal() {
  document.getElementById('modalHapus').style.display = 'none';
}

// Tutup modal jika klik di luar kotak
document.addEventListener('click', function (e) {
  var modal = document.getElementById('modalHapus');
  if (modal && e.target === modal) tutupModal();
});

// Tutup modal dengan tombol Escape
document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') tutupModal();
});

/* ─── LIVE SEARCH / FILTER TABEL ────────── */
function filterTabel() {
  var kata  = document.getElementById('searchInput').value.toLowerCase();
  var baris = document.querySelectorAll('#tablePenyewaan tbody tr');

  baris.forEach(function (tr) {
    var teks = tr.textContent.toLowerCase();
    tr.style.display = teks.includes(kata) ? '' : 'none';
  });
}

/* ─── VALIDASI FORM (tambah & edit) ─────── */
(function () {
  var form = document.getElementById('formTambah') || document.getElementById('formEdit');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    var nama    = document.getElementById('nama_penyewa');
    var alat    = document.getElementById('alat');
    var pinjam  = document.getElementById('tgl_pinjam');
    var kembali = document.getElementById('tgl_kembali');

    clearErrors();
    var ok = true;

    if (!nama.value.trim()) {
      showError(nama, 'Nama penyewa tidak boleh kosong!');
      ok = false;
    }
    if (!alat.value.trim()) {
      showError(alat, 'Alat yang disewa tidak boleh kosong!');
      ok = false;
    }
    if (!pinjam.value) {
      showError(pinjam, 'Tanggal pinjam harus diisi!');
      ok = false;
    }
    if (!kembali.value) {
      showError(kembali, 'Tanggal kembali harus diisi!');
      ok = false;
    }
    if (pinjam.value && kembali.value && kembali.value < pinjam.value) {
      showError(kembali, 'Tanggal kembali tidak boleh sebelum tanggal pinjam!');
      ok = false;
    }

    if (!ok) e.preventDefault();
  });

  function showError(input, pesan) {
    input.classList.add('input-error');
    var hint = input.nextElementSibling;
    if (hint && hint.classList.contains('field-hint')) {
      hint.textContent = '⚠ ' + pesan;
      hint.style.color = '#ff453a';
    } else {
      var span = document.createElement('span');
      span.className   = 'field-hint';
      span.style.color = '#ff453a';
      span.textContent = '⚠ ' + pesan;
      input.insertAdjacentElement('afterend', span);
    }
    input.focus();
  }

  function clearErrors() {
    form.querySelectorAll('.input-error').forEach(function (el) {
      el.classList.remove('input-error');
    });
    form.querySelectorAll('.field-hint').forEach(function (el) {
      el.style.color = '';
      // Kembalikan teks hint asal jika ada
      if (el.textContent.startsWith('⚠')) el.textContent = '';
    });
  }

  // Real-time: hilangkan error saat user mengetik
  ['nama_penyewa','alat','tgl_pinjam','tgl_kembali'].forEach(function (id) {
    var el = document.getElementById(id);
    if (el) {
      el.addEventListener('input', function () {
        el.classList.remove('input-error');
      });
    }
  });
})();

/* ─── AUTO-HIDE NOTIFIKASI ───────────────── */
(function () {
  var notif = document.getElementById('notifBox');
  if (notif) {
    setTimeout(function () {
      notif.style.transition = 'opacity .5s';
      notif.style.opacity    = '0';
      setTimeout(function () { notif.remove(); }, 500);
    }, 4000);
  }
})();
