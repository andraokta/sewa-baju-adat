<section class="page-head">
    <div>
        <div class="page-kicker">Rekapitulasi Keuangan</div>
        <h1>Laporan Penyewaan &amp; Pendapatan</h1>
        <p class="page-lead">Periode <?php echo e(formatTanggalIndo($dari)); ?> sampai <?php echo e(formatTanggalIndo($sampai)); ?> berdasarkan tanggal sewa tercatat.</p>
    </div>
    <div class="head-actions no-print">
        <a href="index.php?page=laporan&amp;dari=<?php echo urlencode($dari); ?>&amp;sampai=<?php echo urlencode($sampai); ?>&amp;status=<?php echo urlencode($statusFilter); ?>&amp;export=csv" class="btn btn-secondary">Unduh CSV (Excel)</a>
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Laporan</button>
    </div>
</section>

<section class="surface no-print">
    <form method="get" action="index.php" class="filter-bar" style="margin-bottom: 0;">
        <input type="hidden" name="page" value="laporan">
        <div class="field">
            <label for="lap-dari">Dari Tanggal</label>
            <input id="lap-dari" name="dari" type="date" class="input tabular" value="<?php echo e($dari); ?>">
        </div>
        <div class="field">
            <label for="lap-sampai">Sampai Tanggal</label>
            <input id="lap-sampai" name="sampai" type="date" class="input tabular" value="<?php echo e($sampai); ?>">
        </div>
        <div class="field">
            <label for="lap-status">Status Transaksi</label>
            <select id="lap-status" name="status" class="select">
                <option value="">Semua Status (Selain Dibatalkan)</option>
                <option value="Menunggu Konfirmasi" <?php echo $statusFilter === 'Menunggu Konfirmasi' ? 'selected' : ''; ?>>Menunggu Konfirmasi</option>
                <option value="Disewa" <?php echo $statusFilter === 'Disewa' ? 'selected' : ''; ?>>Sedang Disewa</option>
                <option value="Dikembalikan" <?php echo $statusFilter === 'Dikembalikan' ? 'selected' : ''; ?>>Dikembalikan</option>
                <option value="Dibatalkan" <?php echo $statusFilter === 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
            </select>
        </div>
        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Terapkan Periode</button>
            <a href="index.php?page=laporan" class="btn btn-secondary">Bulan Ini</a>
        </div>
    </form>
</section>

<section class="ledger-strip section-gap" aria-label="Ringkasan periode laporan">
    <article class="ledger-cell">
        <div class="ledger-label">Jumlah Transaksi</div>
        <div class="ledger-value tabular"><?php echo count($laporanRows); ?></div>
        <div class="ledger-meta tabular">Total <?php echo $totalUnitLaporan; ?> unit busana disewa</div>
    </article>
    <article class="ledger-cell">
        <div class="ledger-label">Total Biaya Sewa</div>
        <div class="ledger-value tabular"><?php echo formatRupiah($totalSewaLaporan); ?></div>
        <div class="ledger-meta">Nilai sewa pokok periode terpilih</div>
    </article>
    <article class="ledger-cell">
        <div class="ledger-label">Total Denda</div>
        <div class="ledger-value tabular"><?php echo formatRupiah($totalDendaLaporan); ?></div>
        <div class="ledger-meta">Akumulasi denda keterlambatan</div>
    </article>
    <article class="ledger-cell ledger-cell--accent">
        <div class="ledger-label">Total Pendapatan</div>
        <div class="ledger-value tabular"><?php echo formatRupiah($totalBayarLaporan); ?></div>
        <div class="ledger-meta">Biaya sewa ditambah denda</div>
    </article>
</section>

<section class="surface section-gap">
    <div class="surface-head">
        <div>
            <h2>Rincian Transaksi Periode Ini</h2>
            <p class="surface-note">Menampilkan seluruh transaksi yang mulai disewa pada rentang tanggal terpilih.</p>
        </div>
    </div>

    <?php if (empty($laporanRows)): ?>
        <div class="empty-state">
            <h3>Tidak Ada Transaksi pada Periode Ini</h3>
            <p>Ubah rentang tanggal di atas untuk melihat data penyewaan dari periode lain.</p>
            <a href="index.php?page=transaksi" class="btn btn-primary no-print">Buka Halaman Transaksi</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal Sewa</th>
                        <th>Penyewa &amp; Metode</th>
                        <th>Baju Adat</th>
                        <th>Biaya &amp; Ongkir</th>
                        <th>DP &amp; Denda</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($laporanRows as $row): ?>
                        <tr>
                            <td><span class="code-chip"><?php echo e($row['kode_transaksi']); ?></span></td>
                            <td class="tabular"><?php echo e(formatTanggalIndo($row['tgl_sewa'])); ?></td>
                            <td>
                                <?php echo e($row['nama_penyewa']); ?>
                                <div class="cell-sub"><?php echo e($row['metode_pengambilan'] ?? 'Ambil di Tempat'); ?></div>
                            </td>
                            <td>
                                <?php echo e($row['nama_baju']); ?>
                                <div class="cell-sub">Ukuran <?php echo e($row['ukuran_dipilih'] ?? 'All Size'); ?> | <?php echo (int) $row['jumlah_sewa']; ?> unit, <?php echo (int) $row['lama_sewa']; ?> hari</div>
                            </td>
                            <td class="tabular">
                                <?php echo formatRupiah($row['total_biaya_sewa']); ?>
                                <?php if ((int) ($row['ongkir'] ?? 0) > 0): ?>
                                    <div class="cell-sub">Ongkir: <?php echo formatRupiah($row['ongkir']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="tabular">
                                <div>DP: <?php echo formatRupiah($row['nominal_dp'] ?? 0); ?></div>
                                <div class="cell-sub">Denda: <?php echo formatRupiah($row['total_denda']); ?></div>
                            </td>
                            <td class="tabular">
                                <strong><?php echo formatRupiah($row['total_bayar']); ?></strong>
                                <div class="cell-sub"><?php echo e($row['status_pembayaran'] ?? 'DP Dibayar'); ?></div>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'Dikembalikan'): ?>
                                    <span class="badge badge-ok">Dikembalikan</span>
                                <?php elseif ($row['status'] === 'Menunggu Konfirmasi'): ?>
                                    <span class="badge badge-info">Menunggu Konfirmasi</span>
                                <?php elseif ($row['status'] === 'Dibatalkan'): ?>
                                    <span class="badge badge-muted">Dibatalkan</span>
                                <?php else: ?>
                                    <span class="badge badge-warn">Sedang Disewa</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
