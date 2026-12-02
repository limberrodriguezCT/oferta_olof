<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('matriculas', function (Blueprint $table): void {
            if (! Schema::hasColumn('matriculas', 'internado')) {
                $table->boolean('internado')->default(false)->after('turno');
            }
        });
    }

    public function down(): void
    {
        Schema::table('matriculas', function (Blueprint $table): void {
            if (Schema::hasColumn('matriculas', 'internado')) {
                $table->dropColumn('internado');
            }
        });
    }
};