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
        <p class="page-lead">Pantau status pesanan, konfirmasi pelunasan sisa DP, ajukan pengembalian busana, atau cetak nota resmi.</p>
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
        <div class="ledger-meta">Klik Ajukan Kembali saat busana siap dikembalikan</div>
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
            <p class="surface-note">Rekening pembayaran: BCA 7120-8891-00 a.n. Studio Wastra Nusantara (cukup kirim kode referensi, tanpa upload foto).</p>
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
                        <th>DP &amp; Pelunasan</th>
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
                        $statusKirim = (string) ($trx['status_pengiriman'] ?? 'Menunggu');
                        $bisaPelunasan = $sisaBayar > 0 && in_array($trx['status'], ['Menunggu Konfirmasi', 'Disewa'], true);
                        $bisaAjukanKembali = $trx['status'] === 'Disewa' && in_array($statusKirim, ['Sudah Diterima', 'Siap Diambil'], true);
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
                                <div class="cell-sub">Logistik: <?php echo e($statusKirim); ?></div>
                                <?php if (!empty($trx['metode_pengembalian']) && $statusKirim === 'Pengajuan Kembali'): ?>
                                    <div class="cell-sub">Kembali via: <strong><?php echo e($trx['metode_pengembalian']); ?></strong></div>
                                <?php endif; ?>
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
                                <div class="cell-sub">DP: <?php echo formatRupiah($trx['nominal_dp'] ?? 0); ?> | Sisa: <?php echo formatRupiah($sisaBayar); ?></div>
                                <?php if (!empty($trx['ref_dp'])): ?>
                                    <div class="cell-sub">Ref DP: <?php echo e($trx['ref_dp']); ?> (<?php echo e($trx['metode_dp'] ?? 'Transfer BCA'); ?>)</div>
                                <?php endif; ?>
                                <?php if (!empty($trx['ref_pelunasan'])): ?>
                                    <div class="cell-sub">Ref Lunas: <?php echo e($trx['ref_pelunasan']); ?> (<?php echo e($trx['metode_pelunasan'] ?? '-'); ?>)</div>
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
                                <?php elseif ($statusKirim === 'Pengajuan Kembali'): ?>
                                    <span class="badge badge-info">Menunggu Terima Studio</span>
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
                                <div class="action-cell">
                                    <?php
                                    // Tentukan 1 tombol aksi utama sesuai tahapan pesanan
                                    $primaryAction = 'nota';
                                    if ($trx['status'] === 'Disewa' && $statusKirim === 'Dalam Pengiriman') {
                                        $primaryAction = 'terima';
                                    } elseif ($bisaAjukanKembali) {
                                        $primaryAction = 'kembali';
                                    } elseif ($bisaPelunasan && $statusBayar !== 'Menunggu Verifikasi Lunas') {
                                        $primaryAction = 'pelunasan';
                                    }
                                    ?>

                                    <?php if ($primaryAction === 'terima'): ?>
                                        <form method="post" action="controller/ctrl_transaksi.php">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                            <input type="hidden" name="aksi" value="terima_customer">
                                            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">Konfirmasi Diterima</button>
                                        </form>
                                    <?php elseif ($primaryAction === 'kembali'): ?>
                                        <button
                                            type="button"
                                            class="btn btn-primary btn-sm"
                                            data-open-ajukan-kembali
                                            data-id="<?php echo (int) $trx['id']; ?>"
                                            data-kode="<?php echo e($trx['kode_transaksi']); ?>"
                                            data-baju="<?php echo e($trx['nama_baju']); ?>"
                                            data-sisa="<?php echo $sisaBayar; ?>"
                                            data-denda-est="<?php echo $estDendaBerjalan; ?>"
                                        >
                                            Ajukan Kembali
                                        </button>
                                    <?php elseif ($primaryAction === 'pelunasan'): ?>
                                        <button
                                            type="button"
                                            class="btn btn-gold btn-sm"
                                            data-open-pelunasan
                                            data-id="<?php echo (int) $trx['id']; ?>"
                                            data-kode="<?php echo e($trx['kode_transaksi']); ?>"
                                            data-baju="<?php echo e($trx['nama_baju']); ?>"
                                            data-total="<?php echo (int) $trx['total_bayar']; ?>"
                                            data-dp="<?php echo (int) ($trx['nominal_dp'] ?? 0); ?>"
                                            data-sisa="<?php echo $sisaBayar; ?>"
                                            data-denda-est="<?php echo $estDendaBerjalan; ?>"
                                        >
                                            Bayar Pelunasan
                                        </button>
                                    <?php else: ?>
                                        <a href="index.php?page=struk&amp;id=<?php echo (int) $trx['id']; ?>" class="btn btn-secondary btn-sm">Lihat Nota</a>
                                    <?php endif; ?>

                                    <?php
                                    $hasSecondary = ($primaryAction !== 'nota')
                                        || ($bisaPelunasan && $primaryAction !== 'pelunasan')
                                        || ($trx['status'] === 'Menunggu Konfirmasi');
                                    ?>
                                    <?php if ($hasSecondary): ?>
                                        <details class="action-menu">
                                            <summary class="btn btn-secondary btn-sm">Lainnya</summary>
                                            <div class="action-menu-list">
                                                <?php if ($bisaPelunasan && $primaryAction !== 'pelunasan'): ?>
                                                    <button
                                                        type="button"
                                                        class="btn btn-gold btn-sm"
                                                        data-open-pelunasan
                                                        data-id="<?php echo (int) $trx['id']; ?>"
                                                        data-kode="<?php echo e($trx['kode_transaksi']); ?>"
                                                        data-baju="<?php echo e($trx['nama_baju']); ?>"
                                                        data-total="<?php echo (int) $trx['total_bayar']; ?>"
                                                        data-dp="<?php echo (int) ($trx['nominal_dp'] ?? 0); ?>"
                                                        data-sisa="<?php echo $sisaBayar; ?>"
                                                        data-denda-est="<?php echo $estDendaBerjalan; ?>"
                                                    >
                                                        <?php echo $statusBayar === 'Menunggu Verifikasi Lunas' ? 'Ubah Ref Pelunasan' : 'Bayar Pelunasan'; ?>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($primaryAction !== 'nota'): ?>
                                                    <a href="index.php?page=struk&amp;id=<?php echo (int) $trx['id']; ?>" class="btn btn-secondary btn-sm">Lihat Nota</a>
                                                <?php endif; ?>
                                                <?php if ($trx['status'] === 'Menunggu Konfirmasi'): ?>
                                                    <form method="post" action="controller/ctrl_transaksi.php" data-confirm="Batalkan pesanan <?php echo e($trx['kode_transaksi']); ?>?">
                                                        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                                        <input type="hidden" name="aksi" value="batal_customer">
                                                        <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                                        <button type="submit" class="btn btn-danger btn-sm">Batalkan Pesanan</button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </details>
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

        <form method="post" action="controller/ctrl_transaksi.php" class="form-stack" data-loading>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="ajukan_pelunasan">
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
                        <input type="radio" name="metode_pelunasan" value="Transfer BCA" checked>
                        <span>Transfer BCA</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="metode_pelunasan" value="QRIS">
                        <span>QRIS Studio</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="metode_pelunasan" value="E-Wallet">
                        <span>E-Wallet</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="metode_pelunasan" value="Tunai di Studio / COD">
                        <span>Tunai / COD</span>
                    </label>
                </div>
                <span id="lunas-rek-hint" class="field-hint">Transfer sisa pembayaran ke BCA 7120-8891-00 a.n. Studio Wastra Nusantara.</span>
            </div>

            <div class="field">
                <label for="lunas-ref">No. Referensi / Berita Transfer (Opsional)</label>
                <input id="lunas-ref" name="ref_pelunasan" type="text" maxlength="60" class="input" placeholder="Kosongkan untuk generate kode otomatis">
                <span class="field-hint">Hemat penyimpanan server: cukup simpan nomor referensi transaksi, admin tinggal 1 klik Verifikasi Lunas.</span>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary" data-busy-text="Mengirim pelunasan...">Kirim Konfirmasi Pelunasan</button>
                <button type="button" class="btn btn-secondary" data-close-modal="pelunasan-modal">Batal</button>
            </div>
        </form>
    </div>
