<?php

declare(strict_types=1);

/**
 * ChallengeDatabase bootstraps a SQLite database whose users_<random> table
 * stores the admin flag and a decoy guest user. The random table name is
 * persisted in /tmp so players must enumerate it via SQLi-style techniques.
 */
final class ChallengeDatabase
{
    private const TABLE_FILE = 'ctf_random_users_table.txt';
    private const DB_FILE = 'ctf_random_users.sqlite';

    private SQLite3 $connection;
    private string $tableName;
    private string $dbPath;
    private string $tableMetadataPath;

    public function __construct()
    {
        $tempDir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR);
        $this->dbPath = $tempDir . DIRECTORY_SEPARATOR . self::DB_FILE;
        $this->tableMetadataPath = $tempDir . DIRECTORY_SEPARATOR . self::TABLE_FILE;

        $needsBootstrap = !file_exists($this->dbPath) || !file_exists($this->tableMetadataPath);

        if ($needsBootstrap) {
            $this->bootstrapDatabase();
            return;
        }

        $this->connection = new SQLite3($this->dbPath);
        $this->connection->enableExceptions(true);
        $tableName = trim((string)file_get_contents($this->tableMetadataPath));

        if ($tableName === '') {
            $this->bootstrapDatabase();
            return;
        }

        $this->tableName = $tableName;
    }

    public function getTableName(): string
    {
        return $this->tableName;
    }

    public function queryUnsafe(string $sql): SQLite3Result
    {
        return $this->connection->query($sql);
    }

    private function bootstrapDatabase(): void
    {
        if (file_exists($this->dbPath)) {
            unlink($this->dbPath);
        }

        $this->connection = new SQLite3($this->dbPath);
        $this->connection->enableExceptions(true);

        $this->tableName = sprintf(
            'users_%u',
            random_int(1 << 32, (1 << 33) - 1)
        );

        if (file_put_contents($this->tableMetadataPath, $this->tableName) === false) {
            throw new RuntimeException('Unable to persist table metadata.');
        }

        $this->connection->exec("CREATE TABLE {$this->tableName} (username TEXT, password TEXT)");
        $this->seedUsers();
    }

    private function seedUsers(): void
    {
        $this->insertUser('admin', $this->readFlag());
        $this->insertUser('guest', 'password');
    }

    private function insertUser(string $username, string $password): void
    {
        $statement = $this->connection->prepare(
            "INSERT INTO {$this->tableName} (username, password) VALUES (:username, :password)"
        );

        if ($statement === false) {
            throw new RuntimeException('Failed to seed users table.');
        }

        $statement->bindValue(':username', $username, SQLITE3_TEXT);
        $statement->bindValue(':password', $password, SQLITE3_TEXT);
        $statement->execute();
        $statement->close();
    }

    private function readFlag(): string
    {
        $flagPath = '/flag';

        if (is_readable($flagPath)) {
            $contents = trim((string)file_get_contents($flagPath));
            if ($contents !== '') {
                return $contents;
            }
        }

        return 'Securinets{z1d_enz3l_3aych_w3ld1}';
    }
}
