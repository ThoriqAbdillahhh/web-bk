<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('status');
        $classroomId = $request->user()->teachingClassroom()->value('id');

        $consultations = Consultation::with('user.classroom')
            ->whereHas('user', fn ($query) => $query->where('classroom_id', $classroomId ?? 0))
            ->when(in_array($filter, Consultation::STATUSES), fn ($q) => $q->where('status', $filter))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('guru.consultations.index', compact('consultations', 'filter'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        $classroomId = $request->user()->teachingClassroom()->value('id');
        abort_unless(
            $classroomId && $consultation->user()->where('classroom_id', $classroomId)->exists(),
            403
        );

        $data = $request->validate([
            'status' => ['required', Rule::in(Consultation::STATUSES)],
        ]);

        $consultation->status = $data['status'];
        $consultation->save();

        return back()->with('success', 'Status diperbarui.');
    }
}