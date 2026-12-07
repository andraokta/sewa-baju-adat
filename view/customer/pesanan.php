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
        <p class="page-lead">Pantau status pemesanan baju adat Anda, cetak nota bukti sewa, atau batalkan pesanan yang belum dikonfirmasi studio.</p>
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
        <div class="ledger-meta">Perhatikan tanggal batas pengembalian</div>
    </article>
    <article class="ledger-cell">
        <div class="ledger-label">Riwayat Selesai</div>
        <div class="ledger-value tabular"><?php echo $jmlSelesai; ?> Selesai</div>
        <div class="ledger-meta">Busana telah dikembalikan ke studio</div>
    </article>
</section>

<section class="surface section-gap">
    <div class="surface-head">
        <div>
            <h2>Riwayat Pemesanan (<?php echo count($pesananSaya); ?>)</h2>
            <p class="surface-note">Tunjukkan nota saat mengambil atau mengembalikan busana di studio.</p>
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
                        <th>Kode Pesanan</th>
                        <th>Busana Adat</th>
                        <th>Jadwal Sewa</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pesananSaya as $trx): ?>
                        <?php $telat = $trx['status'] === 'Disewa' ? hitungHariTerlambat($trx['tgl_rencana_kembali']) : 0; ?>
                        <tr>
                            <td><span class="code-chip"><?php echo e($trx['kode_transaksi']); ?></span></td>
                            <td>
                                <div class="cell-title"><?php echo e($trx['nama_baju']); ?></div>
                                <div class="cell-sub"><?php echo e($trx['asal_daerah']); ?> | <?php echo (int) $trx['jumlah_sewa']; ?> unit (<?php echo e($trx['ukuran']); ?>)</div>
                            </td>
                            <td class="tabular">
                                <div><?php echo e(formatTanggalIndo($trx['tgl_sewa'])); ?> s.d. <?php echo e(formatTanggalIndo($trx['tgl_rencana_kembali'])); ?></div>
                                <div class="cell-sub"><?php echo (int) $trx['lama_sewa']; ?> hari</div>
                            </td>
                            <td class="tabular">
                                <div class="cell-title"><?php echo formatRupiah($trx['total_bayar']); ?></div>
                                <?php if ((int) $trx['total_denda'] > 0): ?>
                                    <div class="cell-sub">Termasuk denda <?php echo formatRupiah($trx['total_denda']); ?></div>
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
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="index.php?page=struk&amp;id=<?php echo (int) $trx['id']; ?>" class="btn btn-secondary btn-sm">Lihat Nota</a>
                                    <?php if ($trx['status'] === 'Menunggu Konfirmasi'): ?>
                                        <form method="post" action="controller/ctrl_transaksi.php" data-confirm="Batalkan pesanan <?php echo e($trx['kode_transaksi']); ?>?">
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
