<?php

namespace App\Http\Controllers;

use App\Support\Audit;
use Illuminate\Support\Facades\DB;

/** Admin-only SQL backup, streamed so large tables never sit in memory. Every download is logged. */
class BackupController extends Controller
{
    public function __invoke()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        Audit::log('backup.downloaded');

        $connection = DB::connection();
        $pdo = $connection->getPdo();
        $driver = $connection->getDriverName();
        $name = 'pasada-backup-'.now()->format('Ymd-His').'.sql';

        return response()->streamDownload(function () use ($connection, $pdo, $driver) {
            echo "-- PASADA backup ".now()->toDateTimeString()."\n";
            echo $driver === 'mysql' ? "SET FOREIGN_KEY_CHECKS=0;\n\n" : "PRAGMA foreign_keys=OFF;\n\n";

            $tables = $driver === 'mysql'
                ? array_map(fn ($row) => array_values((array) $row)[0], $connection->select('SHOW TABLES'))
                : array_column($connection->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"), 'name');

            foreach ($tables as $table) {
                $quoted = $driver === 'mysql' ? "`{$table}`" : "\"{$table}\"";
                $create = $driver === 'mysql'
                    ? array_values((array) $connection->selectOne("SHOW CREATE TABLE {$quoted}"))[1]
                    : $connection->selectOne('SELECT sql FROM sqlite_master WHERE name = ?', [$table])->sql;

                echo "DROP TABLE IF EXISTS {$quoted};\n{$create};\n";

                foreach ($connection->table($table)->cursor() as $row) {
                    $values = array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values((array) $row));
                    echo "INSERT INTO {$quoted} VALUES (".implode(',', $values).");\n";
                }

                echo "\n";
            }

            echo $driver === 'mysql' ? "SET FOREIGN_KEY_CHECKS=1;\n" : "PRAGMA foreign_keys=ON;\n";
        }, $name, ['Content-Type' => 'application/sql']);
    }
}
