<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('sync_contributions_to_transactions')->default(false)->after('partner_id');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('contribution_id')
                ->nullable()
                ->unique()
                ->after('user_id')
                ->constrained('contributions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('contribution_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('sync_contributions_to_transactions');
        });
    }
};
