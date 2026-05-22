<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalaryRequest;
use App\Models\Employee;
use App\Models\Salary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index(Request $request)
    {
        $query = Salary::with('employee');
        
        if ($request->has('bulan') && !empty($request->bulan)) {
            $query->where('bulan', $request->bulan);
        }
        
        if ($request->has('tahun') && !empty($request->tahun)) {
            $query->where('tahun', $request->tahun);
        }
        
        $salaries = $query->get();
        
        $selectedBulan = $request->bulan ?? date('n');
        $selectedTahun = $request->tahun ?? date('Y');
        
        return view('salary.index', compact('salaries', 'selectedBulan', 'selectedTahun'));
    }

    public function create($employeeId)
    {
        $employee = Employee::findOrFail($employeeId);
        return view('salary.create', compact('employee'));
    }

    public function store(SalaryRequest $request)
    {
        Salary::create([
            'employee_id'               => $request->employee_id,
            'gaji_pokok'                => $request->gaji_pokok,
            'tunjangan_makan'           => $request->tunjangan_makan,
            'tunjangan_transportasi'    => $request->tunjangan_transportasi,
            'potongan'                  => $request->potongan ?? 0,
            'gaji_bersih'               => $request->gaji_bersih,
            'bulan'                     => $request->bulan,
            'tahun'                     => $request->tahun
        ]);

        return redirect()->route('gaji.index')->with('success', 'Slip Gaji berhasil ditambahkan!');
    }

    public function show($id)
    {
        $salary = Salary::with('employee')->findOrFail($id);
        return view('salary.show', compact('salary'));
    }

    public function download($id)
    {
        $salary = Salary::findOrFail($id);

        $pdf = Pdf::loadView('salary.pdf', compact('salary'))->setPaper('a4', 'potrait');

        $filename = 'slip-gaji-' . $salary->employee->name . '-' . $salary->bulan . '-' . $salary->tahun . '.pdf';

        return $pdf->download($filename);
    }

    public function delete($id)
    {
        $salary = Salary::findOrFail($id);
        $salary->delete();

        return redirect()->route('gaji.index')->with('success', 'Slip Gaji berhasil dihapus!');
    }
}
