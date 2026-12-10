<section class="page-head">
    <div>
        <div class="page-kicker">Operasional Harian</div>
        <h1>Penyewaan &amp; Pengembalian</h1>
        <p class="page-lead">Alur ringkas 3 langkah: Setujui pesanan (resi kurir dibuat otomatis), pantau masa sewa, lalu klik Selesai / Kembali untuk hitung denda &amp; pelunasan.</p>
    </div>
    <div class="head-actions">
        <?php if ($showTambahSewa || $trxKembali): ?>
            <a href="index.php?page=transaksi" class="btn btn-secondary">Tutup Formulir</a>
        <?php endif; ?>
        <?php if (!empty($bajuTersedia)): ?>
            <a href="index.php?page=transaksi&amp;tambah=1#form-sewa" class="btn btn-primary">Catat Penyewaan Baru</a>
        <?php else: ?>
            <span class="btn btn-secondary" aria-disabled="true">Stok Kosong</span>
        <?php endif; ?>
    </div>
</section>

<?php if ($showTambahSewa && !empty($bajuTersedia)): ?>
    <section id="form-sewa" class="surface surface-elevated" style="margin-bottom: 1.5rem;" aria-labelledby="sewa-form-title">
        <div class="surface-head">
            <div>
                <h2 id="sewa-form-title">Catat Penyewaan Baru</h2>
                <p class="surface-note">Stok baju berkurang otomatis dan rincian biaya, ongkir, serta DP langsung dihitung oleh PHP.</p>
            </div>
            <a href="index.php?page=transaksi" class="btn btn-secondary btn-sm">Tutup</a>
        </div>

        <form method="post" action="controller/ctrl_transaksi.php" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="buat_sewa">

            <div class="form-row-2">
                <div class="field">
                    <label for="baju_id">Pilih Baju Adat</label>
                    <select id="baju_id" name="baju_id" class="select" required>
                        <option value="">Pilih koleksi yang tersedia...</option>
                        <?php foreach ($bajuTersedia as $baju): ?>
                            <option value="<?php echo (int) $baju['id']; ?>">
                                <?php echo e($baju['kode_baju']); ?> | <?php echo e($baju['nama_baju']); ?> (<?php echo e($baju['ukuran']); ?>, <?php echo formatRupiah($baju['harga_sewa']); ?>/hari, stok <?php echo (int) $baju['stok_tersedia']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="ukuran_dipilih">Pilih Ukuran Busana</label>
                    <select id="ukuran_dipilih" name="ukuran_dipilih" class="select">
                        <option value="">Otomatis (Ukuran Pertama Baju)</option>
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                        <option value="All Size">All Size</option>
                    </select>
                    <span class="field-hint">Sesuaikan dengan daftar ukuran baju yang dipilih di sebelah kiri.</span>
                </div>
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
                    <label for="alamat_penyewa">Alamat Penyewa / Pengiriman</label>
                    <input id="alamat_penyewa" name="alamat_penyewa" type="text" class="input" placeholder="Wajib diisi jika Dikirim">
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

            <div class="form-row-2">
                <div class="field">
                    <span class="field-label">Metode Pengambilan</span>
                    <div class="radio-group" role="radiogroup" aria-label="Metode pengambilan busana">
                        <label class="radio-option">
                            <input type="radio" name="metode_pengambilan" value="Ambil di Tempat" checked>
                            <span>Ambil di Tempat (Rp 0)</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="metode_pengambilan" value="Dikirim">
                            <span>Dikirim (+ Rp 25.000)</span>
                        </label>
                    </div>
                </div>

                <div class="field">
                    <label for="nominal_dp">Nominal DP / Uang Muka (Rp)</label>
                    <input id="nominal_dp" name="nominal_dp" type="number" min="0" step="5000" class="input tabular" placeholder="Kosongkan untuk otomatis DP 50%">
                    <span class="field-hint">Isi nominal DP atau biarkan kosong untuk otomatis 50% oleh PHP.</span>
                </div>
            </div>

            <div class="field">
                <label for="catatan">Catatan Acara</label>
                <input id="catatan" name="catatan" type="text" class="input" placeholder="Misal: Wisuda / Lamaran">
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Catat Penyewaan</button>
                <a href="index.php?page=transaksi" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </section>
<?php endif; ?>

<?php if ($trxKembali): ?>
    <?php
    $telatCalc = hitungHariTerlambat($trxKembali['tgl_rencana_kembali'], $tglKembaliPreview);
    $dendaCalc = $telatCalc * (int) $trxKembali['denda_satuan'] * (int) $trxKembali['jumlah_sewa'];
    $totalAkhirCalc = (int) $trxKembali['total_biaya_sewa'] + (int) ($trxKembali['ongkir'] ?? 0) + $dendaCalc;
    $dpCalc = (int) ($trxKembali['nominal_dp'] ?? 0);
    $sisaCalc = max(0, $totalAkhirCalc - $dpCalc);
    ?>
    <section id="form-kembali" class="surface surface-elevated" style="margin-bottom: 1.5rem;" aria-labelledby="return-form-title">
        <div class="surface-head">
            <div>
                <h2 id="return-form-title">Proses Pengembalian &amp; Pelunasan</h2>
                <p class="surface-note">
                    Kode <strong><?php echo e($trxKembali['kode_transaksi']); ?></strong> untuk <strong><?php echo e($trxKembali['nama_penyewa']); ?></strong> (<?php echo e($trxKembali['nama_baju']); ?>). Batas kembali: <span class="tabular"><?php echo e(formatTanggalIndo($trxKembali['tgl_rencana_kembali'])); ?></span>.
                </p>
            </div>
            <a href="index.php?page=transaksi" class="btn btn-secondary btn-sm">Tutup</a>
        </div>

        <form method="post" action="controller/ctrl_transaksi.php" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="kembalikan">
            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trxKembali['id']; ?>">

            <div class="form-row-2">
                <div class="field">
                    <label for="tgl_kembali_aktual">Tanggal Pengembalian Aktual</label>
                    <input id="tgl_kembali_aktual" name="tgl_kembali_aktual" type="date" class="input tabular" required value="<?php echo e($tglKembaliPreview); ?>">
                </div>
                <div class="field">
                    <label for="catatan_kembali">Kondisi Busana Saat Kembali</label>
                    <input id="catatan_kembali" name="catatan_kembali" type="text" class="input" placeholder="Misal: Lengkap dan rapi">
                </div>
            </div>

            <div class="estimate-box">
                <div class="estimate-row">
                    <span>Keterlambatan (per <?php echo e(formatTanggalIndo($tglKembaliPreview)); ?>)</span>
                    <span class="tabular"><?php echo $telatCalc > 0 ? $telatCalc . ' hari terlambat' : 'Tepat waktu (0 hari)'; ?></span>
                </div>
                <div class="estimate-row">
                    <span>Estimasi Denda</span>
                    <span class="tabular"><?php echo formatRupiah($dendaCalc); ?></span>
                </div>
                <div class="estimate-row">
                    <span>Total Akhir (Sewa + Ongkir + Denda)</span>
                    <span class="tabular"><?php echo formatRupiah($totalAkhirCalc); ?></span>
                </div>
                <div class="estimate-row">
                    <span>DP Sudah Dibayar</span>
                    <span class="tabular"><?php echo formatRupiah($dpCalc); ?></span>
                </div>
                <div class="estimate-row estimate-total">
                    <span>Sisa Pelunasan Saat Kembali</span>
                    <span class="tabular"><?php echo formatRupiah($sisaCalc); ?></span>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Selesaikan &amp; Lunasi</button>
                <a href="index.php?page=transaksi" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </section>
<?php endif; ?>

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
                        <th>Busana &amp; Pengambilan</th>
                        <th>DP, Sisa &amp; Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarTransaksi as $trx): ?>
                        <?php
                        $telatAktif = $trx['status'] === 'Disewa' ? hitungHariTerlambat($trx['tgl_rencana_kembali']) : 0;
                        $estDendaBerjalan = $telatAktif * (int) $trx['denda_satuan'] * (int) $trx['jumlah_sewa'];
                        $statusBayar = (string) ($trx['status_pembayaran'] ?? 'DP Dibayar');
                        $sisaBayar = (int) ($trx['sisa_bayar'] ?? 0);
                        ?>
                        <tr>
                            <td>
                                <span class="code-chip"><?php echo e($trx['kode_transaksi']); ?></span>
                                <div class="cell-title"><?php echo e($trx['nama_penyewa']); ?></div>
                                <div class="cell-sub"><?php echo e($trx['no_hp']); ?> | ID: <?php echo e($trx['no_identitas']); ?></div>
                            </td>
                            <td>
                                <div class="cell-title"><?php echo e($trx['nama_baju']); ?> (<?php echo (int) $trx['jumlah_sewa']; ?> unit)</div>
                                <div class="cell-sub">Ukuran: <strong><?php echo e($trx['ukuran_dipilih'] ?? ($trx['ukuran'] ?? 'All Size')); ?></strong></div>
                                <div class="cell-sub tabular">
                                    <?php echo e(formatTanggalIndo($trx['tgl_sewa'])); ?> s.d. <?php echo e(formatTanggalIndo($trx['tgl_rencana_kembali'])); ?> (<?php echo (int) $trx['lama_sewa']; ?> hari)
                                </div>
                                <div class="cell-sub">
                                    <strong><?php echo e($trx['metode_pengambilan'] ?? 'Ambil di Tempat'); ?></strong>
                                    <?php if ((int) ($trx['ongkir'] ?? 0) > 0): ?>
                                        (+<?php echo formatRupiah($trx['ongkir']); ?>)
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($trx['no_resi'])): ?>
                                    <div class="cell-sub">Resi: <span class="code-chip"><?php echo e($trx['no_resi']); ?></span></div>
                                <?php endif; ?>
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
                                    <div class="cell-sub">Denda: <?php echo formatRupiah($trx['total_denda']); ?> (<?php echo (int) $trx['hari_terlambat']; ?> hari)</div>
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
                                <?php elseif ($telatAktif > 0): ?>
                                    <span class="badge badge-err">Terlambat <?php echo $telatAktif; ?> hari</span>
                                <?php else: ?>
                                    <span class="badge badge-warn">Sedang Disewa</span>
                                <?php endif; ?>
                                <div class="cell-sub" style="margin-top: 0.25rem;">
                                    Bayar: <strong><?php echo e($statusBayar); ?></strong>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <?php if ($trx['status'] === 'Menunggu Konfirmasi'): ?>
                                        <form method="post" action="controller/ctrl_transaksi.php">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                            <input type="hidden" name="aksi" value="konfirmasi">
                                            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                                        </form>
                                        <form method="post" action="controller/ctrl_transaksi.php">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                            <input type="hidden" name="aksi" value="tolak">
                                            <input type="hidden" name="transaksi_id" value="<?php echo (int) $trx['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                        </form>
                                    <?php elseif ($trx['status'] === 'Disewa'): ?>
                                        <a href="index.php?page=transaksi&amp;kembali=<?php echo (int) $trx['id']; ?>#form-kembali" class="btn btn-gold btn-sm">Selesai / Kembali</a>
                                    <?php endif; ?>

                                    <a href="index.php?page=struk&amp;id=<?php echo (int) $trx['id']; ?>" class="btn btn-secondary btn-sm">Nota</a>

                                    <?php if (in_array($trx['status'], ['Dikembalikan', 'Dibatalkan'], true)): ?>
                                        <form method="post" action="controller/ctrl_transaksi.php">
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
