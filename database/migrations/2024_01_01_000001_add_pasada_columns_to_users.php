
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'language' => ! Schema::hasColumn('users', 'language'),
            'ticket_style' => ! Schema::hasColumn('users', 'ticket_style'),
            'last_login_at' => ! Schema::hasColumn('users', 'last_login_at'),
        ];

        Schema::table('users', function (Blueprint $table) use ($columns) {
            if ($columns['language']) {
                $table->string('language', 5)->default('en');
            }

            if ($columns['ticket_style']) {
                $table->string('ticket_style', 12)->default('obsidian');
            }

            if ($columns['last_login_at']) {
                $table->timestamp('last_login_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        $columns = ['language', 'ticket_style', 'last_login_at'];

        foreach ($columns as $column) {
            if (Schema::hasColumn('users', $column)) {
                Schema::table('users', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
