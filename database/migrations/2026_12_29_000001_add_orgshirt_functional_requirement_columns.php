<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 100)->nullable()->unique();
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (!Schema::hasColumn('users', 'failed_login_attempts')) {
                $table->unsignedInteger('failed_login_attempts')->default(0);
            }
            if (!Schema::hasColumn('users', 'locked_until')) {
                $table->timestamp('locked_until')->nullable();
            }
            if (!Schema::hasColumn('users', 'preferred_campaign_id')) {
                $table->unsignedBigInteger('preferred_campaign_id')->nullable();
            }
            if (!Schema::hasColumn('users', 'preferred_design')) {
                $table->string('preferred_design')->nullable();
            }
        });

        Schema::table('shirt_campaigns', function (Blueprint $table) {
            if (!Schema::hasColumn('shirt_campaigns', 'departments')) {
                $table->string('departments')->nullable();
            }
            if (!Schema::hasColumn('shirt_campaigns', 'available_sizes')) {
                $table->string('available_sizes')->default('XS,S,M,L,XL,2XL');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'student_name')) {
                $table->string('student_name')->nullable();
            }
            if (!Schema::hasColumn('orders', 'year_level')) {
                $table->string('year_level')->nullable();
            }
            if (!Schema::hasColumn('orders', 'unit_price')) {
                $table->decimal('unit_price', 8, 2)->default(0);
            }
            if (!Schema::hasColumn('orders', 'order_status')) {
                $table->string('order_status')->default('submitted');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'amount')) {
                $table->decimal('amount', 8, 2)->nullable();
            }
            if (!Schema::hasColumn('payments', 'method')) {
                $table->string('method')->nullable();
            }
            if (!Schema::hasColumn('payments', 'receipt_path')) {
                $table->string('receipt_path')->nullable();
            }
            if (!Schema::hasColumn('payments', 'rejection_remark')) {
                $table->string('rejection_remark', 500)->nullable();
            }
        });
    }

    public function down(): void
    {
        // Intentionally non-destructive: these compatibility columns may contain live data.
    }
};
