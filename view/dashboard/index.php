<section class="page-head">
    <div>
        <div class="page-kicker">Buku Catatan Studio</div>
        <h1>Ringkasan Penyewaan Baju Adat</h1>
        <p class="page-lead">Pantau ketersediaan koleksi busana adat, status penyewaan aktif, dan akumulasi pendapatan dari data transaksi yang tercatat.</p>
    </div>
    <div class="head-actions">
        <a href="index.php?page=transaksi" class="btn btn-primary">Kelola Penyewaan</a>
        <a href="index.php?page=katalog" class="btn btn-secondary">Kelola Katalog Baju</a>
    </div>
</section>

<?php if (($ringkasanTrx['menunggu_konfirmasi'] ?? 0) > 0): ?>
    <div class="alert alert-warn alert-action" role="status">
        <span>Ada <strong><?php echo (int) $ringkasanTrx['menunggu_konfirmasi']; ?> pesanan online baru</strong> dari penyewa yang menunggu konfirmasi studio.</span>
        <a href="index.php?page=transaksi&amp;status=Menunggu+Konfirmasi" class="btn btn-gold btn-sm">Tinjau Pesanan</a>
    </div>
<?php endif; ?>

<section class="ledger-strip" aria-label="Ringkasan data studio">
    <article class="ledger-cell">
        <div class="ledger-label">Koleksi Baju Adat</div>
        <div class="ledger-value tabular"><?php echo (int) $ringkasanBaju['total_jenis']; ?> Jenis</div>
        <div class="ledger-meta tabular"><?php echo (int) $ringkasanBaju['unit_tersedia']; ?> dari <?php echo (int) $ringkasanBaju['total_unit']; ?> unit siap disewa</div>
    </article>

    <article class="ledger-cell">
        <div class="ledger-label">Sedang Disewa</div>
        <div class="ledger-value tabular"><?php echo (int) $ringkasanTrx['aktif_disewa']; ?> Transaksi</div>
        <div class="ledger-meta">
            <?php if ($ringkasanTrx['jumlah_terlambat'] > 0): ?>
                <span class="badge badge-err"><?php echo (int) $ringkasanTrx['jumlah_terlambat']; ?> melewati batas kembali</span>
            <?php else: ?>
                Semua sesuai jadwal pengembalian
            <?php endif; ?>
        </div>
    </article>

    <article class="ledger-cell">
        <div class="ledger-label">Transaksi Selesai</div>
        <div class="ledger-value tabular"><?php echo (int) $ringkasanTrx['total_selesai']; ?> Selesai</div>
        <div class="ledger-meta tabular">Total denda terkumpul: <?php echo formatRupiah($ringkasanTrx['total_denda']); ?></div>
    </article>

    <article class="ledger-cell ledger-cell--accent">
        <div class="ledger-label">Total Nilai Transaksi</div>
        <div class="ledger-value tabular"><?php echo formatRupiah($ringkasanTrx['total_pendapatan']); ?></div>
        <div class="ledger-meta">Gabungan biaya sewa dan denda tercatat</div>
    </article>
</section>

<section class="dashboard-split section-gap">
    <div class="surface">
        <div class="surface-head">
            <div>
                <h2>Penyewaan Aktif</h2>
                <p class="surface-note">Daftar busana yang masih dibawa penyewa beserta batas pengembaliannya.</p>
            </div>
            <a href="index.php?page=transaksi" class="btn btn-secondary btn-sm">Lihat Semua Transaksi</a>
        </div>

        <?php if (empty($transaksiAktif)): ?>
            <div class="empty-state">
                <h3>Belum Ada Penyewaan Aktif</h3>
                <p>Semua koleksi baju adat sedang berada di studio. Catat transaksi baru saat ada penyewa.</p>
                <a href="index.php?page=transaksi" class="btn btn-primary">Buat Transaksi Sewa</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode &amp; Penyewa</th>
                            <th>Baju Adat</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksiAktif as $trx): ?>
                            <?php $telat = hitungHariTerlambat($trx['tgl_rencana_kembali']); ?>
                            <tr>
                                <td>
                                    <span class="code-chip"><?php echo e($trx['kode_transaksi']); ?></span>
                                    <div class="cell-title"><?php echo e($trx['nama_penyewa']); ?></div>
                                    <div class="cell-sub"><?php echo e($trx['no_hp']); ?></div>
                                </td>
                                <td>
                                    <div class="cell-title"><?php echo e($trx['nama_baju']); ?></div>
                                    <div class="cell-sub"><?php echo e($trx['asal_daerah']); ?> (<?php echo (int) $trx['jumlah_sewa']; ?> unit)</div>
                                </td>
                                <td class="tabular">
                                    <?php echo e(formatTanggalIndo($trx['tgl_rencana_kembali'])); ?>
                                    <div class="cell-sub">Sewa: <?php echo e(formatTanggalIndo($trx['tgl_sewa'])); ?></div>
                                </td>
                                <td>
                                    <?php if ($telat > 0): ?>
                                        <span class="badge badge-err">Terlambat <?php echo $telat; ?> hari</span>
                                    <?php else: ?>
                                        <span class="badge badge-warn">Sedang Disewa</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="index.php?page=transaksi&amp;status=Disewa" class="btn btn-secondary btn-sm">Kelola</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <aside class="surface" aria-label="Stok koleksi terbaru">
        <div class="surface-head">
            <div>
                <h2>Status Stok Koleksi</h2>
                <p class="surface-note">Ringkasan stok siap pakai per jenis busana.</p>
            </div>
        </div>

        <?php if (empty($bajuPopuler)): ?>
            <div class="empty-state">
                <h3>Katalog Masih Kosong</h3>
                <p>Tambahkan baju adat pertama agar bisa langsung disewakan.</p>
                <a href="index.php?page=katalog" class="btn btn-primary">Tambah Baju Adat</a>
            </div>
        <?php else: ?>
            <ul class="compact-list">
                <?php foreach (array_slice($bajuPopuler, 0, 6) as $baju): ?>
                    <li class="compact-item">
                        <div>
                            <div class="cell-title"><?php echo e($baju['nama_baju']); ?></div>
                            <div class="cell-sub"><?php echo e($baju['asal_daerah']); ?> | <?php echo formatRupiah($baju['harga_sewa']); ?>/hari</div>
                        </div>
                        <?php if ((int) $baju['stok_tersedia'] === 0): ?>
                            <span class="badge badge-err">Habis</span>
                        <?php elseif ((int) $baju['stok_tersedia'] <= 2): ?>
                            <span class="badge badge-warn">Sisa <?php echo (int) $baju['stok_tersedia']; ?></span>
                        <?php else: ?>
                            <span class="badge badge-ok"><?php echo (int) $baju['stok_tersedia']; ?> / <?php echo (int) $baju['stok_total']; ?> unit</span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>
</section>
