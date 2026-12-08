<?php
$jmlMenunggu = 0;
$jmlAktif = 0;
$jmlSelesai = 0;
foreach ($pesananSaya as $p) {
    if ($p['status'] === 'Menunggu Konfirmasi') {
        $jmlMenunggu++;
    } elseif ($p['status'] === 'Disewa') {
        $jmlAktif++;
    } elseif ($p['status'] === 'Dikembalikan') {
        $jmlSelesai++;
    }
}
?>

<section class="page-head">
    <div>
        <div class="page-kicker">Akun Penyewa</div>
        <h1>Pesanan Saya</h1>
        <p class="page-lead">Pantau status pesanan, unggah bukti transfer DP, lacak pengiriman kurir, atau cetak nota bukti sewa Anda.</p>
    </div>
    <div class="head-actions">
        <a href="index.php?page=beranda" class="btn btn-primary">Pesan Baju Adat Lagi</a>
    </div>
</section>

<section class="ledger-strip ledger-strip--3" aria-label="Ringkasan pesanan Anda">
    <article class="ledger-cell ledger-cell--accent">
        <div class="ledger-label">Menunggu Konfirmasi</div>
        <div class="ledger-value tabular"><?php echo $jmlMenunggu; ?> Pesanan</div>
        <div class="ledger-meta">Stok sudah diamankan, menunggu verifikasi studio</div>
    </article>
    <article class="ledger-cell">
        <div class="ledger-label">Sedang Disewa</div>
        <div class="ledger-value tabular"><?php echo $jmlAktif; ?> Transaksi</div>
        <div class="ledger-meta">Perhatikan jadwal pengembalian agar bebas denda</div>
    </article>
    <article class="ledger-cell">
        <div class="ledger-label">Riwayat Selesai</div>
        <div class="ledger-value tabular"><?php echo $jmlSelesai; ?> Selesai</div>
        <div class="ledger-meta">Busana telah dikembalikan dan lunas</div>
    </article>
</section>

