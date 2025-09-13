<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class PasswordTestController extends AbstractController
{
    #[Route('/password-test', name: 'app_password_test')]
    public function testPassword(
        Request $request,
        ManagerRegistry $doctrine,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $output = [];
        $email = $request->query->get('email', 'admin@pcs.ge');
        $password = $request->query->get('password', 'admin123');
        
        $output[] = "Testing login for email: $email with password: $password";
        
        $userRepository = $doctrine->getRepository(User::class);
        $user = $userRepository->findOneBy(['email' => $email]);
        
        if (!$user) {
            $output[] = "User not found with email: $email";
            return new Response('<html><body><pre>' . implode("\n", $output) . '</pre></body></html>');
        }
        
        $output[] = "User found with ID: " . $user->getId();
        $output[] = "User roles: " . implode(', ', $user->getRoles());
        $output[] = "Password hash in database: " . $user->getPassword();
        
        // Test password verification
        $isPasswordValid = $passwordHasher->isPasswordValid($user, $password);
        $output[] = "Password verification result: " . ($isPasswordValid ? 'Valid' : 'Invalid');
        
        // Generate a new hash for this password for comparison
        $newHash = $passwordHasher->hashPassword($user, $password);
        $output[] = "New hash generated for same password: " . $newHash;
        
        // Extract hash parameters
        $dbHashInfo = $this->getHashInfo($user->getPassword());
        $newHashInfo = $this->getHashInfo($newHash);
        
        $output[] = "\nDatabase Hash Info:";
        foreach ($dbHashInfo as $key => $value) {
            $output[] = "  $key: $value";
        }
        
        $output[] = "\nNew Hash Info:";
        foreach ($newHashInfo as $key => $value) {
            $output[] = "  $key: $value";
        }
        
        return new Response('<html><body><pre>' . implode("\n", $output) . '</pre></body></html>');
    }
    
    private function getHashInfo(string $hash): array
    {
        $info = [];
        
        if (strpos($hash, '$2y$') === 0) {
            // BCrypt hash
            $info['algorithm'] = 'bcrypt';
            $info['cost'] = substr($hash, 4, 2);
            $info['salt'] = substr($hash, 7, 22);
            $info['hash'] = substr($hash, 29);
        } elseif (strpos($hash, '$argon2id$') === 0) {
            // Argon2id hash
            $info['algorithm'] = 'argon2id';
            $parts = explode('$', $hash);
            $info['version'] = $parts[2];
            $info['memory'] = $parts[3];
            $info['time'] = $parts[4];
            $info['threads'] = $parts[5];
            $info['salt_hash'] = $parts[6];
        } else {
            $info['algorithm'] = 'unknown';
            $info['raw'] = $hash;
        }
        
        return $info;
    }
}
