<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $columnsToDrop = array_values(array_filter(
            ['whatsapp_opt_in', 'whatsapp_opted_in_at'],
            static fn (string $column): bool => Schema::hasColumn('users', $column),
        ));

        if ($columnsToDrop === []) {
            return;
        }

        Schema::table('users', function (Blueprint $table) use ($columnsToDrop): void {
            $table->dropColumn($columnsToDrop);
        });
    }

    /**
     * Restore the removed columns; previously stored consent values cannot be recovered.
     */
    public function down(): void
    {
        $hasOptIn = Schema::hasColumn('users', 'whatsapp_opt_in');
        $hasOptedInAt = Schema::hasColumn('users', 'whatsapp_opted_in_at');

        if ($hasOptIn && $hasOptedInAt) {
            return;
        }

        Schema::table('users', function (Blueprint $table) use ($hasOptIn, $hasOptedInAt): void {
            if (! $hasOptIn) {
                $table->boolean('whatsapp_opt_in')->default(false);
            }

            if (! $hasOptedInAt) {
                $table->timestamp('whatsapp_opted_in_at')->nullable();
            }
        });
    }
};
