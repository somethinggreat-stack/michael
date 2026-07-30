<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The leads table already exists from the original build. This extends it
     * for the two real capture points: the branded consultation form on the
     * contact page, and the sitewide popup.
     */
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            // Which capture point this came from — drives the two dashboard
            // sections, so it is indexed.
            $table->enum('source', ['contact_form', 'popup'])
                ->default('popup')
                ->after('id');

            $table->string('monitoring_agency', 60)->nullable()->after('service_interest');

            // Encrypted at rest by the model's `encrypted` cast, so TEXT rather
            // than VARCHAR — ciphertext is far longer than the plaintext.
            $table->text('monitoring_password')->nullable()->after('monitoring_agency');
            $table->text('ssn_last4')->nullable()->after('monitoring_password');

            $table->boolean('sms_consent')->default(false)->after('ssn_last4');

            // Did the server-side hand-off to DisputeFox succeed?
            $table->boolean('forwarded_to_crm')->default(false)->after('admin_notes');
            $table->text('crm_response')->nullable()->after('forwarded_to_crm');

            $table->index('source');
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex(['source']);
            $table->dropColumn([
                'source', 'monitoring_agency', 'monitoring_password',
                'ssn_last4', 'sms_consent', 'forwarded_to_crm', 'crm_response',
            ]);
        });
    }
};
