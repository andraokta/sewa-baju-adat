<section class="page-head">
    <div>
        <div class="page-kicker">Inventaris Busana</div>
        <h1>Katalog Baju Adat</h1>
        <p class="page-lead">Kelola seluruh koleksi busana adat Nusantara beserta foto katalog, stok, dan tarif harian.</p>
    </div>
    <div class="head-actions">
        <?php if ($bajuEdit): ?>
            <a href="index.php?page=katalog" class="btn btn-secondary">Batal Ubah</a>
        <?php endif; ?>
        <button type="button" class="btn btn-primary" data-open-modal="katalog-modal">Tambah Baju Adat</button>
    </div>
</section>

<?php if ($bajuEdit): ?>
    <section class="surface surface-elevated" style="margin-bottom: 1.5rem;" aria-label="Formulir ubah baju adat">
        <div class="surface-head">
            <div>
                <h2>Ubah Data Baju Adat (<?php echo e($bajuEdit['kode_baju']); ?>)</h2>
                <p class="surface-note">Sedang disewa: <?php echo max(0, (int) $bajuEdit['stok_total'] - (int) $bajuEdit['stok_tersedia']); ?> unit. Stok total tidak boleh di bawah jumlah yang sedang disewa.</p>
            </div>
            <a href="index.php?page=katalog" class="btn btn-secondary btn-sm">Tutup Form Ubah</a>
        </div>

        <form method="post" action="controller/ctrl_baju.php" enctype="multipart/form-data" class="form-stack" data-loading>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="ubah">
            <input type="hidden" name="id" value="<?php echo (int) $bajuEdit['id']; ?>">

            <div class="form-row-3">
                <div class="field">
                    <label for="edit_kode_baju">Kode Baju</label>
                    <input id="edit_kode_baju" name="kode_baju" type="text" class="input" value="<?php echo e($bajuEdit['kode_baju']); ?>" readonly>
                </div>
                <div class="field">
                    <label for="edit_nama_baju">Nama Baju Adat</label>
                    <input id="edit_nama_baju" name="nama_baju" type="text" class="input" required value="<?php echo e($bajuEdit['nama_baju']); ?>">
                </div>
                <div class="field">
                    <label for="edit_asal_daerah">Asal Daerah</label>
                    <input id="edit_asal_daerah" name="asal_daerah" type="text" class="input" required value="<?php echo e($bajuEdit['asal_daerah']); ?>">
                </div>
            </div>

            <div class="form-row-3">
                <div class="field">
                    <label for="edit_kategori">Kategori Busana</label>
                    <select id="edit_kategori" name="kategori" class="select">
                        <?php foreach (['Wanita', 'Pria', 'Pasangan', 'Anak'] as $kat): ?>
                            <option value="<?php echo e($kat); ?>" <?php echo $bajuEdit['kategori'] === $kat ? 'selected' : ''; ?>><?php echo e($kat); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="edit_ukuran">Ukuran Tersedia</label>
                    <input id="edit_ukuran" name="ukuran" type="text" maxlength="40" class="input" required value="<?php echo e($bajuEdit['ukuran']); ?>" placeholder="S / M / L / XL atau All Size">
                    <span class="field-hint">Pisahkan dengan / untuk beberapa opsi ukuran.</span>
                </div>
                <div class="field">
                    <label for="edit_stok_total">Stok Total (Unit)</label>
                    <input id="edit_stok_total" name="stok_total" type="number" min="1" class="input tabular" required value="<?php echo (int) $bajuEdit['stok_total']; ?>">
                </div>
            </div>

            <div class="form-row-3">
                <div class="field">
                    <label for="edit_harga_sewa">Tarif Sewa / Hari (Rp)</label>
                    <input id="edit_harga_sewa" name="harga_sewa" type="number" min="1000" step="1000" class="input tabular" required value="<?php echo (int) $bajuEdit['harga_sewa']; ?>">
                </div>
                <div class="field">
                    <label for="edit_denda_per_hari">Denda / Hari (Rp)</label>
                    <input id="edit_denda_per_hari" name="denda_per_hari" type="number" min="0" step="1000" class="input tabular" required value="<?php echo (int) $bajuEdit['denda_per_hari']; ?>">
                </div>
                <div class="field">
                    <label for="edit_gambar">Ganti Foto Baju (JPG/PNG/WEBP, maks 2MB)</label>
                    <input id="edit_gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" class="input">
                    <?php if (!empty($bajuEdit['gambar'])): ?>
                        <span class="field-hint">Foto saat ini tersimpan. Biarkan kosong jika tidak diganti.</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="field">
                <label for="edit_deskripsi">Kelengkapan &amp; Catatan</label>
                <textarea id="edit_deskripsi" name="deskripsi" class="textarea"><?php echo e($bajuEdit['deskripsi']); ?></textarea>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary" data-busy-text="Menyimpan perubahan...">Simpan Perubahan</button>
                <a href="index.php?page=katalog" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </section>
