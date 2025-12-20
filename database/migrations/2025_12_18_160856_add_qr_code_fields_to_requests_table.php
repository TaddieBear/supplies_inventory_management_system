<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->string('qr_token', 100)->nullable()->unique()->after('remarks');
            $table->text('qr_code_svg')->nullable()->after('qr_token');
            $table->timestamp('qr_generated_at')->nullable()->after('qr_code_svg');
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn(['qr_token', 'qr_code_svg', 'qr_generated_at']);
        });
    }
};