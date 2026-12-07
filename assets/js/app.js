(function () {
  'use strict';

  function formatRupiah(angka) {
    return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
  }

  // Mobile admin sidebar drawer
  var menuBtn = document.getElementById('menu-toggle');
  var sidebar = document.getElementById('app-sidebar');
  var backdrop = document.getElementById('sidebar-backdrop');

  function closeSidebar() {
    if (!sidebar || !backdrop || !menuBtn) return;
    sidebar.classList.remove('is-open');
    backdrop.classList.remove('is-open');
    menuBtn.setAttribute('aria-expanded', 'false');
  }

  function toggleSidebar() {
    if (!sidebar || !backdrop || !menuBtn) return;
    var isOpen = sidebar.classList.toggle('is-open');
    backdrop.classList.toggle('is-open', isOpen);
    menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  }

  if (menuBtn) menuBtn.addEventListener('click', toggleSidebar);
  if (backdrop) backdrop.addEventListener('click', closeSidebar);

  // Mobile public topbar menu
  var pubMenuBtn = document.getElementById('public-menu-toggle');
  var pubNav = document.getElementById('public-nav');

  function closePublicNav() {
    if (!pubMenuBtn || !pubNav) return;
    pubNav.classList.remove('is-open');
    pubMenuBtn.setAttribute('aria-expanded', 'false');
  }

  if (pubMenuBtn && pubNav) {
    pubMenuBtn.addEventListener('click', function () {
      var isOpen = pubNav.classList.toggle('is-open');
      pubMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }

  // Generic modal open/close helper
  var lastGenericTrigger = null;

  function openModalById(modalId, triggerEl) {
    var modal = document.getElementById(modalId);
    if (!modal) return;
    lastGenericTrigger = triggerEl || null;
    modal.hidden = false;
    var firstField = modal.querySelector('input:not([type="hidden"]), select, textarea, button');
    if (firstField && typeof firstField.focus === 'function') {
      firstField.focus();
    }
  }

  function closeModalById(modalId) {
    var modal = document.getElementById(modalId);
    if (!modal || modal.hidden) return;
    modal.hidden = true;
    if (lastGenericTrigger && typeof lastGenericTrigger.focus === 'function') {
      lastGenericTrigger.focus();
      lastGenericTrigger = null;
    }
  }

  document.querySelectorAll('[data-open-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openModalById(btn.getAttribute('data-open-modal'), btn);
    });
  });

  document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      closeModalById(btn.getAttribute('data-close-modal'));
    });
  });

  document.querySelectorAll('.modal-backdrop').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      if (ev.target === el && el.id) {
        if (el.id === 'return-modal') {
          closeReturnModal();
        } else {
          closeModalById(el.id);
        }
      }
    });
  });

  // Admin rental estimator inside #sewa-modal
  var selectBaju = document.getElementById('baju_id');
  var inputJumlah = document.getElementById('jumlah_sewa');
  var inputTglSewa = document.getElementById('tgl_sewa');
  var inputTglKembali = document.getElementById('tgl_rencana_kembali');
  var estDurasi = document.getElementById('est-durasi');
  var estTarif = document.getElementById('est-tarif');
  var estTotal = document.getElementById('est-total');
  var estStokHint = document.getElementById('est-stok-hint');

  function updateEstimasiSewa() {
    if (!selectBaju || !estTotal) return;
    var opt = selectBaju.options[selectBaju.selectedIndex];
    var harga = opt ? Number(opt.getAttribute('data-harga') || 0) : 0;
    var stok = opt ? Number(opt.getAttribute('data-stok') || 0) : 0;
    var jumlah = Math.max(1, Number(inputJumlah ? inputJumlah.value : 1));

    if (inputJumlah && stok > 0) inputJumlah.max = String(stok);
    if (estStokHint) {
      estStokHint.textContent = stok > 0
        ? 'Tersedia ' + stok + ' unit untuk baju ini.'
        : 'Pilih baju adat untuk melihat stok dan tarif.';
    }

    var hari = 1;
    if (inputTglSewa && inputTglKembali && inputTglSewa.value && inputTglKembali.value) {
      var d1 = new Date(inputTglSewa.value + 'T00:00:00');
      var d2 = new Date(inputTglKembali.value + 'T00:00:00');
      var diff = Math.floor((d2 - d1) / 86400000);
      hari = diff > 0 ? diff : 1;
    }

    if (estDurasi) estDurasi.textContent = hari + ' hari x ' + jumlah + ' unit';
    if (estTarif) estTarif.textContent = formatRupiah(harga) + ' / hari';
    estTotal.textContent = formatRupiah(harga * hari * jumlah);
  }

  if (selectBaju) {
    selectBaju.addEventListener('change', updateEstimasiSewa);
    if (inputJumlah) inputJumlah.addEventListener('input', updateEstimasiSewa);
    if (inputTglSewa) inputTglSewa.addEventListener('change', updateEstimasiSewa);
    if (inputTglKembali) inputTglKembali.addEventListener('change', updateEstimasiSewa);
    updateEstimasiSewa();
  }

  // Customer order modal & live estimator on Beranda
  var ordBajuId = document.getElementById('ord-baju-id');
  var ordBajuNama = document.getElementById('ord-baju-nama');
  var ordBajuDaerah = document.getElementById('ord-baju-daerah');
  var ordJumlah = document.getElementById('ord-jumlah');
  var ordTglSewa = document.getElementById('ord-tgl-sewa');
  var ordTglKembali = document.getElementById('ord-tgl-kembali');
  var ordStokHint = document.getElementById('ord-stok-hint');
  var ordEstDurasi = document.getElementById('ord-est-durasi');
  var ordEstTarif = document.getElementById('ord-est-tarif');
  var ordEstTotal = document.getElementById('ord-est-total');

  function updateCustomerEstimasi() {
    if (!ordBajuId || !ordEstTotal) return;
    var harga = Number(ordBajuId.getAttribute('data-harga') || 0);
    var stok = Number(ordBajuId.getAttribute('data-stok') || 1);
    var jumlah = Math.max(1, Number(ordJumlah ? ordJumlah.value : 1));
    if (ordJumlah && stok > 0) ordJumlah.max = String(stok);
    if (ordStokHint) ordStokHint.textContent = 'Tersedia ' + stok + ' unit.';

    var hari = 1;
    if (ordTglSewa && ordTglKembali && ordTglSewa.value && ordTglKembali.value) {
      var d1 = new Date(ordTglSewa.value + 'T00:00:00');
      var d2 = new Date(ordTglKembali.value + 'T00:00:00');
      var diff = Math.floor((d2 - d1) / 86400000);
      hari = diff > 0 ? diff : 1;
    }

    if (ordEstDurasi) ordEstDurasi.textContent = hari + ' hari x ' + jumlah + ' unit';
    if (ordEstTarif) ordEstTarif.textContent = formatRupiah(harga) + ' / hari';
    ordEstTotal.textContent = formatRupiah(harga * hari * jumlah);
  }

  document.querySelectorAll('[data-open-customer-order]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!ordBajuId) return;
      ordBajuId.value = btn.getAttribute('data-id') || '';
      ordBajuId.setAttribute('data-harga', btn.getAttribute('data-harga') || '0');
      ordBajuId.setAttribute('data-stok', btn.getAttribute('data-stok') || '1');
      if (ordBajuNama) ordBajuNama.textContent = btn.getAttribute('data-nama') || '';
      if (ordBajuDaerah) ordBajuDaerah.textContent = btn.getAttribute('data-daerah') || '';
      if (ordJumlah) ordJumlah.value = '1';
      updateCustomerEstimasi();
      openModalById('customer-order-modal', btn);
    });
  });

  if (ordBajuId) {
    if (ordJumlah) ordJumlah.addEventListener('input', updateCustomerEstimasi);
    if (ordTglSewa) ordTglSewa.addEventListener('change', updateCustomerEstimasi);
    if (ordTglKembali) ordTglKembali.addEventListener('change', updateCustomerEstimasi);
    updateCustomerEstimasi();
  }

  // Admin return modal with live late-fee calculator
  var modalBackdrop = document.getElementById('return-modal');
  var modalCloseBtn = document.getElementById('modal-close-btn');
  var modalCancelBtn = document.getElementById('modal-cancel-btn');
  var modalTrxId = document.getElementById('modal-transaksi-id');
  var modalKode = document.getElementById('modal-kode-trx');
  var modalBaju = document.getElementById('modal-nama-baju');
  var modalPenyewa = document.getElementById('modal-nama-penyewa');
  var modalRencana = document.getElementById('modal-tgl-rencana');
  var modalTglAktual = document.getElementById('tgl_kembali_aktual');
  var modalEstTerlambat = document.getElementById('modal-est-terlambat');
  var modalEstDenda = document.getElementById('modal-est-denda');
  var modalEstTotal = document.getElementById('modal-est-total');

  var activeReturnMeta = null;
  var lastTriggerEl = null;

  function updateReturnCalc() {
    if (!activeReturnMeta || !modalTglAktual) return;
    var dBatas = new Date(activeReturnMeta.rencana + 'T00:00:00');
    var dAktual = new Date((modalTglAktual.value || activeReturnMeta.rencana) + 'T00:00:00');
    var telat = Math.floor((dAktual - dBatas) / 86400000);
    if (isNaN(telat) || telat < 0) telat = 0;

    var denda = telat * activeReturnMeta.dendaSatuan * activeReturnMeta.jumlah;
    var totalFinal = activeReturnMeta.biayaSewa + denda;

    if (modalEstTerlambat) {
      modalEstTerlambat.textContent = telat > 0 ? telat + ' hari terlambat' : 'Tepat waktu (0 hari)';
    }
    if (modalEstDenda) modalEstDenda.textContent = formatRupiah(denda);
    if (modalEstTotal) modalEstTotal.textContent = formatRupiah(totalFinal);
  }

  function closeReturnModal() {
    if (!modalBackdrop || modalBackdrop.hidden) return;
    modalBackdrop.hidden = true;
    activeReturnMeta = null;
    if (lastTriggerEl && typeof lastTriggerEl.focus === 'function') {
      lastTriggerEl.focus();
    }
  }

  document.querySelectorAll('[data-open-return]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!modalBackdrop) return;
      lastTriggerEl = btn;
      activeReturnMeta = {
        id: btn.getAttribute('data-id'),
        kode: btn.getAttribute('data-kode'),
        baju: btn.getAttribute('data-baju'),
        penyewa: btn.getAttribute('data-penyewa'),
        rencana: btn.getAttribute('data-rencana'),
        jumlah: Number(btn.getAttribute('data-jumlah') || 1),
        biayaSewa: Number(btn.getAttribute('data-biaya') || 0),
        dendaSatuan: Number(btn.getAttribute('data-denda') || 0)
      };

      if (modalTrxId) modalTrxId.value = activeReturnMeta.id;
      if (modalKode) modalKode.textContent = activeReturnMeta.kode;
      if (modalBaju) modalBaju.textContent = activeReturnMeta.baju;
      if (modalPenyewa) modalPenyewa.textContent = activeReturnMeta.penyewa;
      if (modalRencana) modalRencana.textContent = activeReturnMeta.rencana;

      modalBackdrop.hidden = false;
      updateReturnCalc();
      if (modalTglAktual) modalTglAktual.focus();
    });
  });

  if (modalTglAktual) modalTglAktual.addEventListener('change', updateReturnCalc);
  if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeReturnModal);
  if (modalCancelBtn) modalCancelBtn.addEventListener('click', closeReturnModal);

  // Escape closes active drawer, public nav, or dialog (R-32)
  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape') {
      closeSidebar();
      closePublicNav();
      closeReturnModal();
      ['katalog-modal', 'sewa-modal', 'customer-order-modal'].forEach(closeModalById);
    }
  });

  // Delete / Cancel confirmation & submit loading indicator (R-27)
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      var msg = form.getAttribute('data-confirm');
      if (msg && !window.confirm(msg)) {
        ev.preventDefault();
      }
    });
  });

  document.querySelectorAll('form[data-loading]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.setAttribute('aria-busy', 'true');
        var busyText = btn.getAttribute('data-busy-text') || 'Memproses...';
        btn.textContent = busyText;
      }
    });
  });
})();
