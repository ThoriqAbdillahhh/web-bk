<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        return view('siswa.dashboard', [
            'user' => $user->load('classroom'),
            'journalCount' => $user->journals()
                ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                ->count(),
            'latestJournals' => $user->journals()
                ->latest()
                ->limit(2)
                ->get(),
            'latestConsultation' => $user->consultations()->latest()->first(),
        ]);
    }
}
