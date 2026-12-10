<?php

use Illuminate\Database\Migrations\Migration;

/**
 * The original monolithic schema was superseded by the ordered, normalized
 * migrations dated 2026_01_01_*. Keeping this migration as a no-op preserves
 * migration history without attempting to create the same tables twice.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Schema is created by the normalized 2026 migrations.
    }

    public function down(): void
    {
        // The normalized migrations own the tables and their rollback order.
    }
};
