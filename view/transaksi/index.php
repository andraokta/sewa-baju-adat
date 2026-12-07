<section class="page-head">
    <div>
        <div class="page-kicker">Operasional Harian</div>
        <h1>Penyewaan &amp; Pengembalian</h1>
        <p class="page-lead">Konfirmasi pesanan online dari penyewa, catat transaksi di tempat, proses pengembalian beserta denda otomatis, dan cetak nota.</p>
    </div>
    <div class="head-actions">
        <button type="button" class="btn btn-primary" data-open-modal="sewa-modal" <?php echo empty($bajuTersedia) ? 'disabled' : ''; ?>>
            Catat Penyewaan Baru
        </button>
    </div>
</section>

<section class="surface" aria-label="Daftar transaksi penyewaan">
    <div class="surface-head">
        <div>
            <h2>Daftar Transaksi (<?php echo count($daftarTransaksi); ?>)</h2>
            <p class="surface-note">Pesanan online berstatus Menunggu Konfirmasi ditampilkan paling atas agar mudah diproses.</p>
        </div>
    </div>

    <form method="get" action="index.php" class="filter-bar">
        <input type="hidden" name="page" value="transaksi">
        <div class="field">
            <label for="cari-trx">Cari Transaksi</label>
            <input id="cari-trx" name="q" type="search" class="input" value="<?php echo e($keyword); ?>" placeholder="Kode, penyewa, baju, atau HP...">
        </div>
        <div class="field">
            <label for="filter-status">Status</label>
            <select id="filter-status" name="status" class="select">
                <option value="">Semua Status</option>
                <option value="Menunggu Konfirmasi" <?php echo $statusFilter === 'Menunggu Konfirmasi' ? 'selected' : ''; ?>>Menunggu Konfirmasi</option>
                <option value="Disewa" <?php echo $statusFilter === 'Disewa' ? 'selected' : ''; ?>>Sedang Disewa</option>
                <option value="Terlambat" <?php echo $statusFilter === 'Terlambat' ? 'selected' : ''; ?>>Terlambat</option>
                <option value="Dikembalikan" <?php echo $statusFilter === 'Dikembalikan' ? 'selected' : ''; ?>>Dikembalikan</option>
                <option value="Dibatalkan" <?php echo $statusFilter === 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
            </select>
        </div>
        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($keyword !== '' || $statusFilter !== ''): ?>
                <a href="index.php?page=transaksi" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if (empty($daftarTransaksi)): ?>
        <div class="empty-state">
            <h3>Belum Ada Transaksi Sesuai Filter</h3>
            <p>Tidak ditemukan transaksi penyewaan untuk kriteria yang dipilih.</p>
            <a href="index.php?page=transaksi" class="btn btn-secondary">Tampilkan Semua Transaksi</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode &amp; Penyewa</th>
                        <th>Busana &amp; Jadwal</th>
                        <th>Biaya &amp; Denda</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarTransaksi as $trx): ?>
                        <?php $telatAktif = $trx['status'] === 'Disewa' ? hitungHariTerlambat($trx['tgl_rencana_kembali']) : 0; ?>
                        <tr>
                            <td>
                                <span class="code-chip"><?php echo e($trx['kode_transaksi']); ?></span>
                                <div class="cell-title"><?php echo e($trx['nama_penyewa']); ?></div>
                                <div class="cell-sub"><?php echo e($trx['no_hp']); ?> | ID: <?php echo e($trx['no_identitas']); ?></div>
                            </td>
                            <td>
                                <div class="cell-title"><?php echo e($trx['nama_baju']); ?> (<?php echo (int) $trx['jumlah_sewa']; ?> unit)</div>
                                <div class="cell-sub tabular">
                                    Sewa: <?php echo e(formatTanggalIndo($trx['tgl_sewa'])); ?> | Batas: <?php echo e(formatTanggalIndo($trx['tgl_rencana_kembali'])); ?>
                                </div>
                                <?php if (!empty($trx['tgl_kembali_aktual'])): ?>
                                    <div class="cell-sub tabular">Kembali aktual: <?php echo e(formatTanggalIndo($trx['tgl_kembali_aktual'])); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="tabular">
                                <div class="cell-title"><?php echo formatRupiah($trx['total_bayar']); ?></div>
                                <div class="cell-sub">Sewa: <?php echo formatRupiah($trx['total_biaya_sewa']); ?> (<?php echo (int) $trx['lama_sewa']; ?> hari)</div>
                                <?php if ((int) $trx['total_denda'] > 0): ?>
                                    <div class="cell-sub">Denda: <?php echo formatRupiah($trx['total_denda']); ?> (<?php echo (int) $trx['hari_terlambat']; ?> hari)</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($trx['status'] === 'Menunggu Konfirmasi'): ?>
                                    <span class="badge badge-info">Menunggu Konfirmasi</span>
                                <?php elseif ($trx['status'] === 'Dikembalikan'): ?>
                                    <span class="badge badge-ok">Dikembalikan</span>
                                <?php elseif ($trx['status'] === 'Dibatalkan'): ?>
                                    <span class="badge badge-muted">Dibatalkan</span>
                                <?php elseif ($telatAktif > 0): ?>
                                    <span class="badge badge-err">Terlambat <?php echo $telatAktif; ?> hari</span>
                                <?php else: ?>
                                    <span class="badge badge-warn">Sedang Disewa</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <?php if ($trx['status'] === 'Menunggu Konfirmasi'): ?>
                                        <form method="post" action="controller/ctrl_transaksi.php">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                            <input type="hidden" name="aksi" value="konfirmasi">
                                            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">Konfirmasi Sewa</button>
                                        </form>
                                        <form method="post" action="controller/ctrl_transaksi.php" data-confirm="Tolak dan batalkan pesanan <?php echo e($trx['kode_transaksi']); ?>? Stok akan dipulihkan.">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                            <input type="hidden" name="aksi" value="tolak">
                                            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                        </form>
                                    <?php elseif ($trx['status'] === 'Disewa'): ?>
                                        <button
                                            type="button"
                                            class="btn btn-gold btn-sm"
                                            data-open-return
                                            data-id="<?php echo (int) $trx['id']; ?>"
                                            data-kode="<?php echo e($trx['kode_transaksi']); ?>"
                                            data-baju="<?php echo e($trx['nama_baju']); ?>"
                                            data-penyewa="<?php echo e($trx['nama_penyewa']); ?>"
                                            data-rencana="<?php echo e($trx['tgl_rencana_kembali']); ?>"
                                            data-jumlah="<?php echo (int) $trx['jumlah_sewa']; ?>"
                                            data-biaya="<?php echo (int) $trx['total_biaya_sewa']; ?>"
                                            data-denda="<?php echo (int) $trx['denda_satuan']; ?>"
                                        >
                                            Proses Kembali
                                        </button>
                                    <?php endif; ?>
                                    <a href="index.php?page=struk&amp;id=<?php echo (int) $trx['id']; ?>" class="btn btn-secondary btn-sm">Nota</a>
                                    <?php if ($trx['status'] !== 'Menunggu Konfirmasi'): ?>
                                        <form method="post" action="controller/ctrl_transaksi.php" data-confirm="Hapus transaksi <?php echo e($trx['kode_transaksi']); ?>? Jika masih disewa, stok akan dikembalikan.">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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

