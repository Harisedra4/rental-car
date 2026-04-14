<?php

namespace App\Legacy\Service\Database;



use Doctrine\DBAL\Configuration;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Exception;

class Connector
{
    /**
     *
     */
    private $connection;

    /**
     * @var string $config
     */
    private $config;

    /**
     * @var bool $isConnected
     */
    private $isConnected = false;

    public function __construct(string $config)
    {
       $this->config = $config;
    }

    /**
     * @return Connection
     * @throws Exception
     */
    public function getConnection(): Connection
    {
        if (!$this->isConnected) {
            $this->connect();
        }

        return $this->connection;
    }

    /**
     * @return Connection
     * @throws Exception
     */
    private function connect(): Connection
    {
        try {
            $dbalConfig = new Configuration();

            $connectionParams = [
                'url' => $this->config,
            ];

            $this->connection = DriverManager::getConnection($connectionParams, $dbalConfig);
            $this->isConnected = true;

            return $this->connection;
        } catch (Exception $exception) {
            throw new Exception('Connection to wp database failed');
        }
    }
}
