<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meta_terms', function (Blueprint $table) {
            $table->dropUnique(['meta_name', 'value']);
            $table->dropColumn('meta_name');
            $table->unique('value');
        });
    }

    public function down(): void
    {
        Schema::table('meta_terms', function (Blueprint $table) {
            $table->dropUnique(['value']);
            $table->string('meta_name')->default('');
            $table->unique(['meta_name', 'value']);
        });
    }
};
