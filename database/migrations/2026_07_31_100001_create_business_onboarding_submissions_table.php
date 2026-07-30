<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Business Credit Compliance Setup is a business service, so it needs its
     * own intake. The personal credit-repair onboarding asks for an SSN, a
     * driver's licence and a credit-monitoring login, none of which apply to
     * an entity file.
     */
    public function up(): void
    {
        Schema::create('business_onboarding_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();

            // ── The business ──
            $table->string('business_name', 200);
            $table->string('dba_name', 200)->nullable();
            $table->string('entity_type', 60);
            $table->string('formation_state', 60);
            $table->year('year_formed')->nullable();
            $table->string('industry', 150)->nullable();
            $table->string('website', 200)->nullable();

            // EIN is a business identifier, but it is still sensitive enough to
            // encrypt at rest — hence TEXT rather than VARCHAR.
            $table->text('ein')->nullable();
            $table->string('duns_number', 30)->nullable();

            // ── Business address ──
            $table->string('business_address', 200);
            $table->string('address_line2', 200)->nullable();
            $table->string('city', 100);
            $table->string('state', 60);
            $table->string('zipcode', 20);
            $table->string('business_phone', 40)->nullable();

            // ── Owner / contact ──
            $table->string('owner_first_name', 100);
            $table->string('owner_last_name', 100);
            $table->string('owner_title', 100)->nullable();
            $table->string('email', 150);
            $table->string('phone', 40);
            $table->unsignedTinyInteger('ownership_percentage')->nullable();

            // ── Goals ──
            $table->string('funding_goal', 100)->nullable();
            $table->text('notes')->nullable();

            // ── Documents (private disk) ──
            $table->string('ein_letter_path', 255)->nullable();
            $table->string('ein_letter_name', 255)->nullable();
            $table->string('formation_docs_path', 255)->nullable();
            $table->string('formation_docs_name', 255)->nullable();
            $table->string('owner_id_path', 255)->nullable();
            $table->string('owner_id_name', 255)->nullable();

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
        Schema::dropIfExists('business_onboarding_submissions');
    }
};
