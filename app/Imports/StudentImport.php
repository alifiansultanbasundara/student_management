<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Validators\ValidationException;

class StudentImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsOnError
{

    private $importedCount = 0;
    private $errors = [];

    public function model(array $row)
    {
        $this->importedCount++;
        return new Student([
            'nama' => $row['nama'],
            'nim' => $row['nim'],
            'jurusan' => $row['jurusan'],
            'angkatan' => $row['angkatan'],
        ]);
    }

    public function onFailure(\Maatwebsite\Excel\Validators\Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->errors[] = $failure->errors()[0] ?? 'Validation error';
        }
    }

    public function onError(\Throwable $e)
    {
        $this->errors[] = $e->getMessage();
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:students,nim',
            'jurusan' => 'required|string|max:100',
            'angkatan' => 'required|string|max:4',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nama.required' => 'Kolom nama wajib diisi',
            'nim.required' => 'Kolom NIM wajib diisi',
            'nim.unique' => 'NIM :value sudah terdaftar',
            'jurusan.required' => 'Kolom jurusan wajib diisi',
            'angkatan.required' => 'Kolom angkatan wajib diisi',
        ];
    }

    public function getImportedCount()
    {
        return $this->importedCount;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}
