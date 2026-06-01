<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('materials') && ! Schema::hasTable('contents')) {
            Schema::rename('materials', 'contents');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('contents') && ! Schema::hasTable('materials')) {
            Schema::rename('contents', 'materials');
        }
    }
};
