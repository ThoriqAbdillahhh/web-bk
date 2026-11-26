<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Journal;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $classroomId = $request->user()->teachingClassroom()->value('id');

        $sharedJournals = Journal::query()
            ->where('is_shared', true)
            ->whereHas('user', fn ($query) => $query->where('classroom_id', $classroomId ?? 0));

        return view('guru.dashboard', [
            'classroom' => $request->user()->teachingClassroom()->first(),
            'unreadJournalCount' => (clone $sharedJournals)->whereDoesntHave('feedback')->count(),
            'pendingConsultationCount' => $classroomId
                ? Consultation::where('status', 'menunggu')
                    ->whereHas('user', fn ($query) => $query->where('classroom_id', $classroomId))
                    ->count()
                : 0,
        ]);
    }
}
