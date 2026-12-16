<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Rekap RT <?php echo $rtData->nomor_rt ?? $rtData->nama_rt ?? ''; ?> - <?php echo $periode->nama_periode ?? $periode->label ?? ''; ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace; /* Gaya struk/nota */
            width: 380px; /* Ukuran pas nota thermal / setengah kertas */
            margin: 0 auto;
            padding: 15px;
            color: #000;
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header h3 { margin: 0; font-size: 18px; }
        .header p { margin: 2px 0; font-size: 13px; }
        .title-rt {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
        }
        .line {
            border-bottom: 1px solid #000;
            margin: 8px 0;
        }
        .item-table {
            width: 100%;
            font-size: 14px;
            border-collapse: collapse;
        }
        .item-table td {
            padding: 4px 0;
        }
        .total-box {
            border-top: 2px solid #000;
            margin-top: 10px;
            padding-top: 6px;
            font-size: 16px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
        }
        .ttd-container {
            margin-top: 35px;
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            text-align: center;
        }
        .ttd-box {
            width: 45%;
        }
        .space-ttd {
            height: 45px;
        }
        @media print {
            body { width: 100%; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h3>BUMDES BALONGBESUK</h3>
        <p>Sistem Pengelolaan Iuran Sampah</p>
        <p>Periode: <?php echo $periode->nama_periode ?? $periode->label ?? ''; ?></p>
    </div>

    <div class="title-rt">
        RT <?php echo $rtData->nomor_rt ?? $rtData->nama_rt ?? ''; ?> / RW <?php echo $rtData->nomor_rw ?? $rtData->rw->nama_rw ?? ''; ?>
    </div>

    <div class="line"></div>
    <div style="text-align: center; font-weight: bold; font-size: 14px; margin-bottom: 8px;">
        TARIKAN SAMPAH
    </div>

    <table class="item-table">
        <?php if (count($rekapData) > 0): ?>
            <?php foreach ($rekapData as $item): ?>
            <tr>
                <td><?php echo $item->nama_kategori; ?> x <?php echo $item->total_bangunan; ?></td>
                <td style="text-align: right;">Rp <?php echo number_format($item->total_nominal, 0, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="2" style="text-align: center;">Tidak ada data tarikan.</td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="total-box">
        <span>Total</span>
        <span>Rp <?php echo number_format($totalKeseluruhan, 0, ',', '.'); ?></span>
    </div>

    <div class="ttd-container">
        <div class="ttd-box">
            <span>Ttd RT</span>
            <div class="space-ttd"></div>
            <span>( .................... )</span>
        </div>
        <div class="ttd-box">
            <span>Penerima</span>
            <div class="space-ttd"></div>
            <span>( Admin BUMDes )</span>
        </div>
    </div>

</body>
</html>