<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meta_icons', function (Blueprint $table) {
            $table->string('meta_name')->primary();
            $table->foreignId('icon_id')->constrained('icons')->cascadeOnDelete();
        });

        // migrate existing icon assignments from prominent_metas
        DB::table('prominent_metas')
            ->whereNotNull('icon_id')
            ->get()
            ->each(fn($row) => DB::table('meta_icons')->insert([
                'meta_name' => $row->meta_name,
                'icon_id'   => $row->icon_id,
            ]));

        Schema::table('prominent_metas', function (Blueprint $table) {
            $table->dropForeign(['icon_id']);
            $table->dropColumn('icon_id');
        });
    }

    public function down(): void
    {
        Schema::table('prominent_metas', function (Blueprint $table) {
            $table->foreignId('icon_id')->nullable()->constrained('icons')->nullOnDelete();
        });

        DB::table('meta_icons')
            ->get()
            ->each(fn($row) => DB::table('prominent_metas')
                ->where('meta_name', $row->meta_name)
                ->update(['icon_id' => $row->icon_id])
            );

        Schema::dropIfExists('meta_icons');
    }
};
