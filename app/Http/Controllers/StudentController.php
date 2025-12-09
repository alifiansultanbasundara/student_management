<?php

namespace App\Http\Controllers;

use App\Exports\StudentsExport;
use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('nim', 'like', '%' . $search . '%')
                  ->orWhere('jurusan', 'like', '%' . $search . '%')
                  ->orWhere('angkatan', 'like', '%' . $search . '%');
            });
        }

        $students = $query->paginate(10);

        $jurusanOptions = [
            'Teknik Informatika',
            'Sistem Informasi',
            'Teknik Elektro',
            'Teknik Sipil',
            'Manajemen',
            'Akuntansi',
            'Psikologi',
            'Hukum'
        ];

        $currentYear = date('Y');
        $angkatanOptions = [];
        for ($year = $currentYear; $year >= $currentYear - 10; $year--) {
            $angkatanOptions[] = $year;
        }

        return view('students.index', compact('students', 'jurusanOptions', 'angkatanOptions'));
    }

    public function create()
    {
        $jurusanOptions = [
            'Teknik Informatika',
            'Sistem Informasi',
            'Teknik Elektro',
            'Teknik Sipil',
            'Manajemen',
            'Akuntansi',
            'Psikologi',
            'Hukum'
        ];

        $currentYear = date('Y');
        $angkatanOptions = [];
        for ($year = $currentYear; $year >= $currentYear - 10; $year--) {
            $angkatanOptions[] = $year;
        }

        return view('students.create', compact('jurusanOptions', 'angkatanOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|unique:students|max:20',
            'jurusan' => 'required|string|max:100',
            'angkatan' => 'required|string|max:4',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('profile_images', 'public');
        }

        Student::create($data);

        return redirect()->route('admin.students.index')
                        ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $jurusanOptions = [
            'Teknik Informatika',
            'Sistem Informasi',
            'Teknik Elektro',
            'Teknik Sipil',
            'Manajemen',
            'Akuntansi',
            'Psikologi',
            'Hukum'
        ];

        $currentYear = date('Y');
        $angkatanOptions = [];
        for ($year = $currentYear; $year >= $currentYear - 10; $year--) {
            $angkatanOptions[] = $year;
        }

        return view('students.edit', compact('student', 'jurusanOptions', 'angkatanOptions'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|unique:students,nim,' . $student->id . '|max:20',
            'jurusan' => 'required|string|max:100',
            'angkatan' => 'required|string|max:4',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('profile_images', 'public');
        }

        $student->update($data);

        return redirect()->route('admin.students.index')
                        ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        try {
            $student->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data mahasiswa.'
            ], 500);
        }
    }

    public function export()
    {
        return Excel::download(new StudentsExport, 'daftar_mahasiswa_' . date('Y-m-d') . '.xlsx');
    }
}
