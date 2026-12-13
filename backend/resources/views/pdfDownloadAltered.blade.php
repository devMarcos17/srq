<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório SRQ-20 - Pacientes Alterados</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 24px;
            line-height: 1.4;
        }

        .header {
            border-bottom: 2px solid #b91c1c;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }

        .header h1 {
            margin: 0 0 4px 0;
            font-size: 18px;
            color: #b91c1c;
        }

        .header p {
            margin: 0;
            font-size: 10px;
            color: #4b5563;
        }

        .summary-box {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 16px;
        }

        .summary-box strong {
            color: #7f1d1d;
        }

        .patient-card {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 12px 14px;
            margin-bottom: 14px;
            page-break-inside: avoid;
        }

        .patient-top {
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }

        .patient-name {
            font-size: 13px;
            font-weight: bold;
            color: #111827;
        }

        .badge-altered {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-left: 8px;
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .info-table td {
            padding: 3px 6px 3px 0;
            vertical-align: top;
            width: 50%;
        }

        .label {
            font-weight: bold;
            color: #374151;
        }

        .srq-box {
            background-color: #f8fafc;
            border-left: 3px solid #dc2626;
            padding: 8px 10px;
            margin-top: 6px;
            font-size: 10px;
        }

        .srq-list {
            margin: 5px 0 0 16px;
            padding: 0;
        }

        .srq-list li {
            margin-bottom: 2px;
        }

        .empty-state {
            text-align: center;
            padding: 24px;
            color: #6b7280;
            border: 1px dashed #cbd5e1;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    @php
        $srqQuestions = [
            'q1_headaches' => '1. Tem dores de cabeça frequentes?',
            'q2_poor_appetite' => '2. Tem falta de apetite?',
            'q3_sleeps_badly' => '3. Dorme mal?',
            'q4_easily_frightened' => '4. Assusta-se com facilidade?',
            'q5_hands_tremble' => '5. Tem tremores de mão?',
            'q6_nervous_tense_worried' => '6. Sente-se nervoso(a), tenso(a) ou preocupado(a)?',
            'q7_poor_digestion' => '7. Tem má digestão?',
            'q8_trouble_thinking_clearly' => '8. Tem dificuldade de pensar com clareza?',
            'q9_feels_sad' => '9. Tem se sentido triste ultimamente?',
            'q10_cries_more' => '10. Tem chorado mais do que de costume?',
            'q11_difficulty_enjoying_activities' => '11. Dificuldades para realizar atividades diárias?',
            'q12_difficulty_making_decisions' => '12. Dificuldades para tomar decisões?',
            'q13_difficulty_at_work' => '13. Dificuldades no serviço?',
            'q14_unable_useful_role' => '14. Incapaz de desempenhar papel útil na vida?',
            'q15_lost_interest' => '15. Tem perdido o interesse pelas coisas?',
            'q16_feels_worthless' => '16. Sente-se uma pessoa inútil, sem préstimo?',
            'q17_suicidal_thoughts' => '17. Tem tido ideia de acabar com a vida?',
            'q18_constantly_tired' => '18. Sente-se cansado(a) o tempo todo?',
            'q19_tires_easily' => '19. Cansa-se com facilidade?',
            'q20_stomach_discomfort' => '20. Sensações desagradáveis no estômago?',
        ];
    @endphp

    <div class="header">
        <h1>Relatório SRQ-20 — Pacientes Alterados</h1>
        <p>Status: <strong>Alterado</strong> | Emitido em: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="summary-box">
        <strong>Total de pacientes alterados:</strong> {{ count($patients) }}
    </div>

    @forelse ($patients as $patient)
        @php
            $peso = isset($patient->weight) ? (float) $patient->weight : 0;
            $altura = isset($patient->height) ? (float) $patient->height : 0;

            if ($peso > 0 && $altura > 0) {
                $imc = number_format($peso / ($altura * $altura), 2, ',', '.');
            } else {
                $imc = 'N/A';
            }

            $positives = [];
            foreach ($srqQuestions as $field => $label) {
                if (!empty($patient->{$field})) {
                    $positives[] = $label;
                }
            }
            $totalSim = count($positives);
        @endphp

        <div class="patient-card">
            <div class="patient-top">
                <span class="patient-name">{{ $patient->name }}</span>
                <span class="badge-altered">Alterado</span>
            </div>

            <table class="info-table">
                <tr>
                    <td><span class="label">Idade:</span> {{ $patient->age }} anos</td>
                    <td><span class="label">CPF:</span> {{ $patient->cpf }}</td>
                </tr>
                <tr>
                    <td><span class="label">E-mail:</span> {{ $patient->email }}</td>
                    <td><span class="label">Telefone:</span> {{ $patient->phone }}</td>
                </tr>
                <tr>
                    <td><span class="label">Empresa:</span> {{ $patient->company_name }}</td>
                    <td><span class="label">Cargo:</span> {{ $patient->job_title }}</td>
                </tr>
                <tr>
                    <td><span class="label">Peso / Altura:</span> {{ $peso }} kg / {{ $altura }} m</td>
                    <td><span class="label">IMC:</span> {{ $imc }}</td>
                </tr>
            </table>

            <div class="srq-box">
                <div>
                    <span class="label">Pontuação SRQ-20:</span> {{ $totalSim }} / 20 respostas "Sim"
                </div>

                @if ($totalSim > 0)
                    <ul class="srq-list">
                        @foreach ($positives as $questionText)
                            <li>{{ $questionText }}</li>
                        @endforeach
                    </ul>
                @else
                    <div>Nenhuma resposta "Sim" assinalada.</div>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            Nenhum paciente com status Alterado encontrado.
        </div>
    @endforelse
</body>
</html>