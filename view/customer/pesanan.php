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
        <p class="page-lead">Pantau status pesanan, lunasi sisa DP langsung online, atau cetak nota penyewaan Anda.</p>
    </div>
    <div class="head-actions">
        <a href="index.php?page=beranda" class="btn btn-primary">Pesan Baju Adat Lagi</a>
    </div>
</section>

<section class="ledger-strip ledger-strip--3" aria-label="Ringkasan pesanan Anda">
    <article class="ledger-cell ledger-cell--accent">
        <div class="ledger-label">Menunggu Konfirmasi</div>
        <div class="ledger-value tabular"><?php echo $jmlMenunggu; ?> Pesanan</div>
        <div class="ledger-meta">Stok sudah diamankan, menunggu persetujuan studio</div>
    </article>
    <article class="ledger-cell">
        <div class="ledger-label">Sedang Disewa</div>
        <div class="ledger-value tabular"><?php echo $jmlAktif; ?> Transaksi</div>
        <div class="ledger-meta">Kembalikan ke studio sebelum batas tanggal agar bebas denda</div>
    </article>
    <article class="ledger-cell">
        <div class="ledger-label">Riwayat Selesai</div>
        <div class="ledger-value tabular"><?php echo $jmlSelesai; ?> Selesai</div>
        <div class="ledger-meta">Busana telah dikembalikan dan lunas</div>
    </article>
</section>

<?php if (!empty($trxLunasi)): ?>
    <?php
    $telatLunasi = $trxLunasi['status'] === 'Disewa' ? hitungHariTerlambat($trxLunasi['tgl_rencana_kembali']) : 0;
    $dendaLunasi = $telatLunasi * (int) $trxLunasi['denda_satuan'] * (int) $trxLunasi['jumlah_sewa'];
    ?>
    <section id="form-lunasi" class="surface surface-elevated section-gap" aria-labelledby="lunas-form-title">
        <div class="surface-head">
            <div>
                <h2 id="lunas-form-title">Lunasi Sisa Pembayaran</h2>
                <p class="surface-note">
                    Kode <strong><?php echo e($trxLunasi['kode_transaksi']); ?></strong> (<?php echo e($trxLunasi['nama_baju']); ?>)
                </p>
            </div>
            <a href="index.php?page=pesanan_saya" class="btn btn-secondary btn-sm">Tutup</a>
        </div>

        <form method="post" action="controller/ctrl_transaksi.php" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="lunasi_customer">
            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trxLunasi['id']; ?>">

            <div class="estimate-box">
                <div class="estimate-row">
                    <span>Total Tagihan Sewa</span>
                    <span class="tabular"><?php echo formatRupiah($trxLunasi['total_bayar']); ?></span>
                </div>
                <div class="estimate-row">
                    <span>DP Sudah Dibayar</span>
                    <span class="tabular"><?php echo formatRupiah($trxLunasi['nominal_dp'] ?? 0); ?></span>
                </div>
                <div class="estimate-row estimate-total">
                    <span>Sisa yang Dilunasi</span>
                    <span class="tabular"><?php echo formatRupiah($trxLunasi['sisa_bayar'] ?? 0); ?></span>
                </div>
                <?php if ($dendaLunasi > 0): ?>
                    <div class="estimate-row">
                        <span>Catatan Denda Berjalan</span>
                        <span class="tabular"><?php echo formatRupiah($dendaLunasi); ?> (dibayar saat pengembalian)</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="field">
                <span class="field-label">Metode Pelunasan</span>
                <div class="radio-group" role="radiogroup" aria-label="Pilih metode pelunasan">
                    <label class="radio-option">
                        <input type="radio" name="metode_pelunasan" value="Transfer BCA" checked>
                        <span>Transfer BCA</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="metode_pelunasan" value="QRIS">
                        <span>QRIS</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="metode_pelunasan" value="Tunai">
                        <span>Tunai</span>
                    </label>
                </div>
                <span class="field-hint">Transfer ke BCA 7120-8891-00 a.n. Studio Wastra Nusantara, QRIS studio, atau tunai. Kode referensi lunas dibuat otomatis oleh PHP.</span>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Bayar &amp; Lunasi Sekarang</button>
                <a href="index.php?page=pesanan_saya" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </section>
