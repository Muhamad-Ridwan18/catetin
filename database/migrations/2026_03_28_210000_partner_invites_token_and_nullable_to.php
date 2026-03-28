<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partner_invites', function (Blueprint $table) {
            $table->dropForeign(['to_user_id']);
        });

        Schema::table('partner_invites', function (Blueprint $table) {
            $table->string('token', 64)->nullable()->unique()->after('id');
            $table->unsignedBigInteger('to_user_id')->nullable()->change();
        });

        Schema::table('partner_invites', function (Blueprint $table) {
            $table->foreign('to_user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('partner_invites', function (Blueprint $table) {
            $table->dropForeign(['to_user_id']);
        });

        Schema::table('partner_invites', function (Blueprint $table) {
            $table->dropColumn('token');
            $table->unsignedBigInteger('to_user_id')->nullable(false)->change();
        });

        Schema::table('partner_invites', function (Blueprint $table) {
            $table->foreign('to_user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }
};
