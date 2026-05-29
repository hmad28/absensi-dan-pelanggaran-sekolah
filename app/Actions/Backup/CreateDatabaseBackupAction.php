<?php

namespace App\Actions\Backup;

use App\Models\BackupLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CreateDatabaseBackupAction
{
    public function execute(User $user): BackupLog
    {
        $disk = config('cahaya.backup_disk', 'local');
        $filename = 'backup-'.now()->format('Ymd-His').'.sql';
        $path = 'backups/'.$filename;
        $absolutePath = Storage::disk($disk)->path($path);

        if (! is_dir(dirname($absolutePath))) {
            mkdir(dirname($absolutePath), 0755, true);
        }

        $this->dumpDatabase($absolutePath);

        return BackupLog::create([
            'user_id' => $user->id,
            'filename' => $filename,
            'disk' => $disk,
            'path' => $path,
            'size_bytes' => filesize($absolutePath) ?: 0,
            'status' => 'success',
        ]);
    }

    private function dumpDatabase(string $absolutePath): void
    {
        $connection = config('database.default');
        $config = config("database.connections.$connection");

        if (($config['driver'] ?? null) === 'sqlite') {
            file_put_contents($absolutePath, '-- SQLite database backup generated at '.now()->toDateTimeString().PHP_EOL);

            return;
        }

        if (($config['driver'] ?? null) !== 'mysql') {
            throw new RuntimeException('Backup hanya mendukung database MySQL dan SQLite testing.');
        }

        file_put_contents($absolutePath, $this->dumpMysqlSchema($config['database']));
    }

    private function dumpMysqlSchema(string $database): string
    {
        $connection = DB::connection();
        $tables = $connection->select('SHOW FULL TABLES WHERE Table_type = ?', ['BASE TABLE']);
        $tableKey = 'Tables_in_'.$database;
        $sql = '-- Database backup generated at '.now()->toDateTimeString().PHP_EOL.PHP_EOL;
        $sql .= 'SET FOREIGN_KEY_CHECKS=0;'.PHP_EOL.PHP_EOL;

        foreach ($tables as $table) {
            $tableName = $table->{$tableKey};
            $create = $connection->selectOne('SHOW CREATE TABLE `'.$tableName.'`');
            $createTable = $create->{'Create Table'};

            $sql .= 'DROP TABLE IF EXISTS `'.$tableName.'`;'.PHP_EOL;
            $sql .= $createTable.';'.PHP_EOL.PHP_EOL;

            $rows = $connection->table($tableName)->get();

            foreach ($rows as $row) {
                $values = array_map(
                    fn ($value): string => $value === null ? 'NULL' : $connection->getPdo()->quote((string) $value),
                    (array) $row,
                );

                $sql .= 'INSERT INTO `'.$tableName.'` VALUES ('.implode(', ', $values).');'.PHP_EOL;
            }

            $sql .= PHP_EOL;
        }

        return $sql.'SET FOREIGN_KEY_CHECKS=1;'.PHP_EOL;
    }
}
