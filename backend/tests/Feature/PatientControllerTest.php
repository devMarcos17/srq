<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Override;
use Tests\TestCase;

class PatientControllerTest extends TestCase
{
    use RefreshDatabase;
    protected Patient $patient;
    protected User $user;
    #[Override]
    public function setUp(): void
    {
        parent::setUp();
        $this->patient = Patient::create([
            'name' => 'João Silva',
            'age' => 30,
            'email' => 'joao.silva@example.com',
            'phone' => '21999999999',
            'cpf' => '12345678901',
            'job_title' => 'Analista',
            'weight' => 75.50,
            'height' => 1.75,
            'company_name' => 'Empresa Teste',
            'q1_headaches' => true,
            'q2_poor_appetite' => true,
            'q3_sleeps_badly' => true,
            'q4_easily_frightened' => true,
            'q5_hands_tremble' => true,
            'q6_nervous_tense_worried' => true,
            'q7_poor_digestion' => true,
            'q8_trouble_thinking_clearly' => true,
            'q9_feels_sad' => false,
            'q10_cries_more' => false,
            'q11_difficulty_enjoying_activities' => false,
            'q12_difficulty_making_decisions' => false,
            'q13_difficulty_at_work' => false,
            'q14_unable_useful_role' => false,
            'q15_lost_interest' => false,
            'q16_feels_worthless' => false,
            'q17_suicidal_thoughts' => false,
            'q18_constantly_tired' => false,
            'q19_tires_easily' => false,
            'q20_stomach_discomfort' => false,
        ]);
        $this->user = User::create([
            'name'     => 'marcos',
            'email'    => 'marcos10@gmail.com',
            'password' => Hash::make('marcos10'),
            'role'     => 'admin',
        ]);
    }

    // php artisan test tests/Feature/PatientControllerTest.php --filter=test_patient_create_form
    public function test_patient_create_form(): void
    {
        $response = $this->postJson('api/patient/create', [
            'name' => 'João Silva',
            'age' => 30,
            'email' => 'tropadosemamor.silva@example.com',
            'phone' => '21999999999',
            'cpf' => '12345678901',
            'job_title' => 'Analista',
            'weight' => 75.50,
            'height' => 1.75,
            'company_name' => 'Empresa Teste',
            'q1_headaches' => true,
            'q2_poor_appetite' => true,
            'q3_sleeps_badly' => true,
            'q4_easily_frightened' => true,
            'q5_hands_tremble' => true,
            'q6_nervous_tense_worried' => true,
            'q7_poor_digestion' => true,
            'q8_trouble_thinking_clearly' => true,
            'q9_feels_sad' => true,
            'q10_cries_more' => false,
            'q11_difficulty_enjoying_activities' => false,
            'q12_difficulty_making_decisions' => false,
            'q13_difficulty_at_work' => false,
            'q14_unable_useful_role' => false,
            'q15_lost_interest' => false,
            'q16_feels_worthless' => false,
            'q17_suicidal_thoughts' => false,
            'q18_constantly_tired' => false,
            'q19_tires_easily' => false,
            'q20_stomach_discomfort' => false,
        ]);
        $response->assertCreated();
        $this->assertDatabaseHas('patients', [
            'email' => 'tropadosemamor.silva@example.com',
            'status' => 'altered',
        ]);
    }
    // php artisan test tests/Feature/PatientControllerTest.php --filter=test_patient_create_form_fails
    public function test_patient_create_form_fails()
    {
        $response = $this->postJson('api/patient/create', [
            'age' => 30,
            'email' => 'tropadosemamor.silva@example.com',
            'phone' => '21999999999',
            'cpf' => '12345678901',
            'job_title' => 'Analista',
            'weight' => 75.50,
            'height' => 1.75,
            'company_name' => 'Empresa Teste',
            'q1_headaches' => true,
            'q2_poor_appetite' => true,
            'q3_sleeps_badly' => true,
            'q4_easily_frightened' => true,
            'q5_hands_tremble' => true,
            'q6_nervous_tense_worried' => true,
            'q7_poor_digestion' => true,
            'q8_trouble_thinking_clearly' => true,
            'q9_feels_sad' => true,
            'q10_cries_more' => false,
            'q11_difficulty_enjoying_activities' => false,
            'q12_difficulty_making_decisions' => false,
            'q13_difficulty_at_work' => false,
            'q14_unable_useful_role' => false,
            'q15_lost_interest' => false,
            'q16_feels_worthless' => false,
            'q17_suicidal_thoughts' => false,
            'q18_constantly_tired' => false,
            'q19_tires_easily' => false,
            'q20_stomach_discomfort' => false,
        ]);

        $response->assertUnprocessable();
        $response->assertJsonStructure(['errors' => ['name']]);
    }

    // php artisan test tests/Feature/PatientControllerTest.php --filter=test_patient_filter
    public function test_patient_filter(): void
    {
        $response = $this->actingAs($this->user, 'api')->postJson('api/patient/filter', [
            'status' => 'altered'
        ]);
        $response->assertOk();
        $response->assertJsonStructure(['patients']);
    }

    // php artisan test tests/Feature/PatientControllerTest.php --filter=test_patient_filter_by_question
    public function test_patient_filter_by_question(): void
    {
        $response = $this->actingAs($this->user, 'api')->postJson('api/patient/filterByQuestion', [
            'question' => 'q1_headaches',
            'value' => true
        ]);

        $response->assertOk();
        $response->assertJsonStructure(['patients']);
    }
    // php artisan test tests/Feature/PatientControllerTest.php --filter=test_filter_patient_get_dashboard_stats
    public function test_filter_patient_get_dashboard_stats(): void
    {
        $response = $this->actingAs($this->user, 'api')->getJson('api/patient/dashboard');
        $response->assertOk();
        $response->assertJsonStructure(['stats']);
    }

    // php artisan test tests/Feature/PatientControllerTest.php --filter=test_patient_filter_forbidden
    public function test_patient_filter_forbidden(): void
    {
        $patient = User::create([
            'name'     => 'Candidato',
            'email'    => 'candidato@example.com',
            'password' => Hash::make('123456')
        ]);

        $response = $this->actingAs($patient, 'api')->postJson('api/patient/filter', [
            'status' => 'altered',
        ]);

        $response->assertForbidden();
    }
}
