(function () {
  'use strict';

  var ONGKIR_KIRIM = 25000;

  function formatRupiah(angka) {
    return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
  }

  function populateUkuranSelect(selectEl, ukuranStr, hintEl) {
    if (!selectEl) return;
    var raw = String(ukuranStr || '').trim();
    var list = raw
      ? raw.split(/[\/,|]+/).map(function (s) { return s.trim(); }).filter(Boolean)
      : [];
    if (!list.length) list = ['All Size'];

    selectEl.innerHTML = '';
    list.forEach(function (uk) {
      var opt = document.createElement('option');
      opt.value = uk;
      opt.textContent = uk;
      selectEl.appendChild(opt);
    });

    if (hintEl) {
      hintEl.textContent = 'Tersedia ukuran: ' + list.join(', ') + '.';
    }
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

  // Admin rental estimator inside #sewa-modal (with delivery & DP)
  var sewaModal = document.getElementById('sewa-modal');
  var selectBaju = document.getElementById('baju_id');
  var selectUkuranAdm = document.getElementById('ukuran_dipilih');
  var admUkuranHint = document.getElementById('adm-ukuran-hint');
  var inputJumlah = document.getElementById('jumlah_sewa');
  var inputTglSewa = document.getElementById('tgl_sewa');
  var inputTglKembali = document.getElementById('tgl_rencana_kembali');
  var inputNominalDp = document.getElementById('nominal_dp');
  var admAlamat = document.getElementById('alamat_penyewa');
  var admAlamatLabel = document.getElementById('adm-alamat-label');
  var estDurasi = document.getElementById('est-durasi');
  var estOngkir = document.getElementById('est-ongkir');
  var estTotal = document.getElementById('est-total');
  var estDpSisa = document.getElementById('est-dp-sisa');
  var estStokHint = document.getElementById('est-stok-hint');

  function updateEstimasiSewa() {
    if (!selectBaju || !estTotal) return;
    var opt = selectBaju.options[selectBaju.selectedIndex];
    var harga = opt ? Number(opt.getAttribute('data-harga') || 0) : 0;
    var stok = opt ? Number(opt.getAttribute('data-stok') || 0) : 0;
    var ukuranStr = opt ? (opt.getAttribute('data-ukuran') || '') : '';
    var jumlah = Math.max(1, Number(inputJumlah ? inputJumlah.value : 1));

    if (selectUkuranAdm) {
      if (opt && opt.value) {
        var prevVal = selectUkuranAdm.value;
        populateUkuranSelect(selectUkuranAdm, ukuranStr, admUkuranHint);
        if (prevVal && Array.prototype.some.call(selectUkuranAdm.options, function (o) { return o.value === prevVal; })) {
          selectUkuranAdm.value = prevVal;
        }
      } else {
        selectUkuranAdm.innerHTML = '<option value="">Pilih baju terlebih dahulu...</option>';
        if (admUkuranHint) admUkuranHint.textContent = 'Daftar ukuran menyesuaikan baju yang dipilih.';
      }
    }

    if (inputJumlah && stok > 0) inputJumlah.max = String(stok);
    if (estStokHint) {
      estStokHint.textContent = stok > 0
        ? 'Tersedia ' + stok + ' unit (' + formatRupiah(harga) + '/hari).'
        : 'Pilih baju adat untuk melihat stok dan tarif.';
    }

    var hari = 1;
    if (inputTglSewa && inputTglKembali && inputTglSewa.value && inputTglKembali.value) {
      var d1 = new Date(inputTglSewa.value + 'T00:00:00');
      var d2 = new Date(inputTglKembali.value + 'T00:00:00');
      var diff = Math.floor((d2 - d1) / 86400000);
      hari = diff > 0 ? diff : 1;
    }

    var metodeChecked = sewaModal ? sewaModal.querySelector('input[name="metode_pengambilan"]:checked') : null;
    var isDikirim = metodeChecked && metodeChecked.value === 'Dikirim';
    var ongkir = isDikirim ? ONGKIR_KIRIM : 0;

    if (admAlamat) {
      admAlamat.required = Boolean(isDikirim);
    }
    if (admAlamatLabel) {
      admAlamatLabel.textContent = isDikirim ? 'Alamat Pengiriman (Wajib)' : 'Alamat Penyewa (Opsional)';
    }

    var biayaSewa = harga * hari * jumlah;
    var totalTagihan = biayaSewa + ongkir;
    var dpVal = (inputNominalDp && inputNominalDp.value !== '')
      ? Math.min(totalTagihan, Math.max(0, Number(inputNominalDp.value)))
      : Math.round(totalTagihan * 0.5);
    var sisa = Math.max(0, totalTagihan - dpVal);

    if (estDurasi) estDurasi.textContent = hari + ' hari x ' + jumlah + ' unit (' + formatRupiah(biayaSewa) + ')';
    if (estOngkir) estOngkir.textContent = isDikirim ? formatRupiah(ongkir) + ' (Dikirim)' : 'Rp 0 (Ambil di Tempat)';
    estTotal.textContent = formatRupiah(totalTagihan);
    if (estDpSisa) estDpSisa.textContent = 'DP ' + formatRupiah(dpVal) + ' | Sisa ' + formatRupiah(sisa);
  }

  if (selectBaju && sewaModal) {
    selectBaju.addEventListener('change', updateEstimasiSewa);
    if (inputJumlah) inputJumlah.addEventListener('input', updateEstimasiSewa);
    if (inputTglSewa) inputTglSewa.addEventListener('change', updateEstimasiSewa);
    if (inputTglKembali) inputTglKembali.addEventListener('change', updateEstimasiSewa);
    if (inputNominalDp) inputNominalDp.addEventListener('input', updateEstimasiSewa);
    sewaModal.querySelectorAll('input[name="metode_pengambilan"]').forEach(function (r) {
      r.addEventListener('change', updateEstimasiSewa);
    });
    updateEstimasiSewa();
  }

  // Customer order modal & live estimator on Beranda (with delivery & DP 50% / Lunas)
  var ordModal = document.getElementById('customer-order-modal');
  var ordBajuId = document.getElementById('ord-baju-id');
  var ordBajuNama = document.getElementById('ord-baju-nama');
  var ordBajuDaerah = document.getElementById('ord-baju-daerah');
  var ordUkuran = document.getElementById('ord-ukuran');
  var ordUkuranHint = document.getElementById('ord-ukuran-hint');
  var ordJumlah = document.getElementById('ord-jumlah');
  var ordTglSewa = document.getElementById('ord-tgl-sewa');
  var ordTglKembali = document.getElementById('ord-tgl-kembali');
  var ordAlamat = document.getElementById('ord-alamat');
  var ordAlamatLabel = document.getElementById('ord-alamat-label');
  var ordStokHint = document.getElementById('ord-stok-hint');
  var ordEstSewa = document.getElementById('ord-est-sewa');
  var ordEstOngkir = document.getElementById('ord-est-ongkir');
  var ordEstTotal = document.getElementById('ord-est-total');
  var ordEstDpLabel = document.getElementById('ord-est-dp-label');
  var ordEstDp = document.getElementById('ord-est-dp');
  var ordEstSisa = document.getElementById('ord-est-sisa');

  function updateCustomerEstimasi() {
    if (!ordBajuId || !ordEstTotal || !ordModal) return;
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

    var metodeEl = ordModal.querySelector('input[name="metode_pengambilan"]:checked');
    var isDikirim = metodeEl && metodeEl.value === 'Dikirim';
    var ongkir = isDikirim ? ONGKIR_KIRIM : 0;

    if (ordAlamat) ordAlamat.required = Boolean(isDikirim);
    if (ordAlamatLabel) {
      ordAlamatLabel.textContent = isDikirim ? 'Alamat Pengiriman (Wajib Diisi)' : 'Alamat Penyewa (Opsional)';
    }

    var bayarEl = ordModal.querySelector('input[name="opsi_bayar"]:checked');
    var isLunas = bayarEl && bayarEl.value === 'lunas';

    var biayaSewa = harga * hari * jumlah;
    var totalTagihan = biayaSewa + ongkir;
    var dp = isLunas ? totalTagihan : Math.round(totalTagihan * 0.5);
    var sisa = Math.max(0, totalTagihan - dp);

    if (ordEstSewa) ordEstSewa.textContent = hari + ' hari x ' + jumlah + ' unit (' + formatRupiah(biayaSewa) + ')';
    if (ordEstOngkir) ordEstOngkir.textContent = isDikirim ? formatRupiah(ongkir) + ' (Dikirim)' : 'Rp 0 (Ambil di Tempat)';
    ordEstTotal.textContent = formatRupiah(totalTagihan);
    if (ordEstDpLabel) ordEstDpLabel.textContent = isLunas ? 'Bayar Lunas (100%)' : 'Nominal DP (50%)';
    if (ordEstDp) ordEstDp.textContent = formatRupiah(dp);
    if (ordEstSisa) ordEstSisa.textContent = formatRupiah(sisa);
  }

  document.querySelectorAll('[data-open-customer-order]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!ordBajuId) return;
      ordBajuId.value = btn.getAttribute('data-id') || '';
      ordBajuId.setAttribute('data-harga', btn.getAttribute('data-harga') || '0');
      ordBajuId.setAttribute('data-stok', btn.getAttribute('data-stok') || '1');
      ordBajuId.setAttribute('data-ukuran', btn.getAttribute('data-ukuran') || 'All Size');
      if (ordBajuNama) ordBajuNama.textContent = btn.getAttribute('data-nama') || '';
      if (ordBajuDaerah) ordBajuDaerah.textContent = btn.getAttribute('data-daerah') || '';
      populateUkuranSelect(ordUkuran, btn.getAttribute('data-ukuran') || 'All Size', ordUkuranHint);
      if (ordJumlah) ordJumlah.value = '1';
      updateCustomerEstimasi();
      openModalById('customer-order-modal', btn);
    });
  });

  if (ordBajuId && ordModal) {
    if (ordJumlah) ordJumlah.addEventListener('input', updateCustomerEstimasi);
    if (ordTglSewa) ordTglSewa.addEventListener('change', updateCustomerEstimasi);
    if (ordTglKembali) ordTglKembali.addEventListener('change', updateCustomerEstimasi);
    ordModal.querySelectorAll('input[name="metode_pengambilan"], input[name="opsi_bayar"]').forEach(function (r) {
      r.addEventListener('change', updateCustomerEstimasi);
    });
    updateCustomerEstimasi();
  }

  // Customer pelunasan modal on Pesanan Saya (zero file upload, uses reference code)
  var lunasModal = document.getElementById('pelunasan-modal');
  var lunasTrxId = document.getElementById('lunas-trx-id');
  var lunasKode = document.getElementById('lunas-kode');
  var lunasBaju = document.getElementById('lunas-baju');
  var lunasTotal = document.getElementById('lunas-total');
  var lunasDp = document.getElementById('lunas-dp');
  var lunasSisa = document.getElementById('lunas-sisa');
  var lunasDendaRow = document.getElementById('lunas-denda-row');
  var lunasDenda = document.getElementById('lunas-denda');
  var lunasRef = document.getElementById('lunas-ref');
  var lunasRekHint = document.getElementById('lunas-rek-hint');

  function updatePelunasanMetodeUI() {
    if (!lunasModal || !lunasRekHint) return;
    var metodeEl = lunasModal.querySelector('input[name="metode_pelunasan"]:checked');
    var metode = metodeEl ? metodeEl.value : 'Transfer BCA';

    if (metode === 'QRIS') {
      lunasRekHint.textContent = 'Pindai QRIS Studio Wastra lalu masukkan kode transaksi atau kosongkan untuk kode otomatis.';
    } else if (metode === 'E-Wallet') {
      lunasRekHint.textContent = 'Kirim ke GoPay / OVO / DANA 0812-0000-0001 a.n. Studio Wastra Nusantara.';
    } else if (metode === 'Tunai di Studio / COD') {
      lunasRekHint.textContent = 'Siapkan uang pas saat pengambilan/pengembalian di studio atau saat kurir tiba.';
    } else {
      lunasRekHint.textContent = 'Transfer sisa pembayaran ke BCA 7120-8891-00 a.n. Studio Wastra Nusantara.';
    }
  }

  document.querySelectorAll('[data-open-pelunasan]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!lunasModal || !lunasTrxId) return;
      lunasTrxId.value = btn.getAttribute('data-id') || '';
      if (lunasKode) lunasKode.textContent = btn.getAttribute('data-kode') || '';
      if (lunasBaju) lunasBaju.textContent = btn.getAttribute('data-baju') || '';
      if (lunasTotal) lunasTotal.textContent = formatRupiah(btn.getAttribute('data-total') || 0);
      if (lunasDp) lunasDp.textContent = formatRupiah(btn.getAttribute('data-dp') || 0);
      if (lunasSisa) lunasSisa.textContent = formatRupiah(btn.getAttribute('data-sisa') || 0);
      if (lunasRef) lunasRef.value = '';

      var dendaEst = Number(btn.getAttribute('data-denda-est') || 0);
      if (lunasDendaRow && lunasDenda) {
        lunasDendaRow.hidden = dendaEst <= 0;
        lunasDenda.textContent = formatRupiah(dendaEst) + ' (dibayar saat pengembalian)';
      }

      updatePelunasanMetodeUI();
      openModalById('pelunasan-modal', btn);
    });
  });

  if (lunasModal) {
    lunasModal.querySelectorAll('input[name="metode_pelunasan"]').forEach(function (r) {
      r.addEventListener('change', updatePelunasanMetodeUI);
    });
  }

  // Customer return request modal on Pesanan Saya
  var kembaliCustModal = document.getElementById('ajukan-kembali-modal');
  var kembaliCustId = document.getElementById('kembali-cust-id');
  var kembaliCustKode = document.getElementById('kembali-cust-kode');
  var kembaliCustBaju = document.getElementById('kembali-cust-baju');
  var kembaliCustSisa = document.getElementById('kembali-cust-sisa');
  var kembaliCustDendaRow = document.getElementById('kembali-cust-denda-row');
  var kembaliCustDenda = document.getElementById('kembali-cust-denda');

  document.querySelectorAll('[data-open-ajukan-kembali]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!kembaliCustModal || !kembaliCustId) return;
      kembaliCustId.value = btn.getAttribute('data-id') || '';
      if (kembaliCustKode) kembaliCustKode.textContent = btn.getAttribute('data-kode') || '';
      if (kembaliCustBaju) kembaliCustBaju.textContent = btn.getAttribute('data-baju') || '';
      var sisaVal = Number(btn.getAttribute('data-sisa') || 0);
      if (kembaliCustSisa) {
        kembaliCustSisa.textContent = sisaVal > 0 ? formatRupiah(sisaVal) + ' (belum lunas)' : 'Rp 0 (Lunas)';
      }
      var dendaEst = Number(btn.getAttribute('data-denda-est') || 0);
      if (kembaliCustDendaRow && kembaliCustDenda) {
        kembaliCustDendaRow.hidden = dendaEst <= 0;
        kembaliCustDenda.textContent = formatRupiah(dendaEst);
      }
      openModalById('ajukan-kembali-modal', btn);
    });
  });

  // Admin return modal with live late-fee & settlement calculator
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
  var modalEstDp = document.getElementById('modal-est-dp');
  var modalEstSisa = document.getElementById('modal-est-sisa');

  var activeReturnMeta = null;
  var lastTriggerEl = null;

  function updateReturnCalc() {
    if (!activeReturnMeta || !modalTglAktual) return;
    var dBatas = new Date(activeReturnMeta.rencana + 'T00:00:00');
    var dAktual = new Date((modalTglAktual.value || activeReturnMeta.rencana) + 'T00:00:00');
    var telat = Math.floor((dAktual - dBatas) / 86400000);
    if (isNaN(telat) || telat < 0) telat = 0;

    var denda = telat * activeReturnMeta.dendaSatuan * activeReturnMeta.jumlah;
    var totalFinal = activeReturnMeta.biayaSewa + activeReturnMeta.ongkir + denda;
    var sisaPelunasan = Math.max(0, totalFinal - activeReturnMeta.dp);

    if (modalEstTerlambat) {
      modalEstTerlambat.textContent = telat > 0 ? telat + ' hari terlambat' : 'Tepat waktu (0 hari)';
    }
    if (modalEstDenda) modalEstDenda.textContent = formatRupiah(denda);
    if (modalEstTotal) modalEstTotal.textContent = formatRupiah(totalFinal);
    if (modalEstDp) modalEstDp.textContent = formatRupiah(activeReturnMeta.dp);
    if (modalEstSisa) modalEstSisa.textContent = formatRupiah(sisaPelunasan);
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
        ongkir: Number(btn.getAttribute('data-ongkir') || 0),
        dp: Number(btn.getAttribute('data-dp') || 0),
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
      ['katalog-modal', 'sewa-modal', 'customer-order-modal', 'pelunasan-modal', 'ajukan-kembali-modal'].forEach(closeModalById);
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
