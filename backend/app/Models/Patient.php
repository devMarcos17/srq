<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'age',
    'email',
    'phone',
    'cpf',
    'job_title',
    'status',
    'weight',
    'height',
    'company_name',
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
])]
class Patient extends Model
{
    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'height' => 'decimal:2',
            'q1_headaches' => 'boolean',
            'q2_poor_appetite' => 'boolean',
            'q3_sleeps_badly' => 'boolean',
            'q4_easily_frightened' => 'boolean',
            'q5_hands_tremble' => 'boolean',
            'q6_nervous_tense_worried' => 'boolean',
            'q7_poor_digestion' => 'boolean',
            'q8_trouble_thinking_clearly' => 'boolean',
            'q9_feels_sad' => 'boolean',
            'q10_cries_more' => 'boolean',
            'q11_difficulty_enjoying_activities' => 'boolean',
            'q12_difficulty_making_decisions' => 'boolean',
            'q13_difficulty_at_work' => 'boolean',
            'q14_unable_useful_role' => 'boolean',
            'q15_lost_interest' => 'boolean',
            'q16_feels_worthless' => 'boolean',
            'q17_suicidal_thoughts' => 'boolean',
            'q18_constantly_tired' => 'boolean',
            'q19_tires_easily' => 'boolean',
            'q20_stomach_discomfort' => 'boolean',
        ];
    }
}