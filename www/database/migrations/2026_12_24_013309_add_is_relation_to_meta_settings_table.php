<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meta_settings', function (Blueprint $table) {
            $table->boolean('is_relation')->default(false)->after('render_icon');
        });
    }

    public function down(): void
    {
        Schema::table('meta_settings', function (Blueprint $table) {
            $table->dropColumn('is_relation');
        });
    }
};
