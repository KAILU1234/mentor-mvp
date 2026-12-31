<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedSmallInteger('level')->nullable()->after('role');
            $table->unsignedTinyInteger('experience_level')->nullable()->after('level');
            $table->unsignedSmallInteger('capacity')->default(3)->after('experience_level');
            $table->boolean('approved')->default(false)->after('capacity');
            $table->boolean('accepting')->default(true)->after('approved');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'level',
                'experience_level',
                'capacity',
                'approved',
                'accepting',
            ]);
        });
    }
};
