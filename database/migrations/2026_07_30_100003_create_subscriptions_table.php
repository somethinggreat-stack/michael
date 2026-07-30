<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            // Authorize.Net identifiers. Null until the ARB call succeeds.
            $table->string('authorize_net_subscription_id', 60)->nullable()->unique();
            $table->string('customer_profile_id', 60)->nullable();
            $table->string('customer_payment_profile_id', 60)->nullable();

            $table->string('plan_key', 60);
            $table->string('plan_label', 150);

            // Setup fee charged today, then the monthly amount via ARB.
            $table->decimal('initial_amount', 10, 2);
            $table->decimal('recurring_amount', 10, 2);
            // null = open-ended monthly billing
            $table->unsignedSmallInteger('recurring_occurrences')->nullable();

            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 150);
            $table->string('phone', 40)->nullable();

            $table->enum('status', ['pending', 'active', 'suspended', 'cancelled', 'expired', 'terminated'])
                ->default('pending');

            $table->date('start_date')->nullable();
            $table->date('next_billing_date')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->text('admin_notes')->nullable();
            $table->text('last_error')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
