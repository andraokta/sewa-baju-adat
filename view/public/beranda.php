<section class="page-head">
    <div>
        <div class="page-kicker">Koleksi Studio Wastra</div>
        <h1>Katalog Baju Adat Nusantara</h1>
        <p class="page-lead">Pilih busana adat sesuai daerah dan acara Anda. Mendukung pembayaran DP 50% atau lunas, serta pilihan diambil di studio atau dikirim via kurir.</p>
    </div>
    <div class="head-actions">
        <?php if (isCustomer()): ?>
            <a href="index.php?page=pesanan_saya" class="btn btn-primary">Lihat Pesanan Saya</a>
        <?php elseif (isAdmin()): ?>
            <a href="index.php?page=dashboard" class="btn btn-primary">Kembali ke Panel Admin</a>
        <?php else: ?>
            <a href="index.php?page=register" class="btn btn-primary">Daftar untuk Memesan</a>
            <a href="index.php?page=login" class="btn btn-secondary">Masuk Akun</a>
        <?php endif; ?>
    </div>
</section>

<section class="surface" aria-label="Pencarian katalog">
    <form method="get" action="index.php" class="filter-bar" style="margin-bottom: 0;">
        <input type="hidden" name="page" value="beranda">
        <div class="field">
            <label for="pub-q">Cari Busana atau Daerah</label>
            <input id="pub-q" name="q" type="search" class="input" value="<?php echo e($keyword); ?>" placeholder="Contoh: Kebaya, Bali, Minangkabau, Betawi...">
        </div>
        <div class="field">
            <label for="pub-kat">Kategori</label>
            <select id="pub-kat" name="kategori" class="select">
                <option value="">Semua Kategori</option>
                <?php foreach (['Wanita', 'Pria', 'Pasangan', 'Anak'] as $kat): ?>
                    <option value="<?php echo e($kat); ?>" <?php echo $filterKategori === $kat ? 'selected' : ''; ?>><?php echo e($kat); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Cari Koleksi</button>
            <?php if ($keyword !== '' || $filterKategori !== ''): ?>
                <a href="index.php?page=beranda" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="section-gap" aria-label="Daftar baju adat">
    <?php if (empty($daftarBaju)): ?>
        <div class="empty-state">
            <h3>Koleksi Tidak Ditemukan</h3>
            <p>Belum ada baju adat yang sesuai dengan pencarian atau kategori pilihan Anda.</p>
            <a href="index.php?page=beranda" class="btn btn-secondary">Tampilkan Semua Koleksi</a>
        </div>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($daftarBaju as $idx => $baju): ?>
                <?php
                $stok = (int) $baju['stok_tersedia'];
                $gambarPath = !empty($baju['gambar']) && file_exists(__DIR__ . '/../../' . $baju['gambar']) ? $baju['gambar'] : null;
                ?>
                <article class="catalog-card">
                    <div class="catalog-media">
                        <?php if ($gambarPath): ?>
                            <img
                                src="<?php echo e(assetUrl($gambarPath)); ?>"
                                alt="Foto busana adat <?php echo e($baju['nama_baju']); ?> dari <?php echo e($baju['asal_daerah']); ?>"
                                width="800"
                                height="600"
                                class="catalog-img"
                                <?php echo $idx < 3 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
                            >
                        <?php else: ?>
                            <div class="catalog-img-fallback" aria-hidden="true">
                                <span><?php echo e($baju['asal_daerah']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="catalog-body">
                        <div class="catalog-card-top">
                            <div>
                                <div class="catalog-region"><?php echo e($baju['asal_daerah']); ?></div>
                                <h2><?php echo e($baju['nama_baju']); ?></h2>
                            </div>
                            <span class="code-chip"><?php echo e($baju['kode_baju']); ?></span>
                        </div>

                        <div class="catalog-meta-row">
                            <span class="catalog-tag"><?php echo e($baju['kategori']); ?></span>
                            <span class="catalog-tag">Ukuran: <?php echo e($baju['ukuran']); ?></span>
                            <?php if ($stok === 0): ?>
                                <span class="badge badge-err">Stok Habis</span>
                            <?php elseif ($stok <= 2): ?>
                                <span class="badge badge-warn">Tersisa <?php echo $stok; ?> unit</span>
                            <?php else: ?>
                                <span class="badge badge-ok">Tersedia <?php echo $stok; ?> unit</span>
                            <?php endif; ?>
                        </div>

                        <p class="catalog-desc">
                            <?php echo e($baju['deskripsi'] ?: 'Busana adat lengkap siap sewa dari koleksi studio Wastra.'); ?>
                        </p>

                        <div class="catalog-price-bar">
                            <div>
                                <div class="catalog-price tabular"><?php echo formatRupiah($baju['harga_sewa']); ?> <span>/ hari</span></div>
                                <div class="cell-sub tabular">Denda telat: <?php echo formatRupiah($baju['denda_per_hari']); ?> / hari</div>
                            </div>

                            <?php if ($stok <= 0): ?>
                                <span class="btn btn-secondary" aria-disabled="true">Stok Habis</span>
                            <?php elseif (isCustomer()): ?>
                                <a href="index.php?page=beranda&amp;pesan=<?php echo (int) $baju['id']; ?>#form-pesan" class="btn btn-primary">
                                    Pesan Baju Ini
                                </a>
                            <?php elseif (isAdmin()): ?>
                                <a href="index.php?page=katalog&amp;edit=<?php echo (int) $baju['id']; ?>" class="btn btn-secondary">Kelola</a>
                            <?php else: ?>
                                <a href="index.php?page=login&amp;pesan=<?php echo (int) $baju['id']; ?>" class="btn btn-primary">Pesan Baju Ini</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php if (isCustomer() && $bajuDipilih && (int) $bajuDipilih['stok_tersedia'] > 0): ?>
    <?php
    $initHarga = (int) ($bajuDipilih['harga_sewa'] ?? 0);
    $initSewa = $initHarga * 2;
    $initDp = (int) round($initSewa * 0.5);
    $initSisa = $initSewa - $initDp;
    ?>
    <section id="form-pesan" class="surface surface-elevated section-gap" aria-labelledby="order-modal-title">
        <div class="surface-head">
            <div>
                <h2 id="order-modal-title">Ajukan Pemesanan Baju Adat</h2>
                <p class="surface-note">
                    <strong><?php echo e($bajuDipilih['nama_baju']); ?></strong>
                    (<?php echo e($bajuDipilih['asal_daerah']); ?> | <?php echo formatRupiah($initHarga); ?>/hari)
                </p>
            </div>
            <a href="index.php?page=beranda" class="btn btn-secondary btn-sm">Tutup Formulir</a>
        </div>

        <form method="post" action="controller/ctrl_transaksi.php" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="pesan_customer">
            <input type="hidden" name="baju_id" value="<?php echo (int) $bajuDipilih['id']; ?>">

            <div class="form-row-2">
                <div class="field">
                    <label for="ord-nama">Nama Penyewa</label>
                    <input id="ord-nama" name="nama_penyewa" type="text" class="input" required value="<?php echo e($_SESSION['user']['nama_lengkap'] ?? ''); ?>">
                </div>
                <div class="field">
                    <label for="ord-hp">No. WhatsApp</label>
                    <input id="ord-hp" name="no_hp" type="tel" class="input" required value="<?php echo e($_SESSION['user']['no_hp'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="ord-ktp">No. KTP / SIM / KTM (Jaminan)</label>
                    <input id="ord-ktp" name="no_identitas" type="text" class="input" required value="<?php echo e($_SESSION['user']['no_identitas'] ?? ''); ?>">
                </div>
                <div class="field">
                    <label for="ord-ukuran">Pilih Ukuran Busana</label>
                    <select id="ord-ukuran" name="ukuran_dipilih" class="select" required>
                        <?php foreach (parseDaftarUkuran($bajuDipilih['ukuran'] ?? 'All Size') as $uk): ?>
                            <option value="<?php echo e($uk); ?>"><?php echo e($uk); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="field-hint">Tersedia ukuran: <?php echo e($bajuDipilih['ukuran'] ?? 'All Size'); ?>.</span>
                </div>
            </div>

            <div class="form-row-3">
                <div class="field">
                    <label for="ord-jumlah">Jumlah Unit</label>
                    <input id="ord-jumlah" name="jumlah_sewa" type="number" min="1" max="<?php echo (int) $bajuDipilih['stok_tersedia']; ?>" value="1" class="input tabular" required>
                    <span class="field-hint">Tersedia <?php echo (int) $bajuDipilih['stok_tersedia']; ?> unit.</span>
                </div>
                <div class="field">
                    <label for="ord-tgl-sewa">Tanggal Mulai Sewa</label>
                    <input id="ord-tgl-sewa" name="tgl_sewa" type="date" class="input tabular" required value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="field">
                    <label for="ord-tgl-kembali">Tanggal Rencana Kembali</label>
                    <input id="ord-tgl-kembali" name="tgl_rencana_kembali" type="date" class="input tabular" required value="<?php echo date('Y-m-d', strtotime('+2 days')); ?>">
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <span class="field-label">Metode Pengambilan</span>
                    <div class="radio-group" role="radiogroup" aria-label="Metode pengambilan busana">
                        <label class="radio-option">
                            <input type="radio" name="metode_pengambilan" value="Ambil di Tempat" checked>
                            <span>Ambil di Tempat (Gratis)</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="metode_pengambilan" value="Dikirim">
                            <span>Dikirim (+ Rp 25.000)</span>
                        </label>
                    </div>
                </div>

                <div class="field">
                    <span class="field-label">Pilihan Pembayaran Awal</span>
                    <div class="radio-group" role="radiogroup" aria-label="Pilihan pembayaran awal">
                        <label class="radio-option">
                            <input type="radio" name="opsi_bayar" value="dp50" checked>
                            <span>DP 50%</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="opsi_bayar" value="lunas">
                            <span>Bayar Lunas 100%</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="ord-alamat">Alamat Penyewa / Pengiriman</label>
                    <input id="ord-alamat" name="alamat_penyewa" type="text" class="input" value="<?php echo e($_SESSION['user']['alamat'] ?? ''); ?>" placeholder="Wajib diisi lengkap jika memilih Dikirim">
                </div>
                <div class="field">
                    <label for="ord-catatan">Catatan Acara (Opsional)</label>
                    <input id="ord-catatan" name="catatan" type="text" class="input" placeholder="Misal: Untuk wisuda hari Sabtu">
                </div>
            </div>

            <div class="field">
                <label for="ord-metode-dp">Metode Pembayaran Awal</label>
                <select id="ord-metode-dp" name="metode_dp" class="select">
                    <option value="Transfer BCA">Transfer Bank (BCA 7120-8891-00)</option>
                    <option value="QRIS">QRIS Studio Wastra</option>
                    <option value="Tunai">Tunai di Studio</option>
                </select>
                <span class="field-hint">Total biaya, ongkir, DP 50%, dan kode referensi dihitung otomatis oleh PHP saat pesanan dikirim.</span>
            </div>

            <div class="estimate-box">
                <div class="estimate-row">
                    <span>Tarif Sewa per Hari</span>
                    <span class="tabular"><?php echo formatRupiah($initHarga); ?> / unit / hari</span>
                </div>
                <div class="estimate-row">
                    <span>Simulasi 2 Hari x 1 Unit (Ambil di Tempat)</span>
                    <span class="tabular"><?php echo formatRupiah($initSewa); ?></span>
                </div>
                <div class="estimate-row">
                    <span>Tambahan Ongkir jika Dikirim</span>
                    <span class="tabular">+ <?php echo formatRupiah(ONGKIR_KIRIM); ?></span>
                </div>
                <div class="estimate-row estimate-total">
                    <span>Simulasi DP 50% / Sisa Bayar (2 Hari)</span>
                    <span class="tabular"><?php echo formatRupiah($initDp); ?> / <?php echo formatRupiah($initSisa); ?></span>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Kirim Pesanan Sewa</button>
                <a href="index.php?page=beranda" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </section>
<?php endif; ?>
