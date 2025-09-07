<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('proyectos') && !Schema::hasColumn('proyectos', 'created_by')) {
            Schema::table('proyectos', function (Blueprint $table) {
                $table->unsignedBigInteger('created_by')->nullable()->after('monto');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('proyectos') && Schema::hasColumn('proyectos', 'created_by')) {
            Schema::table('proyectos', function (Blueprint $table) {
                $table->dropColumn('created_by');
            });
        }
    }
};