<?php endif; ?>

<section class="surface" aria-label="Daftar koleksi baju adat">
    <div class="surface-head">
        <div>
            <h2>Daftar Koleksi (<?php echo count($daftarBaju); ?>)</h2>
            <p class="surface-note">Cari berdasarkan kode, nama baju adat, atau asal daerah.</p>
        </div>
    </div>

    <form method="get" action="index.php" class="filter-bar">
        <input type="hidden" name="page" value="katalog">
        <div class="field">
            <label for="cari-katalog">Kata Kunci</label>
            <input id="cari-katalog" name="q" type="search" class="input" value="<?php echo e($keyword); ?>" placeholder="Cari kode, nama baju, atau asal daerah...">
        </div>
        <div class="field">
            <label for="filter-kategori">Kategori</label>
            <select id="filter-kategori" name="kategori" class="select">
                <option value="">Semua Kategori</option>
                <?php foreach (['Wanita', 'Pria', 'Pasangan', 'Anak'] as $kat): ?>
                    <option value="<?php echo e($kat); ?>" <?php echo $filterKategori === $kat ? 'selected' : ''; ?>><?php echo e($kat); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($keyword !== '' || $filterKategori !== ''): ?>
                <a href="index.php?page=katalog" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if (empty($daftarBaju)): ?>
        <div class="empty-state">
            <h3>Data Baju Adat Tidak Ditemukan</h3>
            <p>Belum ada koleksi yang sesuai dengan kata kunci atau filter yang dipilih.</p>
            <a href="index.php?page=katalog" class="btn btn-secondary">Tampilkan Semua Koleksi</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Foto &amp; Nama Busana</th>
                        <th>Kategori &amp; Ukuran</th>
                        <th>Stok</th>
                        <th>Tarif &amp; Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarBaju as $baju): ?>
                        <?php $thumbPath = !empty($baju['gambar']) && file_exists(__DIR__ . '/../../' . $baju['gambar']) ? $baju['gambar'] : null; ?>
                        <tr>
                            <td>
                                <div class="media-cell">
                                    <?php if ($thumbPath): ?>
                                        <img
                                            src="<?php echo e(assetUrl($thumbPath)); ?>"
                                            alt="Foto <?php echo e($baju['nama_baju']); ?>"
                                            width="64"
                                            height="48"
                                            class="table-thumb"
                                            loading="lazy"
                                        >
                                    <?php else: ?>
                                        <div class="table-thumb-empty" aria-hidden="true">Foto</div>
                                    <?php endif; ?>
                                    <div>
                                        <span class="code-chip"><?php echo e($baju['kode_baju']); ?></span>
                                        <div class="cell-title"><?php echo e($baju['nama_baju']); ?></div>
                                        <div class="cell-sub"><?php echo e($baju['asal_daerah']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="cell-title"><?php echo e($baju['kategori']); ?></div>
                                <div class="cell-sub">Ukuran: <?php echo e($baju['ukuran']); ?></div>
                            </td>
                            <td class="tabular">
                                <?php if ((int) $baju['stok_tersedia'] === 0): ?>
                                    <span class="badge badge-err">Habis (0/<?php echo (int) $baju['stok_total']; ?>)</span>
                                <?php elseif ((int) $baju['stok_tersedia'] <= 2): ?>
                                    <span class="badge badge-warn">Tersedia <?php echo (int) $baju['stok_tersedia']; ?>/<?php echo (int) $baju['stok_total']; ?></span>
                                <?php else: ?>
                                    <span class="badge badge-ok">Tersedia <?php echo (int) $baju['stok_tersedia']; ?>/<?php echo (int) $baju['stok_total']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="tabular">
                                <div class="cell-title"><?php echo formatRupiah($baju['harga_sewa']); ?> / hari</div>
                                <div class="cell-sub">Denda: <?php echo formatRupiah($baju['denda_per_hari']); ?> / hari</div>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="index.php?page=katalog&amp;edit=<?php echo (int) $baju['id']; ?>" class="btn btn-secondary btn-sm">Ubah</a>
                                    <form method="post" action="controller/ctrl_baju.php" data-confirm="Hapus baju adat <?php echo e($baju['nama_baju']); ?> dari katalog?">
                                        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="<?php echo (int) $baju['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<div id="katalog-modal" class="modal-backdrop" hidden>
    <div class="modal-dialog modal-dialog--wide" role="dialog" aria-modal="true" aria-labelledby="katalog-modal-title">
        <div class="modal-head">
            <div>
                <h2 id="katalog-modal-title">Tambah Baju Adat Baru</h2>
                <p class="surface-note">Kosongkan kolom kode untuk generate otomatis dari asal daerah dan nama baju.</p>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" data-close-modal="katalog-modal" aria-label="Tutup formulir tambah baju">Tutup</button>
        </div>

        <form method="post" action="controller/ctrl_baju.php" enctype="multipart/form-data" class="form-stack" data-loading>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="aksi" value="tambah">

            <div class="form-row-2">
                <div class="field">
                    <label for="kode_baju">Kode Baju (Opsional)</label>
                    <input id="kode_baju" name="kode_baju" type="text" class="input" placeholder="Otomatis, misal JT-KK-09">
                </div>
                <div class="field">
                    <label for="nama_baju">Nama Baju Adat</label>
                    <input id="nama_baju" name="nama_baju" type="text" class="input" required placeholder="Contoh: Kebaya Kutubaru Solo">
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="asal_daerah">Asal Daerah</label>
                    <input id="asal_daerah" name="asal_daerah" type="text" class="input" required placeholder="Contoh: Jawa Tengah">
                </div>
                <div class="field">
                    <label for="ukuran">Ukuran Tersedia</label>
                    <input id="ukuran" name="ukuran" type="text" maxlength="40" class="input" required value="S / M / L / XL" placeholder="S / M / L / XL atau All Size">
                    <span class="field-hint">Pisahkan dengan / untuk pilihan ukuran saat sewa.</span>
                </div>
            </div>

            <div class="field">
                <span class="field-label">Kategori Busana</span>
                <div class="radio-group" role="radiogroup" aria-label="Kategori busana">
                    <?php foreach (['Wanita', 'Pria', 'Pasangan', 'Anak'] as $kat): ?>
                        <label class="radio-option">
                            <input type="radio" name="kategori" value="<?php echo e($kat); ?>" <?php echo $kat === 'Wanita' ? 'checked' : ''; ?>>
                            <span><?php echo e($kat); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-row-3">
                <div class="field">
                    <label for="stok_total">Stok Total (Unit)</label>
                    <input id="stok_total" name="stok_total" type="number" min="1" class="input tabular" required value="1">
                </div>
                <div class="field">
                    <label for="harga_sewa">Tarif / Hari (Rp)</label>
                    <input id="harga_sewa" name="harga_sewa" type="number" min="1000" step="1000" class="input tabular" required value="150000">
                </div>
                <div class="field">
                    <label for="denda_per_hari">Denda / Hari (Rp)</label>
                    <input id="denda_per_hari" name="denda_per_hari" type="number" min="0" step="1000" class="input tabular" required value="30000">
                </div>
            </div>

            <div class="field">
                <label for="gambar_baru">Foto Baju Adat (JPG/PNG/WEBP, maks 2MB)</label>
                <input id="gambar_baru" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" class="input">
            </div>

            <div class="field">
                <label for="deskripsi">Kelengkapan &amp; Catatan</label>
                <textarea id="deskripsi" name="deskripsi" class="textarea" placeholder="Tulis kelengkapan aksesori, bahan, atau catatan perawatan."></textarea>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary" data-busy-text="Menyimpan data...">Simpan Baju Adat</button>
                <button type="button" class="btn btn-secondary" data-close-modal="katalog-modal">Batal</button>
            </div>
        </form>
    </div>
</div>
