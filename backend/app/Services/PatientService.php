<?php

namespace App\Services;

use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use InvalidArgumentException;
use Illuminate\Http\Response;

class PatientService
{
    public function create(array $data): Patient
    {
        $score = $this->calculateScore($data);

        if ($score >= 7) {
            $status = 'altered';
        } else {
            $status = 'normal';
        }

        return Patient::create([
            'name' => $data['name'],
            'age' => $data['age'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'cpf' => $data['cpf'],
            'job_title' => $data['job_title'],
            'weight' => $data['weight'],
            'height' => $data['height'],
            'company_name' => $data['company_name'],
            'q1_headaches' => $data['q1_headaches'],
            'q2_poor_appetite' => $data['q2_poor_appetite'],
            'q3_sleeps_badly' => $data['q3_sleeps_badly'],
            'q4_easily_frightened' => $data['q4_easily_frightened'],
            'q5_hands_tremble' => $data['q5_hands_tremble'],
            'q6_nervous_tense_worried' => $data['q6_nervous_tense_worried'],
            'q7_poor_digestion' => $data['q7_poor_digestion'],
            'q8_trouble_thinking_clearly' => $data['q8_trouble_thinking_clearly'],
            'q9_feels_sad' => $data['q9_feels_sad'],
            'q10_cries_more' => $data['q10_cries_more'],
            'q11_difficulty_enjoying_activities' => $data['q11_difficulty_enjoying_activities'],
            'q12_difficulty_making_decisions' => $data['q12_difficulty_making_decisions'],
            'q13_difficulty_at_work' => $data['q13_difficulty_at_work'],
            'q14_unable_useful_role' => $data['q14_unable_useful_role'],
            'q15_lost_interest' => $data['q15_lost_interest'],
            'q16_feels_worthless' => $data['q16_feels_worthless'],
            'q17_suicidal_thoughts' => $data['q17_suicidal_thoughts'],
            'q18_constantly_tired' => $data['q18_constantly_tired'],
            'q19_tires_easily' => $data['q19_tires_easily'],
            'q20_stomach_discomfort' => $data['q20_stomach_discomfort'],
            'score' => $score,
            'status' => $status,
        ]);
    }

    private function calculateScore(array $data): int
    {
        $questions = [
            'q1_headaches',
            'q2_poor_appetite',
            'q3_sleeps_badly',
            'q4_easily_frightened',
            'q5_hands_tremble',
            'q6_nervous_tense_worried',
            'q7_poor_digestion',
            'q8_trouble_thinking_clearly',
            'q9_feels_sad',
            'q10_cries_more',
            'q11_difficulty_enjoying_activities',
            'q12_difficulty_making_decisions',
            'q13_difficulty_at_work',
            'q14_unable_useful_role',
            'q15_lost_interest',
            'q16_feels_worthless',
            'q17_suicidal_thoughts',
            'q18_constantly_tired',
            'q19_tires_easily',
            'q20_stomach_discomfort',
        ];

        $score = 0;

        foreach ($questions as $question) {
            if (!empty($data[$question])) {
                $score++;
            }
        }

        return $score;
    }

    public function filterPatient(?string $status = null): LengthAwarePaginator
    {
        if ($status !== null && ! in_array($status, ['normal', 'altered'], true)) {
            throw new InvalidArgumentException("Status inválido: {$status}");
        }

        return Patient::when($status !== null, function ($query) use ($status) {
            $query->where('status', $status);
        })->paginate();
    }

    public function filterByQuestion(string $question, bool $value = true): LengthAwarePaginator
    {
        $questions = [
            'q1_headaches',
            'q2_poor_appetite',
            'q3_sleeps_badly',
            'q4_easily_frightened',
            'q5_hands_tremble',
            'q6_nervous_tense_worried',
            'q7_poor_digestion',
            'q8_trouble_thinking_clearly',
            'q9_feels_sad',
            'q10_cries_more',
            'q11_difficulty_enjoying_activities',
            'q12_difficulty_making_decisions',
            'q13_difficulty_at_work',
            'q14_unable_useful_role',
            'q15_lost_interest',
            'q16_feels_worthless',
            'q17_suicidal_thoughts',
            'q18_constantly_tired',
            'q19_tires_easily',
            'q20_stomach_discomfort',
        ];

        if (! in_array($question, $questions, true)) {
            throw new InvalidArgumentException("Pergunta inválida: {$question}");
        }

        return Patient::where($question, $value)->paginate();
    }
    public function getDashboardStats(): array
    {
        $counts = Patient::selectRaw(
            "COUNT(*) as total,
        SUM(CASE WHEN status = 'normal' THEN 1 ELSE 0 END) as normal_count,
        SUM(CASE WHEN status = 'altered' THEN 1 ELSE 0 END) as altered_count"
        )
            ->first();

        return [
            'total' => (int) ($counts->total ?? 0),
            'normal' => (int) ($counts->normal_count ?? 0),
            'altered' => (int) ($counts->altered_count ?? 0),
        ];
    }
   public function dowloadPdfTotal(): Response
{
    $date = Carbon::now()->format('d-m-y');
    $patients = Patient::all();

    $pdf = Pdf::loadView('pdfDownloadTotal', compact('patients'));

    return $pdf->download('pdf-listagem-pacientes-' . $date . '.pdf');
}

    public function downloadPdfAltered(): Response
    {
        $date = Carbon::now()->format('d-m-y');
        
        $patients = Patient::where('status', 'altered')->orderBy('name', 'desc')->get();

        $pdf = Pdf::loadView('pdfDownloadAltered', compact('patients'));
        
        return $pdf->download('pdf-listagem-pacientes-alterados-' . $date . '.pdf');
    }

   public function downloadPdfNormal(): Response
{
    $date = Carbon::now()->format('d-m-y');

    $patients = Patient::where('status', 'normal')->orderBy('name', 'desc')->get();

    $pdf = Pdf::loadView('pdfDownloadNormal', compact('patients'));

    return $pdf->download('pdf-listagem-pacientes-normais-' . $date . '.pdf');
}

    
}
