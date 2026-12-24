<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prominent_metas', function (Blueprint $table) {
            $table->boolean('render_icon')->default(false);
        });

        Schema::dropIfExists('meta_icons');

        Schema::create('meta_terms', function (Blueprint $table) {
            $table->id();
            $table->string('meta_name');
            $table->string('value');
            $table->foreignId('icon_id')->constrained('icons')->cascadeOnDelete();
            $table->unique(['meta_name', 'value']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meta_terms');

        Schema::create('meta_icons', function (Blueprint $table) {
            $table->string('meta_name')->primary();
            $table->foreignId('icon_id')->constrained('icons')->cascadeOnDelete();
        });

        Schema::table('prominent_metas', function (Blueprint $table) {
            $table->dropColumn('render_icon');
        });
    }
};
