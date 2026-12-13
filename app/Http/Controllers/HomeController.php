<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Home';

        return view('home', compact('pageTitle'));
    }

    public function getChartData()
    {
        // Data Grafik Posisi
        $positions = Position::withCount('employees')->get();
        $positionLabels = $positions->pluck('name');
        $positionCounts = $positions->pluck('employees_count');

        // Data Grafik Kelompok Umur
        $ageLabels = ['20-29 Tahun', '30-39 Tahun', '40-50 Tahun'];
        $ageCounts = [
            Employee::whereBetween('age', [20, 29])->count(),
            Employee::whereBetween('age', [30, 39])->count(),
            Employee::whereBetween('age', [40, 50])->count(),
        ];

        return response()->json([
            'positions' => [
                'labels' => $positionLabels,
                'counts' => $positionCounts,
            ],
            'ages' => [
                'labels' => $ageLabels,
                'counts' => $ageCounts,
            ],
        ]);
    }
}
