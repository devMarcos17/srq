<?php

namespace App\Http\Controllers;

use App\Services\PatientService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class PatientController extends Controller
{
    public function __construct(private PatientService $patientService) {}

    public function create(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:0', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'cpf' => ['required', 'string', 'max:20'],
            'job_title' => ['required', 'string', 'max:255'],
            'weight' => ['required', 'numeric', 'min:0'],
            'height' => ['required', 'numeric', 'min:0'],
            'company_name' => ['required', 'string', 'max:255'],
            'q1_headaches' => ['required', 'boolean'],
            'q2_poor_appetite' => ['required', 'boolean'],
            'q3_sleeps_badly' => ['required', 'boolean'],
            'q4_easily_frightened' => ['required', 'boolean'],
            'q5_hands_tremble' => ['required', 'boolean'],
            'q6_nervous_tense_worried' => ['required', 'boolean'],
            'q7_poor_digestion' => ['required', 'boolean'],
            'q8_trouble_thinking_clearly' => ['required', 'boolean'],
            'q9_feels_sad' => ['required', 'boolean'],
            'q10_cries_more' => ['required', 'boolean'],
            'q11_difficulty_enjoying_activities' => ['required', 'boolean'],
            'q12_difficulty_making_decisions' => ['required', 'boolean'],
            'q13_difficulty_at_work' => ['required', 'boolean'],
            'q14_unable_useful_role' => ['required', 'boolean'],
            'q15_lost_interest' => ['required', 'boolean'],
            'q16_feels_worthless' => ['required', 'boolean'],
            'q17_suicidal_thoughts' => ['required', 'boolean'],
            'q18_constantly_tired' => ['required', 'boolean'],
            'q19_tires_easily' => ['required', 'boolean'],
            'q20_stomach_discomfort' => ['required', 'boolean'],
        ]);

        $patient = $this->patientService->create($validated);

        return response()->json([
            'message' => 'Patient created successfully.',
            'data' => $patient,
        ], 201);
    }
    public function filterPatient(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => ['required', 'string', 'in:normal,altered'],
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $filter = $this->patientService->filterPatient($request->status);

        return response()->json(['patients' => $filter], 200);
    }

    public function filterByQuestion(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'question' => ['required', 'string'],
            'value' => ['sometimes', 'boolean'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $question = (string) $request->input('question');

        $value = $request->has('value') ? $request->boolean('value') : true;


        try {
            $patients = $this->patientService->filterByQuestion($question, $value);

            return response()->json(['patients' => $patients], 200);
        } catch (Throwable $e) {
            report($e);
        }
        return response()->json(['message' => 'Erro ao filtrar por questão'], 500);
    }

    public function getDashboardStats(): JsonResponse
    {
        try {
            $stats = $this->patientService->getDashboardStats();

            return response()->json([
                'stats' => $stats,
            ], 200);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Erro ao buscar estatísticas do dashboard.',
            ], 500);
        }
    }

    public function downloadPdfTotal()
    {
        try {
            $patient = $this->patientService->dowloadPdfTotal();

            return $patient;
        } catch (Throwable $e) {
            report($e);
        }
    }

    public function downloadPdfAltered()
    {
        $patient = $this->patientService->downloadPdfAltered();
        return $patient;
    }

    public function downloadPdfNormal()
    {
        $patient = $this->patientService->downloadPdfNormal();
        return $patient;
    }
}
