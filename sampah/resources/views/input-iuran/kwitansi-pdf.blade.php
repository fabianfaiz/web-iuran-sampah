<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi Iuran Sampah - <?php echo $iuran->no_kwitansi; ?></title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; padding: 20px; background:#fff; }
        .kwitansi { width: 148mm; min-height: 80mm; border: 2px solid #1a6b3c; border-radius: 8px; padding: 16px; }
        .header { display: flex; align-items: center; margin-bottom: 12px; border-bottom: 1px solid #1a6b3c; padding-bottom: 10px; }
        .header-text h2 { font-size: 14px; color: #1a6b3c; font-weight: bold; }
        .header-text p { font-size: 10px; color: #666; }
        .no-kwitansi { font-size: 10px; color: #666; text-align: right; }
        .field { display: flex; margin-bottom: 6px; }
        .field label { width: 130px; font-weight: bold; color: #444; }
        .field span { flex: 1; }
        .nominal-box { background: #1a6b3c; color: #fff; border-radius: 6px; padding: 10px 16px; margin: 12px 0; text-align: center; }
        .nominal-box .label { font-size: 10px; opacity: .85; }
        .nominal-box .amount { font-size: 20px; font-weight: bold; letter-spacing: 1px; }
        .footer { margin-top: 14px; display: flex; justify-content: space-between; align-items: flex-end; }
        .ttd { text-align: center; font-size: 10px; }
        .ttd .line { border-top: 1px solid #333; width: 120px; margin: 30px auto 4px; }
        .status-badge { background: #28a745; color: #fff; padding: 3px 10px; border-radius: 20px; font-size: 10px; font-weight: bold; }
        @media print { body { padding: 0; } }
    </style>
</head>
<body>
    <div class="kwitansi">
        <div class="header">
            <div style="flex:1">
                <div class="header-text">
                    <h2>BUMDes Balongbesuk</h2>
                    <p>Desa Balongbesuk, Kab. Jombang &bull; Pengelolaan Sampah Perdes</p>
                </div>
            </div>
            <div class="no-kwitansi">
                <strong>No: <?php echo $iuran->no_kwitansi; ?></strong><br>
                <span class="status-badge">✓ LUNAS</span>
            </div>
        </div>

        <div class="field"><label>Nama Warga:</label><span><strong><?php echo $iuran->warga->nama_kepala_keluarga; ?></strong></span></div>
        <div class="field"><label>Alamat:</label><span><?php echo $iuran->warga->alamat ?? '-'; ?></span></div>
        <div class="field"><label>RT/RW:</label><span><?php echo $iuran->warga->rt->nama_rt ?? '-'; ?> / <?php echo $iuran->warga->rt->rw->nama_rw ?? '-'; ?></span></div>
        <div class="field"><label>Periode:</label><span><?php echo $iuran->periode->label; ?></span></div>
        <div class="field"><label>Kategori:</label><span><?php echo $iuran->warga->kategoriTarif->nama_kategori ?? '-'; ?></span></div>
        <div class="field"><label>Metode Bayar:</label><span><?php echo ucfirst($iuran->metode_bayar); ?></span></div>

        <div class="nominal-box">
            <div class="label">JUMLAH DIBAYARKAN</div>
            <div class="amount">Rp <?php echo number_format($iuran->nominal, 0, ',', '.'); ?></div>
        </div>

        <div class="footer">
            <div style="font-size:10px;color:#666">
                Dicetak: <?php echo now()->format('d/m/Y H:i'); ?><br>
                <?php if ($iuran->pencatat): ?> Petugas BUMDes: <?php echo $iuran->pencatat->name; ?> <?php endif; ?>
            </div>
            <div class="ttd">
                <div>Tanggal Bayar: <?php echo $iuran->tanggal_bayar ? $iuran->tanggal_bayar->format('d/m/Y') : '-'; ?></div>
                <div class="line"></div>
                <div>Bendahara BUMDes</div>
            </div>
        </div>
    </div>
</body>
</html>
