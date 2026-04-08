<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('valuation_leads', function (Blueprint $table) {
            $table->date('due_date')->nullable()->after('status');
        });

        Schema::create('valuation_histories', function (Blueprint $table) {
            $table->id();
            $table->string('address'); // Used to match property historically
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->decimal('amount', 20, 2);
            $table->date('valuation_date');
            $table->foreignId('lead_id')->nullable()->constrained('valuation_leads')->onDelete('set null');
            $table->json('data')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('valuation_histories');
        Schema::table('valuation_leads', function (Blueprint $table) {
            $table->dropColumn('due_date');
        });
    }
};
