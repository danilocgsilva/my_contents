<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meta_settings', function (Blueprint $table) {
            $table->string('meta_name')->primary();
            $table->boolean('render_icon')->default(false);
        });

        // migrate existing render_icon values from prominent_metas
        DB::table('prominent_metas')->where('render_icon', true)->get()
            ->each(fn($row) => DB::table('meta_settings')->insert([
                'meta_name'   => $row->meta_name,
                'render_icon' => true,
            ]));

        Schema::table('prominent_metas', function (Blueprint $table) {
            $table->dropColumn('render_icon');
        });
    }

    public function down(): void
    {
        Schema::table('prominent_metas', function (Blueprint $table) {
            $table->boolean('render_icon')->default(false);
        });

        DB::table('meta_settings')->where('render_icon', true)->get()
            ->each(fn($row) => DB::table('prominent_metas')
                ->where('meta_name', $row->meta_name)
                ->update(['render_icon' => true])
            );

        Schema::dropIfExists('meta_settings');
    }
};
