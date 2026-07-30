<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Three programs on the services page are quoted after a human reads the
     * client's credit report rather than sold at a fixed price. This holds
     * those review requests and the uploaded report.
     */
    public function up(): void
    {
        Schema::create('report_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();

            // Which program they asked to be reviewed for.
            $table->string('plan_key', 60);
            $table->string('plan_label', 150);

            $table->string('first_name', 100);
            $table->string('last_name', 100)->nullable();
            $table->string('email', 150);
            $table->string('phone', 40)->nullable();
            $table->text('message')->nullable();

            // Uploaded report — stored on the private disk, never web-readable.
            $table->string('report_path', 255)->nullable();
            $table->string('report_name', 255)->nullable();

            $table->enum('status', ['new', 'reviewing', 'quoted', 'converted', 'declined'])
                ->default('new');
            $table->text('admin_notes')->nullable();

            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 512)->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('plan_key');
            $table->index('email');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_reviews');
    }
};
