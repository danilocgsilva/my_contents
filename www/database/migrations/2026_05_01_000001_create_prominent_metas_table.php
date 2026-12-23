<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prominent_metas', function (Blueprint $table) {
            $table->string('meta_name')->primary();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prominent_metas');
    }
};
