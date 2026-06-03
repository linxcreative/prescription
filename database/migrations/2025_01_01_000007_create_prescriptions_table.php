<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->string('prescription_no', 50)->unique();
            $table->date('prescription_date');
            $table->string('patient_name', 255);
            $table->integer('age')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('mobile', 50)->nullable();
            $table->text('address')->nullable();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->text('clinical_note')->nullable();
            $table->date('followup_date')->nullable();
            $table->string('status', 50)->default('active');

            $table->string('va_od_unaided', 50)->nullable();
            $table->string('va_od_corrected', 50)->nullable();
            $table->string('va_os_unaided', 50)->nullable();
            $table->string('va_os_corrected', 50)->nullable();
            $table->string('refraction_od_sph', 50)->nullable();
            $table->string('refraction_od_cyl', 50)->nullable();
            $table->string('refraction_od_axis', 50)->nullable();
            $table->string('refraction_od_add', 50)->nullable();
            $table->string('refraction_os_sph', 50)->nullable();
            $table->string('refraction_os_cyl', 50)->nullable();
            $table->string('refraction_os_axis', 50)->nullable();
            $table->string('refraction_os_add', 50)->nullable();
            $table->string('iop_od', 50)->nullable();
            $table->string('iop_os', 50)->nullable();
            $table->text('slit_lamp_findings')->nullable();
            $table->text('fundus_findings')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('prescription_date');
            $table->index('doctor_id');
            $table->index('patient_name');
            $table->index('mobile');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
