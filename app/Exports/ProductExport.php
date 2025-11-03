<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductExport implements FromCollection, WithHeadings, WithStyles, WithCustomStartCell, WithMapping
{
    public function collection()
    {
        return Product::all();
    }

    public function startCell(): string
    {
        // Data dimulai dari baris ke-5 (setelah header)
        return 'A5';
    }

    public function headings(): array
    {
        return [
            ['PT. Jurnal Karya'], // Baris 1
            ['Laporan Data Produk'], // Baris 2
            ['Periode: Januari 2025'], // Baris 3
            [], // Baris 4 kosong
            ['No', 'Nama Produk', 'Unit', 'Deskripsi', 'Barang Masuk', 'Stok', 'Supplier'], // Baris 5
        ];
    }

    public function map($product): array
    {
        static $no = 1;
        return [
            $no++,
            $product->product_name,
            $product->unit,
            $product->desc,
            $product->barang_masuk,
            $product->stock,
            $product->supplier,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Gabungkan sel untuk judul (dari kolom A sampai G)
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');
        $sheet->mergeCells('A3:G3');

        // Format judul
        $sheet->getStyle('A1:A3')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1:A3')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1:A3')->getAlignment()->setVertical('center');

        // Header tabel (baris ke-5)
        $sheet->getStyle('A5:G5')->getFont()->setBold(true);
        $sheet->getStyle('A5:G5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A5:G5')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('B7DEE8');

        // Otomatis lebar kolom
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}
