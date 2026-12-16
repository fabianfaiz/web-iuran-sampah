<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Tarikan Sampah Per RT</title>
    <style>
        @page {
            size: auto;
            margin: 10mm;
        }
        body {
            font-family: 'Courier New', Courier, monospace, sans-serif;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 10px;
        }
        .nota-card {
            width: 320px;
            margin: 0 auto 30px auto;
            padding: 20px 15px;
            border: 1px dashed #666;
            box-sizing: border-box;
            background: #fff;
            page-break-inside: avoid;
        }
        .header-rt {
            font-size: 26px;
            font-weight: bold;
            text-align: left;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }
        .double-line {
            border-bottom: 2px solid #000;
            margin-bottom: 3px;
        }
        .single-line {
            border-bottom: 1px solid #000;
            margin-bottom: 12px;
        }
        .title-tarikan {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 2px;
            text-decoration: underline;
            margin: 10px 0 16px 0;
            text-transform: uppercase;
        }
        .item-row {
            font-size: 15px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }
        .item-label {
            font-weight: 500;
        }
        .item-subtotal {
            font-weight: bold;
        }
        .divider {
            border-top: 1.5px solid #000;
            margin: 18px 0 10px 0;
        }
        .total-row {
            font-size: 18px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }
        .ttd-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 30px;
            font-size: 13px;
        }
        .ttd-box {
            text-align: center;
            width: 45%;
        }
        .ttd-space {
            height: 45px;
        }
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-print {
            background-color: #28a745;
            color: #fff;
            padding: 8px 18px;
            font-size: 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .nota-card {
                border: none;
                padding: 0;
                width: 100%;
                max-width: 320px;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()" class="btn-print">🖨️ Cetak / Print Struk</button>
    </div>

    <?php foreach ($itemsSensus as $sensus): ?>
        <div class="nota-card">
            <!-- HEADER RT & RW -->
            <div class="header-rt">
                RT <?php echo sprintf('%02d', (int)$sensus->rt); ?> Rw. <?php echo sprintf('%02d', (int)$sensus->rw); ?>
            </div>
            
            <div class="double-line"></div>
            <div class="single-line"></div>

            <!-- JUDUL -->
            <div class="title-tarikan">
                TARIKAN SAMPAH
            </div>

            <!-- DETAIL TARIKAN SENSUS -->
            <?php foreach ($sensus->rincian_tarikan as $item): ?>
                <div class="item-row">
                    <span class="item-label">
                        <?php echo $item['label']; ?> Rp.
                    </span>
                    <span class="item-subtotal">
                        = <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                    </span>
                </div>
            <?php endforeach; ?>

            <!-- GARIS TOTAL -->
            <div class="divider"></div>

            <!-- TOTAL KESELURUHAN -->
            <div class="total-row">
                <span>Total.</span>
                <span>Rp <?php echo number_format($sensus->total_nominal, 0, ',', '.'); ?></span>
            </div>

            <!-- TANDA TANGAN -->
            <div class="ttd-section">
                <div class="ttd-box">
                    <span>( <?php echo (int)$sensus->rt; ?> )</span><br>
                    <span>ttd RT</span>
                </div>
                <div class="ttd-box">
                    <div class="ttd-space"></div>
                    <span>Penerima</span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

</body>
</html>