</div>

<div id="ajukan-kembali-modal" class="modal-backdrop" hidden>
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="kembali-cust-title">
        <div class="modal-head">
            <div>
                <h2 id="kembali-cust-title">Ajukan Pengembalian Busana</h2>
                <p class="surface-note">
                    Kode <strong id="kembali-cust-kode"></strong> (<span id="kembali-cust-baju"></span>)
                </p>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" data-close-modal="ajukan-kembali-modal" aria-label="Tutup dialog pengembalian">Tutup</button>
        </div>

        <form method="post" action="controller/ctrl_transaksi.php" class="form-stack" data-loading>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="ajukan_kembali_customer">
            <input type="hidden" id="kembali-cust-id" name="transaksi_id" value="">

            <div class="estimate-box" aria-live="polite">
                <div class="estimate-row">
                    <span>Sisa Pelunasan Sewa</span>
                    <span id="kembali-cust-sisa" class="tabular">Rp 0</span>
                </div>
                <div id="kembali-cust-denda-row" class="estimate-row" hidden>
                    <span>Estimasi Denda Keterlambatan</span>
                    <span id="kembali-cust-denda" class="tabular">Rp 0</span>
                </div>
            </div>

            <div class="field">
                <span class="field-label">Cara Pengembalian Busana</span>
                <div class="radio-group" role="radiogroup" aria-label="Pilih cara pengembalian busana">
                    <label class="radio-option">
                        <input type="radio" name="metode_pengembalian" value="Antar ke Studio" checked>
                        <span>Antar Sendiri ke Studio</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="metode_pengembalian" value="Jemput Kurir">
                        <span>Dijemput Kurir Studio</span>
                    </label>
                </div>
            </div>

            <div class="field">
                <label for="kembali-cust-catatan">Catatan Kondisi Busana (Opsional)</label>
                <input id="kembali-cust-catatan" name="catatan_kembali" type="text" maxlength="140" class="input" placeholder="Misal: Lengkap beserta aksesoris, siap dijemput jam 15.00">
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary" data-busy-text="Mengirim pengajuan...">Konfirmasi Pengembalian</button>
                <button type="button" class="btn btn-secondary" data-close-modal="ajukan-kembali-modal">Batal</button>
            </div>
        </form>
    </div>
</div>
