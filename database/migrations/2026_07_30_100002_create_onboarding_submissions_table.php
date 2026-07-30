<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('onboarding_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();

            // ── Identity ──
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->string('suffix', 10)->nullable();
            $table->string('email', 150);
            $table->string('phone', 40);
            $table->date('date_of_birth');

            // Encrypted at rest via the model's `encrypted` cast. Ciphertext is
            // far longer than the plaintext, so these must be TEXT, not VARCHAR.
            $table->text('ssn');

            // ── Address ──
            $table->string('current_address', 200);
            $table->string('address_line2', 200)->nullable();
            $table->string('city', 100);
            $table->string('state', 60);
            $table->string('zipcode', 20);

            // ── Credit monitoring login ──
            // Encrypted at rest. Used once to pull the client's 3-bureau report.
            $table->string('credit_monitoring_name', 100)->nullable();
            $table->text('credit_monitoring_username');
            $table->text('credit_monitoring_password');
            $table->text('credit_monitoring_security_answer')->nullable();

            // ── Uploaded documents ──
            // Paths on the 'private' disk (storage/app/private), never public.
            $table->string('drivers_license_path', 255)->nullable();
            $table->string('drivers_license_name', 255)->nullable();
            $table->string('ssn_card_path', 255)->nullable();
            $table->string('ssn_card_name', 255)->nullable();
            $table->string('proof_of_address_path', 255)->nullable();
            $table->string('proof_of_address_name', 255)->nullable();

            // ── Service agreement ──
            $table->string('agreement_signature', 150)->nullable();
            $table->timestamp('agreement_signed_at')->nullable();
            $table->string('agreement_ip', 45)->nullable();

            // ── Pipeline ──
            $table->enum('status', ['new', 'in_review', 'active', 'completed', 'rejected'])
                ->default('new');
            $table->text('admin_notes')->nullable();

            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 512)->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('email');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('onboarding_submissions');
    }
};
