<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_number', 60)->unique();
            $table->string('transaction_id', 60)->nullable()->index();
            $table->string('auth_code', 20)->nullable();

            $table->foreignId('subscription_id')->nullable()
                ->constrained('subscriptions')->nullOnDelete();

            $table->string('plan_key', 60);
            $table->string('plan_label', 150);
            $table->decimal('amount', 10, 2);

            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 150);
            $table->string('phone', 40)->nullable();

            $table->string('address', 255)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 20)->nullable();
            $table->string('zip', 20)->nullable();

            // Card data we are allowed to retain. The PAN itself is never
            // written to disk anywhere in this application.
            $table->string('card_last_four', 4)->nullable();
            $table->string('card_type', 30)->nullable();

            $table->enum('status', ['approved', 'declined', 'error', 'refunded', 'voided'])
                ->default('approved');
            $table->string('response_code', 10)->nullable();
            $table->text('response_message')->nullable();

            // Set when the payment arrived from an ARB recurring charge rather
            // than a checkout submission.
            $table->boolean('is_recurring')->default(false);

            $table->string('ip_address', 45)->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('email');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
