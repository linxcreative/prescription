<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('prescription_templates')->cascadeOnDelete();
            $table->foreignId('follow_up_id')->constrained('follow_ups')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['template_id', 'follow_up_id'], 'tfu_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_follow_ups');
    }
};
