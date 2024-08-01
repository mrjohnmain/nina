<?php
namespace MrJohnMain\Nina\Tests\DBImporter;

/**
 * Get database connection for testing
 */
class DatabaseConnection
{
    /**
     * @noinspection PhpComposerExtensionStubsInspection
     *
     * @param \PDO|null $pdo
     */
    public function __construct(protected ?\PDO $pdo = null)
    {
        $dsn = sprintf('mysql:host=%s;', $this->getHost());

        [ $username, $password ] = $this->getCredentials();

        $this->pdo = new \PDO($dsn, $username, $password);
    }

    /**
     * Get database host
     *
     * @return string
     */
    protected function getHost(): string
    {
        return env('DB_HOST');
    }

    /**
     * Get database credentials from environment variables
     *
     * @return array
     */
    protected function getCredentials(): array
    {
        return [
            env('DB_USERNAME'),
            env('DB_PASSWORD'),
        ];
    }

    /**
     * Run raw SQL query
     *
     * @param string $sql
     * @return bool
     */
    public function runQuery(string $sql): bool
    {
        return boolval($this->pdo->exec($sql));
    }
}