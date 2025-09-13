#!/usr/bin/env php
<?php
// fix_credentials.php - A script to fix credentials

require dirname(__DIR__).'/vendor/autoload.php';

use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactory;
use Symfony\Component\PasswordHasher\Hasher\Pbkdf2PasswordHasher;
use Symfony\Component\PasswordHasher\Hasher\PlaintextPasswordHasher;

// Function to print output
function println($message) {
    echo $message . PHP_EOL;
}

println("==== Fix Credentials Tool ====");

// Create a simple password hasher
$factory = new PasswordHasherFactory([
    'common' => ['algorithm' => 'auto']
]);
$hasher = $factory->getPasswordHasher('common');

// Generate a hash for admin123
$password = 'admin123';
$hash = $hasher->hash($password);

println("Generated hash for '$password': $hash");
println("Hash verification test: " . ($hasher->verify($hash, $password) ? 'VALID' : 'INVALID'));

// SQL command to update users
println("\nSQL command to update all users:");
$sql = "UPDATE users SET password = '$hash';";
println($sql);

println("\n==== Tool Complete ====");