<section class="surface section-gap">
    <div class="surface-head">
        <div>
            <h2>Riwayat Pemesanan (<?php echo count($pesananSaya); ?>)</h2>
            <p class="surface-note">Rekening transfer DP: BCA 7120-8891-00 a.n. Studio Wastra Nusantara.</p>
        </div>
    </div>

    <?php if (empty($pesananSaya)): ?>
        <div class="empty-state">
            <h3>Belum Ada Pesanan</h3>
            <p>Anda belum memiliki transaksi penyewaan. Pilih busana adat yang diinginkan dari katalog.</p>
            <a href="index.php?page=beranda" class="btn btn-primary">Lihat Katalog Baju Adat</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode &amp; Pengiriman</th>
                        <th>Busana &amp; Jadwal</th>
                        <th>DP &amp; Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pesananSaya as $trx): ?>
                        <?php
                        $telat = $trx['status'] === 'Disewa' ? hitungHariTerlambat($trx['tgl_rencana_kembali']) : 0;
                        $estDendaBerjalan = $telat * (int) $trx['denda_satuan'] * (int) $trx['jumlah_sewa'];
                        $buktiAda = !empty($trx['bukti_dp']) && file_exists(__DIR__ . '/../../' . $trx['bukti_dp']);
                        $buktiLunasAda = !empty($trx['bukti_pelunasan']) && file_exists(__DIR__ . '/../../' . $trx['bukti_pelunasan']);
                        $sisaBayar = (int) ($trx['sisa_bayar'] ?? 0);
                        $statusBayar = (string) ($trx['status_pembayaran'] ?? 'DP Dibayar');
                        ?>
                        <tr>
                            <td>
                                <span class="code-chip"><?php echo e($trx['kode_transaksi']); ?></span>
                                <div class="cell-sub" style="margin-top: 0.3rem;">
                                    <strong><?php echo e($trx['metode_pengambilan'] ?? 'Ambil di Tempat'); ?></strong>
                                    <?php if ((int) ($trx['ongkir'] ?? 0) > 0): ?>
                                        (+<?php echo formatRupiah($trx['ongkir']); ?>)
                                    <?php endif; ?>
                                </div>
                                <div class="cell-sub">Logistik: <?php echo e($trx['status_pengiriman'] ?? 'Menunggu'); ?></div>
                                <?php if (!empty($trx['no_resi'])): ?>
                                    <div class="cell-sub">Resi: <span class="code-chip"><?php echo e($trx['no_resi']); ?></span></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="cell-title"><?php echo e($trx['nama_baju']); ?> (<?php echo (int) $trx['jumlah_sewa']; ?> unit)</div>
                                <div class="cell-sub">Ukuran dipilih: <strong><?php echo e($trx['ukuran_dipilih'] ?? ($trx['ukuran'] ?? 'All Size')); ?></strong></div>
                                <div class="cell-sub tabular">
                                    <?php echo e(formatTanggalIndo($trx['tgl_sewa'])); ?> s.d. <?php echo e(formatTanggalIndo($trx['tgl_rencana_kembali'])); ?> (<?php echo (int) $trx['lama_sewa']; ?> hari)
                                </div>
                            </td>
                            <td class="tabular">
                                <div class="cell-title">Total: <?php echo formatRupiah($trx['total_bayar']); ?></div>
                                <div class="cell-sub">DP: <?php echo formatRupiah($trx['nominal_dp'] ?? 0); ?> | Sisa: <?php echo formatRupiah($trx['sisa_bayar'] ?? 0); ?></div>
                                <?php if ((int) $trx['total_denda'] > 0): ?>
                                    <div class="cell-sub">Denda final: <?php echo formatRupiah($trx['total_denda']); ?></div>
                                <?php elseif ($estDendaBerjalan > 0): ?>
                                    <div class="cell-sub">Est. denda berjalan: <?php echo formatRupiah($estDendaBerjalan); ?></div>
                                <?php endif; ?>
                                <?php if ($buktiAda): ?>
                                    <div class="cell-sub"><a href="<?php echo e(assetUrl($trx['bukti_dp'])); ?>" target="_blank" rel="noopener" class="text-link">Lihat Bukti DP</a></div>
                                <?php endif; ?>
                                <?php if ($buktiLunasAda): ?>
                                    <div class="cell-sub"><a href="<?php echo e(assetUrl($trx['bukti_pelunasan'])); ?>" target="_blank" rel="noopener" class="text-link">Lihat Bukti Pelunasan</a></div>
                                <?php endif; ?>
                                <?php if (!empty($trx['metode_pelunasan']) && $statusBayar !== 'Lunas'): ?>
                                    <div class="cell-sub">Pelunasan: <?php echo e($trx['metode_pelunasan']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($trx['status'] === 'Menunggu Konfirmasi'): ?>
                                    <span class="badge badge-info">Menunggu Konfirmasi</span>
                                <?php elseif ($trx['status'] === 'Dikembalikan'): ?>
                                    <span class="badge badge-ok">Dikembalikan</span>
                                <?php elseif ($trx['status'] === 'Dibatalkan'): ?>
                                    <span class="badge badge-muted">Dibatalkan</span>
                                <?php elseif ($telat > 0): ?>
                                    <span class="badge badge-err">Terlambat <?php echo $telat; ?> hari</span>
                                <?php else: ?>
                                    <span class="badge badge-warn">Sedang Disewa</span>
                                <?php endif; ?>
                                <div class="cell-sub" style="margin-top: 0.25rem;">
                                    Bayar: <strong><?php echo e($statusBayar); ?></strong>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <?php if ($sisaBayar > 0 && in_array($trx['status'], ['Menunggu Konfirmasi', 'Disewa'], true)): ?>
                                        <button
                                            type="button"
                                            class="btn <?php echo $statusBayar === 'Menunggu Verifikasi Lunas' ? 'btn-secondary' : 'btn-gold'; ?> btn-sm"
                                            data-open-pelunasan
                                            data-id="<?php echo (int) $trx['id']; ?>"
                                            data-kode="<?php echo e($trx['kode_transaksi']); ?>"
                                            data-baju="<?php echo e($trx['nama_baju']); ?>"
                                            data-total="<?php echo (int) $trx['total_bayar']; ?>"
                                            data-dp="<?php echo (int) ($trx['nominal_dp'] ?? 0); ?>"
                                            data-sisa="<?php echo $sisaBayar; ?>"
                                            data-denda-est="<?php echo $estDendaBerjalan; ?>"
                                        >
                                            <?php echo $statusBayar === 'Menunggu Verifikasi Lunas' ? 'Ubah Pelunasan' : 'Bayar Pelunasan'; ?>
                                        </button>
                                    <?php endif; ?>
                                    <a href="index.php?page=struk&amp;id=<?php echo (int) $trx['id']; ?>" class="btn btn-secondary btn-sm">Lihat Nota</a>
                                    <?php if ($trx['status'] === 'Disewa' && ($trx['status_pengiriman'] ?? '') === 'Dalam Pengiriman'): ?>
                                        <form method="post" action="controller/ctrl_transaksi.php">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                            <input type="hidden" name="aksi" value="terima_customer">
                                            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">Konfirmasi Diterima</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($trx['status'] === 'Menunggu Konfirmasi'): ?>
                                        <form method="post" action="controller/ctrl_transaksi.php" data-confirm="Batalkan pesanan <?php echo e($trx['kode_transaksi']); ?>?">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                            <input type="hidden" name="aksi" value="batal_customer">
                                            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                                <?php if (!$buktiAda && $statusBayar !== 'Lunas' && in_array($trx['status'], ['Menunggu Konfirmasi', 'Disewa'], true)): ?>
                                    <form method="post" action="controller/ctrl_transaksi.php" enctype="multipart/form-data" class="inline-upload">
                                        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                        <input type="hidden" name="aksi" value="upload_bukti_dp">
                                        <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                        <label for="up-dp-<?php echo (int) $trx['id']; ?>" class="sr-only">Pilih bukti transfer DP</label>
                                        <input id="up-dp-<?php echo (int) $trx['id']; ?>" type="file" name="bukti_dp" accept="image/jpeg,image/png,image/webp" required class="input-file-compact">
                                        <button type="submit" class="btn btn-secondary btn-sm">Upload Bukti DP</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<div id="pelunasan-modal" class="modal-backdrop" hidden>
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="lunas-modal-title">
        <div class="modal-head">
            <div>
                <h2 id="lunas-modal-title">Pelunasan Sisa Pembayaran</h2>
                <p class="surface-note">
                    Kode <strong id="lunas-kode"></strong> (<span id="lunas-baju"></span>)
                </p>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" data-close-modal="pelunasan-modal" aria-label="Tutup dialog pelunasan">Tutup</button>
        </div>

        <form method="post" action="controller/ctrl_transaksi.php" enctype="multipart/form-data" class="form-stack" data-loading>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="upload_bukti_pelunasan">
            <input type="hidden" id="lunas-trx-id" name="transaksi_id" value="">

            <div class="estimate-box" aria-live="polite">
                <div class="estimate-row">
                    <span>Total Tagihan Sewa</span>
                    <span id="lunas-total" class="tabular">Rp 0</span>
                </div>
                <div class="estimate-row">
                    <span>DP Sudah Dibayar</span>
                    <span id="lunas-dp" class="tabular">Rp 0</span>
                </div>
                <div class="estimate-row estimate-total">
                    <span>Sisa yang Harus Dilunasi</span>
                    <span id="lunas-sisa" class="tabular">Rp 0</span>
                </div>
                <div id="lunas-denda-row" class="estimate-row" hidden>
                    <span>Catatan Denda Berjalan</span>
                    <span id="lunas-denda" class="tabular">Rp 0</span>
                </div>
            </div>

            <div class="field">
                <span class="field-label">Metode Pelunasan</span>
                <div class="radio-group" role="radiogroup" aria-label="Pilih metode pelunasan">
                    <label class="radio-option">
                        <input type="radio" name="metode_pelunasan" value="Transfer Bank" checked>
                        <span>Transfer Bank (BCA)</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="metode_pelunasan" value="QRIS">
                        <span>QRIS Studio</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="metode_pelunasan" value="Tunai di Studio / COD">
                        <span>Tunai di Studio / COD</span>
                    </label>
                </div>
                <span id="lunas-rek-hint" class="field-hint">Transfer sisa pembayaran ke BCA 7120-8891-00 a.n. Studio Wastra Nusantara.</span>
            </div>

            <div class="field">
                <label for="lunas-bukti" id="lunas-bukti-label">Upload Bukti Pelunasan (Wajib, JPG/PNG/WEBP maks 2MB)</label>
                <input id="lunas-bukti" name="bukti_pelunasan" type="file" accept="image/jpeg,image/png,image/webp" required class="input">
                <span class="field-hint">Setelah dikirim, admin akan memverifikasi dan status pembayaran otomatis berubah menjadi Lunas.</span>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary" data-busy-text="Mengirim pelunasan...">Kirim Konfirmasi Pelunasan</button>
                <button type="button" class="btn btn-secondary" data-close-modal="pelunasan-modal">Batal</button>
            </div>
        </form>
    </div>
</div>
