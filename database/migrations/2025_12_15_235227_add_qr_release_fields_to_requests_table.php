<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            // QR token for verification
            $table->string('qr_token', 64)->nullable()->unique()->after('remarks');
            $table->timestamp('qr_generated_at')->nullable()->after('qr_token');
            
            // Release tracking
            $table->boolean('is_released')->default(false)->after('qr_generated_at');
            $table->timestamp('released_at')->nullable()->after('is_released');
            $table->unsignedBigInteger('released_by')->nullable()->after('released_at');
            
            // Foreign key for admin who released
            $table->foreign('released_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
                  
            // Add index for faster queries
            $table->index(['status', 'is_released']);
            $table->index('qr_token');
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropForeign(['released_by']);
            $table->dropIndex(['status', 'is_released']);
            $table->dropIndex(['qr_token']);
            
            $table->dropColumn([
                'qr_token',
                'qr_generated_at',
                'is_released',
                'released_at',
                'released_by'
            ]);
        });
    }
};