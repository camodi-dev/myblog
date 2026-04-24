<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('comments')) {
            return;
        }

        if (! Schema::hasColumn('comments', 'content')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->text('content')->nullable()->after('posts_id');
            });
        }

        foreach (['comment', 'body', 'message'] as $legacyColumn) {
            if (Schema::hasColumn('comments', $legacyColumn)) {
                DB::table('comments')
                    ->whereNull('content')
                    ->update(['content' => DB::raw($legacyColumn)]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
