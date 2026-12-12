<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('age');
            $table->string('email');
            $table->string('phone');
            $table->string('cpf');
            $table->string('job_title');
            $table->decimal('weight', 5, 2);
            $table->decimal('height', 3, 2);
            $table->string('company_name');
            $table->boolean('q1_headaches')->default(false);
            $table->boolean('q2_poor_appetite')->default(false);
            $table->boolean('q3_sleeps_badly')->default(false);
            $table->boolean('q4_easily_frightened')->default(false);
            $table->boolean('q5_hands_tremble')->default(false);
            $table->boolean('q6_nervous_tense_worried')->default(false);
            $table->boolean('q7_poor_digestion')->default(false);
            $table->boolean('q8_trouble_thinking_clearly')->default(false);
            $table->boolean('q9_feels_sad')->default(false);
            $table->boolean('q10_cries_more')->default(false);
            $table->boolean('q11_difficulty_enjoying_activities')->default(false);
            $table->boolean('q12_difficulty_making_decisions')->default(false);
            $table->boolean('q13_difficulty_at_work')->default(false);
            $table->boolean('q14_unable_useful_role')->default(false);
            $table->boolean('q15_lost_interest')->default(false);
            $table->boolean('q16_feels_worthless')->default(false);
            $table->boolean('q17_suicidal_thoughts')->default(false);
            $table->boolean('q18_constantly_tired')->default(false);
            $table->boolean('q19_tires_easily')->default(false);
            $table->boolean('q20_stomach_discomfort')->default(false);
            $table->unsignedTinyInteger('score')->default(0);
            $table->enum('status', ['normal', 'altered'])->default('normal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};