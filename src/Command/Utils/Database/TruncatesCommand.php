<?php

namespace App\Command\Utils\Database;

use Doctrine\DBAL\Schema\Table;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class TruncatesCommand extends Command
{
    protected static $defaultName = 'crm:util:database:truncates';
    /**
     * @var EntityManagerInterface
     */
    protected $entityManager;

    public function __construct(
        EntityManagerInterface $entityManager,
        string $name = null
    ) {
        $this->entityManager = $entityManager;
        parent::__construct($name);
    }

    protected function configure()
    {
        $this
            ->setDescription('Truncates all existing table.')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $io = new SymfonyStyle($input, $output);
        $conn = $this->entityManager->getConnection();
        $conn->beginTransaction();
        /** @var Table[] $tables */
        $tables = $this->entityManager->getConnection()->getSchemaManager()->listTables();

        try {
            $conn->query('SET FOREIGN_KEY_CHECKS=0');
            foreach ($tables as $table) {
                $conn->query('TRUNCATE TABLE '.$table->getName());

                if ($table->getName() != 'migration_versions') {
                    $conn->query('DROP TABLE '.$table->getName());
                }
            }
            $conn->query('SET FOREIGN_KEY_CHECKS=1');
            $conn->commit();
            $this->entityManager->flush();
        } catch (\Exception $exception) {
            $conn->rollBack();
            $io->error('cant\'t truncate. Reason '.$exception->getMessage());
        }

        $io->success('All tables as truncated');
    }
}
