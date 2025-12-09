<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportsExport;

class ReportController extends Controller
{
    public function index()
    {
        // Basic statistics
        $totalStudents = Student::count();
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalRegularUsers = User::where('role', 'user')->count();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        // Student statistics by jurusan
        $studentsByJurusan = Student::select('jurusan', DB::raw('count(*) as total'))
            ->groupBy('jurusan')
            ->orderBy('total', 'desc')
            ->get();

        // Student statistics by angkatan
        $studentsByAngkatan = Student::select('angkatan', DB::raw('count(*) as total'))
            ->groupBy('angkatan')
            ->orderBy('angkatan', 'desc')
            ->get();

        // Recent activities (last 30 days)
        $recentStudents = Student::where('created_at', '>=', now()->subDays(30))->count();
        $recentUsers = User::where('created_at', '>=', now()->subDays(30))->count();

        // Monthly growth (last 6 months)
        $monthlyGrowth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyGrowth[] = [
                'month' => $month->format('M Y'),
                'students' => Student::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'users' => User::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count()
            ];
        }

        // Top performing jurusan (by student count)
        $topJurusan = $studentsByJurusan->take(5);

        // System health metrics
        $systemStats = [
            'total_records' => $totalStudents + $totalUsers,
            'active_users' => $this->getActiveUsersCount(),
            'growth_rate' => $this->calculateGrowthRate()
        ];

        return view('admin.reports.index', compact(
            'totalStudents',
            'totalUsers',
            'totalAdmins',
            'totalRegularUsers',
            'totalMahasiswa',
            'studentsByJurusan',
            'studentsByAngkatan',
            'recentStudents',
            'recentUsers',
            'monthlyGrowth',
            'topJurusan',
            'systemStats'
        ));
    }

    private function getDatabaseSize()
    {
        // This is a simplified estimation
        // In a real application, you'd query the database for actual size
        $studentSize = Student::count() * 0.5; // Rough estimate per record
        $userSize = User::count() * 0.3; // Rough estimate per record
        return round($studentSize + $userSize, 2);
    }

    private function calculateGrowthRate()
    {
        $currentMonth = Student::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $lastMonth = Student::whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();

        if ($lastMonth == 0) return 0;

        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 1);
    }

    private function getActiveUsersCount()
    {
        // Count distinct users who have active sessions in the last 7 days
        return DB::table('sessions')
            ->where('last_activity', '>=', now()->subDays(7)->timestamp)
            ->distinct('user_id')
            ->count('user_id');
    }

    public function export()
    {
        // Gather the same data as the index method
        $totalStudents = Student::count();
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalRegularUsers = User::where('role', 'user')->count();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        $studentsByJurusan = Student::select('jurusan', DB::raw('count(*) as total'))
            ->groupBy('jurusan')
            ->orderBy('total', 'desc')
            ->get();

        $studentsByAngkatan = Student::select('angkatan', DB::raw('count(*) as total'))
            ->groupBy('angkatan')
            ->orderBy('angkatan', 'desc')
            ->get();

        $recentStudents = Student::where('created_at', '>=', now()->subDays(30))->count();
        $recentUsers = User::where('created_at', '>=', now()->subDays(30))->count();

        $monthlyGrowth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyGrowth[] = [
                'month' => $month->format('M Y'),
                'students' => Student::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'users' => User::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count()
            ];
        }

        $systemStats = [
            'total_records' => $totalStudents + $totalUsers,
            'active_users' => $this->getActiveUsersCount(),
            'growth_rate' => $this->calculateGrowthRate()
        ];

        $data = compact(
            'totalStudents',
            'totalUsers',
            'totalAdmins',
            'totalRegularUsers',
            'totalMahasiswa',
            'studentsByJurusan',
            'studentsByAngkatan',
            'recentStudents',
            'recentUsers',
            'monthlyGrowth',
            'systemStats'
        );

        return Excel::download(new ReportsExport($data), 'laporan_' . date('Y-m-d') . '.xlsx');
    }
}
