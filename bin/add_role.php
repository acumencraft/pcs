<?php
// bin/add_role.php
require dirname(__DIR__).'/vendor/autoload.php';

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\KernelInterface;

$kernel = new \App\Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();
$container = $kernel->getContainer();

$entityManager = $container->get(EntityManagerInterface::class);

// ეძებს მომხმარებელს ელ-ფოსტით
$user = $entityManager->getRepository(User::class)->findOneBy(['email' => 'contact@acumencraft.com']);

if (!$user) {
    echo "User not found\n";
    exit(1);
}

$roles = $user->getRoles();

// დამატება ROLE_EDITOR რომლი მას არ აქვს
if (!in_array('ROLE_EDITOR', $roles)) {
    $roles[] = 'ROLE_EDITOR';
    $user->setRoles($roles);
    
    $entityManager->persist($user);
    $entityManager->flush();
    
    echo "ROLE_EDITOR added to user {$user->getEmail()}\n";
} else {
    echo "User already has ROLE_EDITOR role\n";
}
