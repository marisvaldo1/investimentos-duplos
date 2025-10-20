<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('ip_ultimo_acesso')->nullable()->after('password');
            $table->timestamp('data_ultimo_login')->nullable()->after('ip_ultimo_acesso');
            $table->boolean('logado_atualmente')->default(false)->after('data_ultimo_login');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ip_ultimo_acesso', 'data_ultimo_login', 'logado_atualmente']);
        });
    }
};
