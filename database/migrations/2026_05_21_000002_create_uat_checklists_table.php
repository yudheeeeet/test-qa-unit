<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uat_checklists', function (Blueprint $table) {
            $table->id();
            $table->string('module');
            $table->string('scenario');
            $table->text('expected_result');
            $table->enum('status', ['PASS', 'FAIL'])->default('PASS');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uat_checklists');
    }
};
