<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();

        $currentMonth = date('n');
        $currentYear = date('Y');
        $monthName = date('F');

        $paidThisMonth = Salary::where('bulan', $currentMonth)
            ->where('tahun', $currentYear)
            ->count();

        $totalSalaryThisMonth = Salary::where('bulan', $currentMonth)
            ->where('tahun', $currentYear)
            ->sum('gaji_bersih');

        $employees = Employee::all();

        $chartData = [];
        $bulanList = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = date('n', strtotime("-$i months"));
            $tahun = date('Y', strtotime("-$i months"));

            $total = Salary::where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->count();

            $chartData[] = (object) [
                'bulan' => $bulan,
                'tahun' => $tahun,
                'total' => $total
            ];
        }

        return view('dashboard', compact(
            'totalEmployees',
            'paidThisMonth',
            'totalSalaryThisMonth',
            'employees',
            'monthName',
            'currentYear',
            'chartData'
        ));
    }
}
