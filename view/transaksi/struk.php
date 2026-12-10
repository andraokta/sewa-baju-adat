<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle ?? 'Nota Penyewaan | Wastra'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(assetUrl('assets/css/style.css')); ?>">
</head>
<body>
<main class="struk-page">
    <div class="btn-group no-print" style="margin-bottom: 1rem; align-items: center;">
        <a href="index.php?page=<?php echo isAdmin() ? 'transaksi' : 'pesanan_saya'; ?>" class="btn btn-secondary">
            <?php echo isAdmin() ? 'Kembali ke Transaksi' : 'Kembali ke Pesanan Saya'; ?>
        </a>
        <span class="badge badge-muted">Tekan Ctrl + P di browser untuk mencetak nota</span>
    </div>

    <article class="struk-card">
        <header class="struk-head">
            <div>
                <div class="page-kicker">Nota Resmi Penyewaan</div>
                <h1>Wastra</h1>
                <p class="surface-note">Sistem Informasi Penyewaan Baju Adat Nusantara</p>
            </div>
            <div style="text-align: right;">
                <span class="code-chip"><?php echo e($trx['kode_transaksi']); ?></span>
                <div class="cell-sub" style="margin-top: 0.4rem;">
                    Status: <strong><?php echo e($trx['status']); ?></strong>
                </div>
                <div class="cell-sub">
                    Pembayaran: <strong><?php echo e($trx['status_pembayaran'] ?? 'DP Dibayar'); ?></strong>
                    <?php if (!empty($trx['metode_pelunasan'])): ?>
                        (<?php echo e($trx['metode_pelunasan']); ?>)
                    <?php elseif (!empty($trx['metode_dp'])): ?>
                        (<?php echo e($trx['metode_dp']); ?>)
                    <?php endif; ?>
                </div>
                <?php if (!empty($trx['ref_dp'])): ?>
                    <div class="cell-sub">Ref DP: <span class="code-chip"><?php echo e($trx['ref_dp']); ?></span></div>
                <?php endif; ?>
                <?php if (!empty($trx['ref_pelunasan'])): ?>
                    <div class="cell-sub">Ref Lunas: <span class="code-chip"><?php echo e($trx['ref_pelunasan']); ?></span></div>
                <?php endif; ?>
            </div>
        </header>

        <section class="struk-grid" aria-label="Rincian penyewa dan jadwal">
            <dl class="struk-kv">
                <dt>Nama Penyewa</dt>
                <dd><?php echo e($trx['nama_penyewa']); ?></dd>
                <dt>No. Telepon / WhatsApp</dt>
                <dd><?php echo e($trx['no_hp']); ?></dd>
                <dt>No. Identitas (Jaminan)</dt>
                <dd><?php echo e($trx['no_identitas']); ?></dd>
                <dt>Metode Pengambilan</dt>
                <dd>
                    <strong><?php echo e($trx['metode_pengambilan'] ?? 'Ambil di Tempat'); ?></strong>
                    (<?php echo e($trx['status_pengiriman'] ?? 'Menunggu'); ?>)
                    <?php if (!empty($trx['no_resi'])): ?>
                        <br><span class="code-chip">Resi: <?php echo e($trx['no_resi']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($trx['metode_pengembalian'])): ?>
                        <br>Pengembalian: <strong><?php echo e($trx['metode_pengembalian']); ?></strong>
                    <?php endif; ?>
                </dd>
                <dt>Alamat Penyewa / Pengiriman</dt>
                <dd><?php echo e($trx['alamat_penyewa'] ?: '-'); ?></dd>
            </dl>

            <dl class="struk-kv">
                <dt>Tanggal Sewa</dt>
                <dd class="tabular"><?php echo e(formatTanggalIndo($trx['tgl_sewa'])); ?></dd>
                <dt>Rencana Pengembalian</dt>
                <dd class="tabular"><?php echo e(formatTanggalIndo($trx['tgl_rencana_kembali'])); ?></dd>
                <dt>Pengembalian Aktual</dt>
                <dd class="tabular"><?php echo e(formatTanggalIndo($trx['tgl_kembali_aktual'])); ?></dd>
                <dt>Lama Sewa</dt>
                <dd class="tabular"><?php echo (int) $trx['lama_sewa']; ?> hari</dd>
            </dl>
        </section>

        <div class="table-wrap">
            <table class="data-table" style="min-width: 100%;">
                <thead>
                    <tr>
                        <th>Rincian Biaya</th>
                        <th>Jumlah</th>
                        <th>Tarif / Hari</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="cell-title"><?php echo e($trx['nama_baju']); ?></div>
                            <div class="cell-sub"><?php echo e($trx['kode_baju']); ?> | <?php echo e($trx['asal_daerah']); ?> | <?php echo e($trx['kategori']); ?> | Ukuran: <strong><?php echo e($trx['ukuran_dipilih'] ?? $trx['ukuran']); ?></strong></div>
                        </td>
                        <td class="tabular"><?php echo (int) $trx['jumlah_sewa']; ?> unit</td>
                        <td class="tabular"><?php echo formatRupiah($trx['harga_satuan']); ?></td>
                        <td class="tabular"><?php echo formatRupiah($trx['total_biaya_sewa']); ?></td>
                    </tr>
                    <tr>
                        <td colspan="3">Ongkos kirim (<?php echo e($trx['metode_pengambilan'] ?? 'Ambil di Tempat'); ?>)</td>
                        <td class="tabular"><?php echo formatRupiah($trx['ongkir'] ?? 0); ?></td>
                    </tr>
                    <tr>
                        <td colspan="3">Denda keterlambatan (<?php echo (int) $trx['hari_terlambat']; ?> hari x <?php echo formatRupiah($trx['denda_satuan']); ?> x <?php echo (int) $trx['jumlah_sewa']; ?> unit)</td>
                        <td class="tabular"><?php echo formatRupiah($trx['total_denda']); ?></td>
                    </tr>
                    <tr>
                        <th colspan="3">Total Tagihan</th>
                        <th class="tabular"><?php echo formatRupiah($trx['total_bayar']); ?></th>
                    </tr>
                    <tr>
                        <td colspan="3">Uang Muka (DP) Dibayar</td>
                        <td class="tabular"><?php echo formatRupiah($trx['nominal_dp'] ?? 0); ?></td>
                    </tr>
                    <tr>
                        <th colspan="3">Sisa Pembayaran</th>
                        <th class="tabular"><?php echo formatRupiah($trx['sisa_bayar'] ?? 0); ?></th>
                    </tr>
                </tbody>
            </table>
        </div>

        <?php if (!empty($trx['catatan'])): ?>
            <p class="surface-note" style="margin-top: 1rem;">
                <strong>Catatan:</strong> <?php echo e($trx['catatan']); ?>
            </p>
        <?php endif; ?>

        <p class="surface-note" style="margin-top: 1.5rem; padding-top: 0.85rem; border-top: 1px solid var(--border-soft);">
            Dicetak oleh <?php echo e($_SESSION['user']['nama_lengkap'] ?? 'Admin'); ?> pada <?php echo e(date('d/m/Y H:i')); ?> WIB. Mohon kembalikan busana sesuai jadwal untuk menghindari denda harian.
        </p>
    </article>
</main>
</body>
</html>
