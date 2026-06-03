<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescription_procedures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained()->cascadeOnDelete();
            $table->foreignId('procedure_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['prescription_id', 'procedure_id'], 'pp_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_procedures');
    }
};
