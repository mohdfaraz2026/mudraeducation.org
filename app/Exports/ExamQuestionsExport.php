<?php

namespace App\Exports;

use App\Models\ExamQuestions;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class ExamQuestionsExport implements FromView
{
    public function view(): View
    {
        return view('exports.exam-questions', [
            'rows' => ExamQuestions::all()
        ]);
    }
}
