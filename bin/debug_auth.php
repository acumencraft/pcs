#!/usr/bin/env php
<?php
// debug_auth.php - A script to debug authentication issues

require dirname(__DIR__).'/vendor/autoload.php';
// require dirname(__DIR__).'/config/bootstrap.php';

use App\Entity\User;
use Symfony\Component\Security\Core\Encoder\EncoderFactoryInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\PasswordHasher\PasswordHasherFactory;

$kernel = new \App\Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();
$container = $kernel->getContainer();

$doctrine = $container->get('doctrine');
$passwordHasher = $container->get('security.user_password_hasher');

// Function to print output
function println($message) {
    echo $message . PHP_EOL;
}

println("==== Authentication Debug Tool ====");

// Check admin user
$adminEmail = 'admin@pcs.ge';
$editorEmail = 'editor@pcs.ge';
$userEmail = 'user@pcs.ge';
$testPassword = 'admin123';

$userRepository = $doctrine->getRepository(User::class);

// Test all users
$emails = [$adminEmail, $editorEmail, $userEmail];
foreach ($emails as $email) {
    println("\n=== Testing user: $email ===");
    
    $user = $userRepository->findOneBy(['email' => $email]);
    
    if (!$user) {
        println("ERROR: User not found with email: $email");
        continue;
    }
    
    println("User found with ID: " . $user->getId());
    println("Email: " . $user->getEmail());
    println("Roles: " . implode(', ', $user->getRoles()));
    println("Password hash: " . $user->getPassword());
    
    // Test password verification
    $isValid = $passwordHasher->isPasswordValid($user, $testPassword);
    println("Password verification for '$testPassword': " . ($isValid ? 'VALID' : 'INVALID'));
    
    // Generate a new hash
    $newHash = $passwordHasher->hashPassword($user, $testPassword);
    println("New hash generated for same password: " . $newHash);
    
    // Test with incorrect password
    $isInvalidValid = $passwordHasher->isPasswordValid($user, 'wrong_password');
    println("Invalid password verification: " . ($isInvalidValid ? 'VALID (PROBLEM!)' : 'INVALID (Expected)'));
}

println("\n==== Authentication Debug Complete ====");
