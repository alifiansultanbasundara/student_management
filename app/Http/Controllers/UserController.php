<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('user.dashboard', compact('students'));
    }

    public function studentsIndex(Request $request)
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
        return view('students.index', compact('students'));
    }

    public function studentsShow(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function studentsEdit(Student $student)
    {
        $jurusanOptions = ['Teknik Informatika', 'Sistem Informasi', 'Teknik Elektro', 'Teknik Mesin', 'Teknik Sipil', 'Akuntansi', 'Manajemen', 'Psikologi'];
        $angkatanOptions = range(2015, date('Y') + 5);

        return view('students.edit', compact('student', 'jurusanOptions', 'angkatanOptions'));
    }

    public function studentsUpdate(Request $request, Student $student)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:students,nim,' . $student->id,
            'jurusan' => 'required|string|max:255',
            'angkatan' => 'required|integer|min:2000|max:' . (date('Y') + 5),
        ]);

        $student->update($request->all());

        return redirect()->route('user.students.show', $student)->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function help()
    {
        return view('user.help');
    }

    public function guide()
    {
        return view('user.guide');
    }
}
