<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Adds the Free Downloads opt-in as a third lead source.
     *
     * Uses raw SQL rather than Blueprint::enum()->change(), which would require
     * doctrine/dbal and is not installed here. Widening an enum is safe: no
     * existing row can hold a value outside the old set.
     */
    public function up(): void
    {
        DB::statement(
            "ALTER TABLE `leads` MODIFY COLUMN `source`
             ENUM('contact_form','popup','free_download') NOT NULL DEFAULT 'popup'"
        );
    }

    public function down(): void
    {
        // Anything captured from the downloads page is re-labelled as a popup
        // lead so the narrower enum can be restored without losing rows.
        DB::statement("UPDATE `leads` SET `source` = 'popup' WHERE `source` = 'free_download'");

        DB::statement(
            "ALTER TABLE `leads` MODIFY COLUMN `source`
             ENUM('contact_form','popup') NOT NULL DEFAULT 'popup'"
        );
    }
};
