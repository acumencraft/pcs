<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:repair:users',
    description: 'Repair user accounts and roles',
)]
class RepairUsersCommand extends Command
{
    private $entityManager;
    private $passwordHasher;

    public function __construct(
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ) {
        $this->entityManager = $entityManager;
        $this->passwordHasher = $passwordHasher;
        
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        $io->section('Repairing User Database');
        
        // Step 1: Verify the users table and recreate if necessary
        try {
            $connection = $this->entityManager->getConnection();
            
            // Check if users table exists
            $schemaManager = $connection->createSchemaManager();
            $tables = $schemaManager->listTableNames();
            
            $usersTableExists = in_array('users', $tables);
            $io->writeln("Users table exists: " . ($usersTableExists ? 'Yes' : 'No'));
            
            if (!$usersTableExists) {
                $io->warning('Users table does not exist. Creating schema...');
                
                // Create the schema
                $metadata = $this->entityManager->getMetadataFactory()->getAllMetadata();
                $schemaTool = new \Doctrine\ORM\Tools\SchemaTool($this->entityManager);
                $schemaTool->createSchema($metadata);
                
                $io->success('Schema created successfully');
            }
        } catch (\Exception $e) {
            $io->error('Failed to check or create schema: ' . $e->getMessage());
            return Command::FAILURE;
        }
        
        // Step 2: Recreate test users if they don't exist
        $io->section('Checking test users');
        
        $testUsers = [
            'admin@pcs.ge' => [
                'password' => 'admin123',
                'roles' => ['ROLE_ADMIN', 'ROLE_EDITOR', 'ROLE_USER'],
                'firstName' => 'Admin',
                'lastName' => 'User'
            ],
            'editor@pcs.ge' => [
                'password' => 'admin123',
                'roles' => ['ROLE_EDITOR', 'ROLE_USER'],
                'firstName' => 'Editor',
                'lastName' => 'User'
            ],
            'user@pcs.ge' => [
                'password' => 'admin123',
                'roles' => ['ROLE_USER'],
                'firstName' => 'Regular',
                'lastName' => 'User'
            ],
            'contact@acumencraft.com' => [
                'password' => 'admin123',
                'roles' => ['ROLE_ADMIN', 'ROLE_EDITOR', 'ROLE_USER'],
                'firstName' => 'Acumen',
                'lastName' => 'Craft'
            ]
        ];
        
        $repository = $this->entityManager->getRepository(User::class);
        
        foreach ($testUsers as $email => $userData) {
            $user = $repository->findOneBy(['email' => $email]);
            
            if (!$user) {
                // Create new user
                $io->writeln("Creating missing user: $email");
                $user = new User();
                $user->setEmail($email);
                $user->setFirstName($userData['firstName']);
                $user->setLastName($userData['lastName']);
                $user->setIsVerified(true);
                
                // Set password
                $hashedPassword = $this->passwordHasher->hashPassword($user, $userData['password']);
                $user->setPassword($hashedPassword);
                
                // Create user
                $this->entityManager->persist($user);
            } else {
                $io->writeln("User exists: $email");
            }
            
            // Update roles to make sure they're correct
            $user->setRoles($userData['roles']);
            $this->entityManager->persist($user);
        }
        
        // Save changes
        $this->entityManager->flush();
        
        $io->success('User repair completed successfully');
        return Command::SUCCESS;
    }
}
