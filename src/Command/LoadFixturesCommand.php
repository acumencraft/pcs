<?php

namespace App\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:load-fixtures',
    description: 'Load test data fixtures into the database',
)]
class LoadFixturesCommand extends Command
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Clear the database (optional - uncomment if needed)
        // $this->clearDatabase($io);

        // Run the fixtures command
        $command = 'php bin/console doctrine:fixtures:load --no-interaction';
        $io->note('Running: ' . $command);
        
        $process = proc_open($command, [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ], $pipes);

        $result = stream_get_contents($pipes[1]);
        $errors = stream_get_contents($pipes[2]);
        
        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($process);

        if ($errors) {
            $io->error('Errors occurred during fixture loading:');
            $io->text($errors);
            return Command::FAILURE;
        }

        $io->success('Fixtures loaded successfully!');
        $io->text($result);

        // Show the test users credentials
        $io->section('Test Users');
        $io->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin', 'admin@example.com', 'password'],
                ['Editor', 'editor@example.com', 'password'],
                ['Reviewer', 'reviewer@example.com', 'password'],
                ['Regular User', 'user@example.com', 'password'],
            ]
        );

        $io->section('Test Content');
        $io->table(
            ['Type', 'Title', 'Status', 'Created By'],
            [
                ['Project', 'Test Draft Project', 'Draft', 'user@example.com'],
                ['Project', 'Test Submitted Project', 'Pending Review', 'user@example.com'],
                ['Project', 'Test Published Project', 'Published', 'editor@example.com'],
                ['Project', 'Test Archived Project', 'Archived', 'editor@example.com'],
                ['Project', 'Test Rejected Project', 'Rejected', 'user@example.com'],
                ['Project', 'Editor Draft Project', 'Draft', 'editor@example.com'],
                ['Project', 'Reviewer Draft Project', 'Draft', 'reviewer@example.com'],
            ]
        );

        return Command::SUCCESS;
    }

    private function clearDatabase(SymfonyStyle $io): void
    {
        $io->section('Clearing database');
        
        // List of entity tables to truncate in the correct order to avoid foreign key constraints
        $tables = [
            'content_reviews',
            'projects', 
            'users'
        ];
        
        $connection = $this->entityManager->getConnection();
        
        // Disable foreign key checks temporarily
        $connection->executeQuery('SET FOREIGN_KEY_CHECKS=0');
        
        foreach ($tables as $table) {
            $io->text("Truncating table: $table");
            $connection->executeQuery("TRUNCATE TABLE $table");
        }
        
        // Re-enable foreign key checks
        $connection->executeQuery('SET FOREIGN_KEY_CHECKS=1');
        
        $io->success('Database cleared');
    }
}