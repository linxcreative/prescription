<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescription_investigations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained()->cascadeOnDelete();
            $table->foreignId('investigation_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['prescription_id', 'investigation_id'], 'pi_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_investigations');
    }
};
