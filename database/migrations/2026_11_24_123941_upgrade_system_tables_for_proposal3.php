
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // USERS
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('student');
            }
            if (!Schema::hasColumn('users', 'department')) {
                $table->string('department')->nullable();
            }
            if (!Schema::hasColumn('users', 'year_level')) {
                $table->string('year_level')->nullable();
            }
            if (!Schema::hasColumn('users', 'section')) {
                $table->string('section')->nullable();
            }
        });

        // ORDERS
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'year_level')) {
                $table->string('year_level')->nullable();
            }
            if (!Schema::hasColumn('orders', 'department')) {
                $table->string('department')->default('BSIT');
            }
            if (!Schema::hasColumn('orders', 'section')) {
                $table->string('section')->nullable();
            }
            if (!Schema::hasColumn('orders', 'apparel_type')) {
                $table->string('apparel_type')->default('T-Shirt');
            }
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status')->default('unpaid');
            }
        });

        // PAYMENTS
        if (Schema::hasColumn('payments', 'proof_image')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('proof_image')->nullable()->change();
            });
        }

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'reference_no')) {
                $table->string('reference_no')->nullable();
            }
        });

        // SHIRT CAMPAIGNS
        Schema::table('shirt_campaigns', function (Blueprint $table) {
            if (!Schema::hasColumn('shirt_campaigns', 'department')) {
                $table->string('department')->default('BSIT');
            }
            if (!Schema::hasColumn('shirt_campaigns', 'apparel_type')) {
                $table->string('apparel_type')->default('T-Shirt');
            }
            if (!Schema::hasColumn('shirt_campaigns', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (!Schema::hasColumn('shirt_campaigns', 'deadline')) {
                $table->date('deadline')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Intentionally non-destructive.
        // Existing user and order data must be preserved.
    }
};
