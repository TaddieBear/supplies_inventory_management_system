<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ---- USERS ----
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('fname');
            $table->string('lname');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
<<<<<<< HEAD
            $table->timestamp('password_changed_at')->nullable();
=======
             $table->timestamp('password_changed_at')->nullable();
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            $table->enum('user_type', ['admin', 'teacher'])->default('teacher');
            $table->enum('status', ['approved', 'pending', 'banned'])->default('pending');
            $table->rememberToken();
            $table->timestamps();
        });

        // Password resets
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Sessions
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // ---- CATEGORIES ----
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('category_name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ---- SUPPLIES ----
        Schema::create('supplies', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('item_name');
            $table->text('description')->nullable();
            $table->unsignedInteger('quantity')->default(0);
            $table->string('unit', 50)->nullable(); // e.g. pcs, box, ream

            // 👇 NEW COLUMN for consumable / non-consumable
            $table->enum('item_type', ['consumable', 'non_consumable'])
                ->default('consumable');

            // 👇 NEW COLUMN for supply image
            $table->string('supply_img')->nullable();
            $table->string('qr_code_path')->nullable();

            $table->timestamps();
        });

        // ---- REQUESTS ----
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['pending', 'approved', 'denied'])->default('pending');

            // ✅ Priority-related columns
            $table->boolean('is_priority')->default(false)->after('status');
            $table->timestamp('priority_date')->nullable()->after('is_priority');
            $table->text('priority_reason')->nullable()->after('priority_date');

            $table->timestamp('requested_at')->useCurrent();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('remarks')->nullable(); // ✅ Added remarks column
            $table->timestamps();
        });


        // ---- REQUEST ITEMS ----
        Schema::create('request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $table->foreignId('supply_id')->nullable()->constrained('supplies')->nullOnDelete();
<<<<<<< HEAD
            $table->string('custom_item_name')->nullable();
=======
             $table->string('custom_item_name')->nullable();
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            $table->text('custom_item_description')->nullable();
            $table->unsignedInteger('quantity');
            $table->integer('approved_quantity')->nullable(); // <-- added approved_quantity column
            $table->timestamps();
        });


        // ---- AUDIT LOGS (optional) ----
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('action'); // e.g. "Added 20 pencils"
            $table->timestamps();
        });

<<<<<<< HEAD
        Schema::create('notifications', function (Blueprint $table) {
=======
         Schema::create('notifications', function (Blueprint $table) {
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('info'); // success, warning, info, danger, approved, rejected, pending
            $table->string('link')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('request_items');
        Schema::dropIfExists('requests');
        Schema::dropIfExists('supplies');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('notifications');
    }
};

