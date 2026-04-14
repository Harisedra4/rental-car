<?php

namespace App\Legacy\Repository;


use App\Legacy\Service\Database\Connector;

Abstract class AbstractRepository
{
    /**
     * @var Connector $databaseConnector
     */
    protected $databaseConnector;

    public function __construct(Connector $databaseConnector)
    {
        $this->databaseConnector = $databaseConnector;
    }

    /**
     * Find one record
     *
     * @param string $query
     * @param array $params
     * @return mixed
     * @throws \Doctrine\DBAL\Driver\Exception
     * @throws \Doctrine\DBAL\Exception
     */
    public function findOne(string $query, array $params = [])
    {
        $query = $this->databaseConnector->getConnection()->prepare($query);

        foreach ($params as $key => $param) {
            $query->bindValue($key, $param);
        }

        $stmt = $query->executeQuery();

        return $stmt->fetchAssociative();
    }

    /**
     * Fetch all records
     *
     * @param string $query
     * @param array $params
     *
     * @return mixed[]
     * @throws \Doctrine\DBAL\Driver\Exception
     * @throws \Doctrine\DBAL\Exception
     */
    public function findAll(string $query, array $params = [])
    {
        $query = $this->databaseConnector->getConnection()->prepare($query);

        foreach ($params as $key => $param) {
            $query->bindValue($key, $param);
        }

        $stmt = $query->executeQuery();

        return $stmt->fetchAllAssociative();
    }

    /**
     * Get result count
     *
     * @param string $query
     * @param array $params
     * @return mixed
     * @throws \Doctrine\DBAL\DBALException
     */
    public function count(string $query, array $params = [])
    {
        $query = $this->databaseConnector->getConnection()->prepare($query);

        foreach ($params as $key => $param) {
            $query->bindValue($key, $param);
        }

        $stmt = $query->executeQuery();

        return $stmt->rowCount();
    }

    /**
     * @param string $query
     * @param array $param
     * @return bool
     * @throws \Doctrine\DBAL\Driver\Exception
     * @throws \Doctrine\DBAL\Exception
     */
    public function update(string $query, array $param = [])
    {
        $query = $this->databaseConnector->getConnection()->prepare($query);

        $query->executeQuery($param);

        return true;
    }
}