<div id="sewa-modal" class="modal-backdrop" hidden>
    <div class="modal-dialog modal-dialog--wide" role="dialog" aria-modal="true" aria-labelledby="sewa-modal-title">
        <div class="modal-head">
            <div>
                <h2 id="sewa-modal-title">Catat Penyewaan Baru (Di Tempat)</h2>
                <p class="surface-note">Stok baju berkurang otomatis saat transaksi disimpan.</p>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" data-close-modal="sewa-modal" aria-label="Tutup formulir penyewaan">Tutup</button>
        </div>

        <form method="post" action="controller/ctrl_transaksi.php" class="form-stack" data-loading>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="buat_sewa">

            <div class="field">
                <label for="baju_id">Pilih Baju Adat</label>
                <select id="baju_id" name="baju_id" class="select" required>
                    <option value="">Pilih koleksi yang tersedia...</option>
                    <?php foreach ($bajuTersedia as $baju): ?>
                        <option
                            value="<?php echo (int) $baju['id']; ?>"
                            data-harga="<?php echo (int) $baju['harga_sewa']; ?>"
                            data-stok="<?php echo (int) $baju['stok_tersedia']; ?>"
                        >
                            <?php echo e($baju['kode_baju']); ?> | <?php echo e($baju['nama_baju']); ?> (<?php echo e($baju['asal_daerah']); ?>, stok <?php echo (int) $baju['stok_tersedia']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <span id="est-stok-hint" class="field-hint">Pilih baju adat untuk melihat stok dan tarif.</span>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="nama_penyewa">Nama Penyewa</label>
                    <input id="nama_penyewa" name="nama_penyewa" type="text" class="input" required placeholder="Nama lengkap penyewa">
                </div>
                <div class="field">
                    <label for="no_hp">No. Telepon / WhatsApp</label>
                    <input id="no_hp" name="no_hp" type="tel" class="input" required placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="no_identitas">No. KTP / SIM / KTM</label>
                    <input id="no_identitas" name="no_identitas" type="text" class="input" required placeholder="Nomor identitas jaminan">
                </div>
                <div class="field">
                    <label for="alamat_penyewa">Alamat Penyewa</label>
                    <input id="alamat_penyewa" name="alamat_penyewa" type="text" class="input" placeholder="Kelurahan / Kecamatan">
                </div>
            </div>

            <div class="form-row-3">
                <div class="field">
                    <label for="tgl_sewa">Tanggal Sewa</label>
                    <input id="tgl_sewa" name="tgl_sewa" type="date" class="input tabular" required value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="field">
                    <label for="tgl_rencana_kembali">Rencana Kembali</label>
                    <input id="tgl_rencana_kembali" name="tgl_rencana_kembali" type="date" class="input tabular" required value="<?php echo date('Y-m-d', strtotime('+2 days')); ?>">
                </div>
                <div class="field">
                    <label for="jumlah_sewa">Jumlah Unit</label>
                    <input id="jumlah_sewa" name="jumlah_sewa" type="number" min="1" value="1" class="input tabular" required>
                </div>
            </div>

            <div class="field">
                <label for="catatan">Catatan Acara</label>
                <input id="catatan" name="catatan" type="text" class="input" placeholder="Misal: Wisuda / Lamaran">
            </div>

            <div class="estimate-box" aria-live="polite">
                <div class="estimate-row">
                    <span>Durasi &amp; Unit</span>
                    <span id="est-durasi" class="tabular">2 hari x 1 unit</span>
                </div>
                <div class="estimate-row">
                    <span>Tarif Sewa</span>
                    <span id="est-tarif" class="tabular">Rp 0 / hari</span>
                </div>
                <div class="estimate-row estimate-total">
                    <span>Estimasi Biaya Sewa</span>
                    <span id="est-total" class="tabular">Rp 0</span>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary" data-busy-text="Mencatat transaksi...">Catat Penyewaan</button>
                <button type="button" class="btn btn-secondary" data-close-modal="sewa-modal">Batal</button>
            </div>
        </form>
    </div>
</div>

<div id="return-modal" class="modal-backdrop" hidden>
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="return-modal-title">
        <div class="modal-head">
            <h2 id="return-modal-title">Proses Pengembalian Busana</h2>
            <button type="button" id="modal-close-btn" class="btn btn-secondary btn-sm" aria-label="Tutup dialog pengembalian">Tutup</button>
        </div>

        <p class="surface-note" style="margin-bottom: 1rem;">
            Kode <strong id="modal-kode-trx"></strong> untuk <strong id="modal-nama-penyewa"></strong> (<span id="modal-nama-baju"></span>). Batas kembali: <span id="modal-tgl-rencana" class="tabular"></span>.
        </p>

        <form method="post" action="controller/ctrl_transaksi.php" class="form-stack" data-loading>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="kembalikan">
            <input type="hidden" id="modal-transaksi-id" name="transaksi_id" value="">

            <div class="field">
                <label for="tgl_kembali_aktual">Tanggal Pengembalian Aktual</label>
                <input id="tgl_kembali_aktual" name="tgl_kembali_aktual" type="date" class="input tabular" required value="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="field">
                <label for="catatan_kembali">Kondisi Busana Saat Kembali</label>
                <input id="catatan_kembali" name="catatan_kembali" type="text" class="input" placeholder="Misal: Lengkap dan rapi">
            </div>

            <div class="estimate-box" aria-live="polite">
                <div class="estimate-row">
                    <span>Keterlambatan</span>
                    <span id="modal-est-terlambat" class="tabular">0 hari</span>
                </div>
                <div class="estimate-row">
                    <span>Estimasi Denda</span>
                    <span id="modal-est-denda" class="tabular">Rp 0</span>
                </div>
                <div class="estimate-row estimate-total">
                    <span>Total Akhir (Sewa + Denda)</span>
                    <span id="modal-est-total" class="tabular">Rp 0</span>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary" data-busy-text="Menyimpan pengembalian...">Selesaikan Pengembalian</button>
                <button type="button" id="modal-cancel-btn" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>
