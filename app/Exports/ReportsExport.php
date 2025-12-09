<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportsExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function headings(): array
    {
        return [
            'Kategori',
            'Nilai'
        ];
    }

    public function collection()
    {
        return collect([
            ['Total Mahasiswa', $this->data['totalStudents']],
            ['Total Pengguna', $this->data['totalUsers']],
            ['Administrator', $this->data['totalAdmins']],
            ['User Biasa', $this->data['totalRegularUsers']],
            ['Mahasiswa', $this->data['totalMahasiswa']],
            ['Penambahan 30 Hari', $this->data['recentStudents']],
            ['Pengguna Aktif (7 hari)', $this->data['systemStats']['active_users']],
            ['Tingkat Pertumbuhan (%)', $this->data['systemStats']['growth_rate']],
        ]);
    }
}
