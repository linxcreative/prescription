<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_diagnoses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('prescription_templates')->cascadeOnDelete();
            $table->foreignId('diagnosis_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['template_id', 'diagnosis_id'], 'td_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_diagnoses');
    }
};
