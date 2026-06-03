<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('generic_name', 255);
            $table->string('brand_name', 255);
            $table->string('strength', 100)->nullable();
            $table->string('dosage_form', 50)->nullable();
            $table->string('manufacturer', 255)->nullable();
            $table->boolean('status')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['generic_name', 'brand_name', 'manufacturer']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
