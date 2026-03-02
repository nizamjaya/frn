<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('weigh_tickets', function (Blueprint $table) {
            $table->string('notes', 500)->nullable()->after('weigh_fee');
        });
    }

    public function down(): void
    {
        Schema::table('weigh_tickets', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
    }
};

