<?php

namespace App\Exports;

use App\Models\IuranWarga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanIuranExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles
{
    public function __construct(
        private ?int $periodeId = null,
        private ?int $rtId = null
    ) {}

    public function collection()
    {
        return IuranWarga::with(['warga.rt.rw', 'warga.kategoriTarif', 'periode'])
            ->when($this->periodeId, fn($q) => $q->where('periode_id', $this->periodeId))
            ->when($this->rtId, fn($q) => $q->where('rt_id', $this->rtId))
            ->orderBy('rt_id')->orderBy('status')->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama KK', 'Alamat', 'RT', 'RW', 'Kategori', 'Nominal', 'Status', 'Tgl Bayar', 'No. Kwitansi'];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $row->warga->nama_kepala_keluarga,
            $row->warga->alamat ?? '-',
            $row->warga->rt->nama_rt ?? '-',
            $row->warga->rt->rw->nama_rw ?? '-',
            $row->warga->kategoriTarif->nama_kategori ?? '-',
            $row->nominal,
            match($row->status) { 'sudah_bayar' => 'Lunas', 'belum_bayar' => 'Belum Bayar', 'dispensasi' => 'Dispensasi', default => '-' },
            $row->tanggal_bayar?->format('d/m/Y') ?? '-',
            $row->no_kwitansi ?? '-',
        ];
    }

    public function title(): string { return 'Laporan Iuran'; }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '2196F3']]],
        ];
    }
}
