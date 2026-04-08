<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('valuation_banks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->timestamps();
        });

        Schema::create('valuation_property_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('valuation_bank_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_id')->constrained('valuation_banks')->onDelete('cascade');
            $table->foreignId('property_type_id')->constrained('valuation_property_types')->onDelete('cascade');
            $table->json('fields');
            $table->timestamps();
        });

        Schema::create('valuation_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_id')->constrained('valuation_banks')->onDelete('cascade');
            $table->foreignId('property_type_id')->constrained('valuation_property_types')->onDelete('cascade');
            $table->string('agent_name')->nullable();
            $table->string('address');
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('status')->default('PENDING'); // PENDING, SURVEYED, VERIFIED
            $table->json('data')->nullable(); // Pre-fill or extra data
            $table->timestamps();
        });


        Schema::create('valuation_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('valuation_leads')->onDelete('cascade');
            $table->json('data');
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->timestamps();
        });

        Schema::table('attendance_employees', function (Blueprint $table) {
            $table->string('latitude')->nullable()->after('clock_out');
            $table->string('longitude')->nullable()->after('latitude');
            $table->decimal('km_travelled', 10, 2)->default(0)->after('longitude');
        });

    }

    public function down()
    {
        Schema::dropIfExists('valuation_submissions');
        Schema::dropIfExists('valuation_leads');
        Schema::dropIfExists('valuation_bank_forms');
        Schema::dropIfExists('valuation_property_types');
        Schema::dropIfExists('valuation_banks');
    }
};
