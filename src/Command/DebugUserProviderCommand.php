<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(
    name: 'app:debug:user-provider',
    description: 'Debug the user provider authentication',
)]
class DebugUserProviderCommand extends Command
{
    private $entityManager;
    private $appUserProvider;

    public function __construct(
        EntityManagerInterface $entityManager,
        #[Autowire(service: 'security.user.provider.concrete.app_user_provider')] $appUserProvider
    ) {
        $this->entityManager = $entityManager;
        $this->appUserProvider = $appUserProvider;
        
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        // Step 1: Test database connection
        $io->section('Testing database connection');
        try {
            $connection = $this->entityManager->getConnection();
            $connection->connect();
            $io->success('Database connection successful');
            
            // Get connection details
            $params = $connection->getParams();
            $io->writeln('Connection parameters:');
            $io->writeln('- Host: ' . ($params['host'] ?? 'unknown'));
            $io->writeln('- Port: ' . ($params['port'] ?? 'unknown'));
            $io->writeln('- Database: ' . ($params['dbname'] ?? 'unknown'));
            $io->writeln('- User: ' . ($params['user'] ?? 'unknown'));
            $io->writeln('- Driver: ' . ($params['driver'] ?? 'unknown'));
        } catch (\Exception $e) {
            $io->error('Database connection failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
        
        // Step 2: Test User repository
        $io->section('Testing User repository');
        try {
            $repository = $this->entityManager->getRepository(User::class);
            $io->success('User repository loaded successfully');
            
            // Count users
            $userCount = $repository->createQueryBuilder('u')
                ->select('COUNT(u.id)')
                ->getQuery()
                ->getSingleScalarResult();
            
            $io->writeln("Total users in database: $userCount");
            
            // Get test users
            $io->writeln('Trying to find test users:');
            $testEmails = ['admin@pcs.ge', 'editor@pcs.ge', 'user@pcs.ge', 'contact@acumencraft.com'];
            
            foreach ($testEmails as $email) {
                $user = $repository->findOneBy(['email' => $email]);
                if ($user) {
                    $io->writeln("- $email: Found (ID: {$user->getId()}, Roles: " . json_encode($user->getRoles()) . ")");
                } else {
                    $io->writeln("- $email: Not found");
                }
            }
        } catch (\Exception $e) {
            $io->error('User repository test failed: ' . $e->getMessage());
        }
        
        // Step 3: Test UserProvider directly
        $io->section('Testing UserProvider');
        try {
            $io->writeln('Provider class: ' . get_class($this->appUserProvider));
            
            foreach ($testEmails as $email) {
                try {
                    $user = $this->appUserProvider->loadUserByIdentifier($email);
                    $io->writeln("- $email: Successfully loaded from provider");
                    $io->writeln("  Roles: " . json_encode($user->getRoles()));
                    $io->writeln("  Password: " . substr($user->getPassword(), 0, 20) . '...');
                } catch (\Exception $e) {
                    $io->writeln("- $email: Failed to load from provider: " . $e->getMessage());
                }
            }
            
            $io->success('UserProvider test completed');
        } catch (\Exception $e) {
            $io->error('UserProvider test failed: ' . $e->getMessage());
        }
        
        return Command::SUCCESS;
    }
}
