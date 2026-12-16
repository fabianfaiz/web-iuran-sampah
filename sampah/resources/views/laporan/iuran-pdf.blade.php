<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Iuran Sampah - <?php echo $periode?->label ?? 'Semua Periode'; ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 0; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #1a6b3c; padding-bottom: 8px; margin-bottom: 15px; }
        .header h2 { color: #1a6b3c; margin: 0 0 4px 0; font-size: 14px; }
        .header p { margin: 0; font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #1a6b3c; color: white; padding: 6px; text-align: left; font-size: 10px; font-weight: bold; border: 1px solid #1a6b3c; }
        td { padding: 5px 6px; border: 1px solid #ddd; font-size: 9.5px; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .footer { margin-top: 25px; font-size: 9px; color: #666; text-align: right; }
        .badge { padding: 2px 5px; border-radius: 3px; color: white; font-weight: bold; font-size: 8px; }
        .bg-success { background-color: #28a745; }
        .bg-danger { background-color: #dc3545; }
        .bg-warning { background-color: #ffc107; color: #000; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN IURAN SAMPAH WARGA</h2>
        <h2>DESA BALONGBESUK</h2>
        <p>Periode: <?php echo $periode?->label ?? 'Semua Periode'; ?> &bull; Tanggal Cetak: <?php echo now()->translatedFormat('d F Y H:i'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%" class="text-center">No</th>
                <th width="25%">Nama Kepala Keluarga</th>
                <th width="10%" class="text-center">RT / RW</th>
                <th width="20%">Kategori Tarif</th>
                <th width="12%" class="text-end">Nominal</th>
                <th width="10%" class="text-center">Status</th>
                <th width="20%">Tanggal Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total = 0; 
            if (count($iuran) > 0):
                foreach ($iuran as $index => $row):
            ?>
            <tr>
                <td class="text-center"><?php echo $index + 1; ?></td>
                <td><?php echo $row->warga->nama_kepala_keluarga ?? '-'; ?></td>
                <td class="text-center"><?php echo $row->warga->rt->nama_rt ?? '-'; ?>/<?php echo $row->warga->rt->rw->nama_rw ?? '-'; ?></td>
                <td><?php echo $row->warga->kategoriTarif->nama_kategori ?? '-'; ?></td>
                <td class="text-end">Rp <?php echo number_format($row->nominal, 0, ',', '.'); ?></td>
                <td class="text-center">
                    <?php 
                    if ($row->status === 'sudah_bayar') {
                        echo 'Lunas';
                    } elseif ($row->status === 'belum_bayar') {
                        echo 'Belum Lunas';
                    } else {
                        echo 'Dispensasi';
                    }
                    ?>
                </td>
                <td><?php echo $row->tanggal_bayar ? $row->tanggal_bayar->translatedFormat('d/m/Y') : '-'; ?></td>
            </tr>
            <?php 
                if ($row->status === 'sudah_bayar') $total += $row->nominal;
                endforeach;
            else:
            ?>
            <tr>
                <td colspan="7" class="text-center">Tidak ada data iuran.</td>
            </tr>
            <?php endif; ?>
            <tr class="fw-bold" style="background-color: #f8f9fa;">
                <td colspan="4" class="text-end">Total Terkumpul (Lunas)</td>
                <td class="text-end">Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Laporan ini digenerate secara otomatis oleh Sistem Pengelolaan Sampah Desa Balongbesuk.
    </div>
</body>
</html>
