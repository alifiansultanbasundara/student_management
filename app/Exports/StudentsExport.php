<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Student::all();
    }

    public function headings(): array
    {
        return [
            'Nama',
            'NIM',
            'Jurusan',
            'Angkatan',
            'Tanggal Dibuat'
        ];
    }

    public function map($student): array
    {
        return [
            $student->nama,
            $student->nim,
            $student->jurusan,
            $student->angkatan,
            $student->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
