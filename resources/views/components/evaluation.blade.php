@php
    $student = Auth::user()->student;
    $needEvaluation = false;

    // ✅ luôn có giá trị để khỏi undefined
    $currentRounds = collect();

    if ($student) {
        $currentRounds = \App\Models\EvaluationRound::current()->get();

        if ($currentRounds->count() > 0) {
            $evaluatedRounds = \App\Models\Evaluation::where('student_id', $student->id)
                ->whereIn('evaluation_round_id', $currentRounds->pluck('id'))
                ->whereNotNull('submitted_at')
                ->count();

            $needEvaluation = $evaluatedRounds < $currentRounds->count();
        }
    }

    // ✅ log an toàn, không phụ thuộc student
    \Log::info('Evaluation component debug:', [
        'student' => $student ? $student->id : null,
        'currentRounds' => $currentRounds->count(),
        'needEvaluation' => $needEvaluation,
        'user_id' => Auth::id(),
    ]);
@endphp