<?php endif; ?>

<section class="surface section-gap">
    <div class="surface-head">
        <div>
            <h2>Riwayat Pemesanan (<?php echo count($pesananSaya); ?>)</h2>
            <p class="surface-note">Info pengembalian: antar busana ke studio atau hubungi WA 0812-0000-0001 saat masa sewa selesai.</p>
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
                        <th>Kode &amp; Pengambilan</th>
                        <th>Busana &amp; Jadwal</th>
                        <th>DP &amp; Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pesananSaya as $trx): ?>
                        <?php
                        $telat = $trx['status'] === 'Disewa' ? hitungHariTerlambat($trx['tgl_rencana_kembali']) : 0;
                        $estDendaBerjalan = $telat * (int) $trx['denda_satuan'] * (int) $trx['jumlah_sewa'];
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
                                <?php if (!empty($trx['no_resi'])): ?>
                                    <div class="cell-sub">Resi: <span class="code-chip"><?php echo e($trx['no_resi']); ?></span></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="cell-title"><?php echo e($trx['nama_baju']); ?> (<?php echo (int) $trx['jumlah_sewa']; ?> unit)</div>
                                <div class="cell-sub">Ukuran: <strong><?php echo e($trx['ukuran_dipilih'] ?? ($trx['ukuran'] ?? 'All Size')); ?></strong></div>
                                <div class="cell-sub tabular">
                                    <?php echo e(formatTanggalIndo($trx['tgl_sewa'])); ?> s.d. <?php echo e(formatTanggalIndo($trx['tgl_rencana_kembali'])); ?> (<?php echo (int) $trx['lama_sewa']; ?> hari)
                                </div>
                            </td>
                            <td class="tabular">
                                <div class="cell-title">Total: <?php echo formatRupiah($trx['total_bayar']); ?></div>
                                <div class="cell-sub">DP: <?php echo formatRupiah($trx['nominal_dp'] ?? 0); ?> | Sisa: <?php echo formatRupiah($sisaBayar); ?></div>
                                <?php if (!empty($trx['ref_dp'])): ?>
                                    <div class="cell-sub">Ref: <?php echo e($trx['ref_dp']); ?> (<?php echo e($trx['metode_dp'] ?? 'Transfer BCA'); ?>)</div>
                                <?php endif; ?>
                                <?php if (!empty($trx['ref_pelunasan'])): ?>
                                    <div class="cell-sub">Lunas: <?php echo e($trx['ref_pelunasan']); ?> (<?php echo e($trx['metode_pelunasan'] ?? '-'); ?>)</div>
                                <?php endif; ?>
                                <?php if ((int) $trx['total_denda'] > 0): ?>
                                    <div class="cell-sub">Denda final: <?php echo formatRupiah($trx['total_denda']); ?></div>
                                <?php elseif ($estDendaBerjalan > 0): ?>
                                    <div class="cell-sub">Est. denda berjalan: <?php echo formatRupiah($estDendaBerjalan); ?></div>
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
                                        <a href="index.php?page=pesanan_saya&amp;lunasi=<?php echo (int) $trx['id']; ?>#form-lunasi" class="btn btn-gold btn-sm">Lunasi Sisa</a>
                                    <?php endif; ?>
                                    <a href="index.php?page=struk&amp;id=<?php echo (int) $trx['id']; ?>" class="btn btn-secondary btn-sm">Nota</a>
                                    <?php if ($trx['status'] === 'Menunggu Konfirmasi'): ?>
                                        <form method="post" action="controller/ctrl_transaksi.php">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                            <input type="hidden" name="aksi" value="batal_customer">
                                            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
