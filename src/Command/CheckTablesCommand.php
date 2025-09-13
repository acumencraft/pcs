<?php
// src/Command/CheckTablesCommand.php
namespace App\Command;

use Doctrine\DBAL\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:check-tables',
    description: 'Checks the structure of tables in the database',
)]
class CheckTablesCommand extends Command
{
    private Connection $connection;

    public function __construct(Connection $connection)
    {
        parent::__construct();
        $this->connection = $connection;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        $tables = ['project', 'program', 'blog_post', 'research_paper', 'statistics', 'page', 'societies'];
        
        foreach ($tables as $table) {
            $io->section("Table: {$table}");
            
            $columns = $this->connection->createSchemaManager()->listTableColumns($table);
            
            $rows = [];
            foreach ($columns as $column) {
                $rows[] = [
                    $column->getName(),
                    $column->getType()->getName(),
                    $column->getNotnull() ? 'NOT NULL' : 'NULL',
                    $column->getDefault(),
                    $column->getComment(),
                ];
            }
            
            $io->table(
                ['Column Name', 'Type', 'Nullable', 'Default', 'Comment'],
                $rows
            );
        }
        
        return Command::SUCCESS;
    }
}