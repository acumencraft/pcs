<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class TestAuthController extends AbstractController
{
    #[Route('/test-auth', name: 'app_test_auth')]
    public function testAuth(
        ManagerRegistry $doctrine,
        UserPasswordHasherInterface $passwordHasher,
        AuthenticationUtils $authenticationUtils
    ): Response {
        $output = [];
        $userRepository = $doctrine->getRepository(User::class);
        
        // Show last authentication error if any
        $error = $authenticationUtils->getLastAuthenticationError();
        if ($error) {
            $output[] = "Last Authentication Error:";
            $output[] = "Message: " . $error->getMessage();
            $output[] = "Message Key: " . $error->getMessageKey();
            
            if ($error->getPrevious()) {
                $output[] = "Previous error: " . $error->getPrevious()->getMessage();
                $output[] = "Previous class: " . get_class($error->getPrevious());
            }
        }
        
        // Get the test users
        $adminUser = $userRepository->findOneBy(['email' => 'admin@pcs.ge']);
        $editorUser = $userRepository->findOneBy(['email' => 'editor@pcs.ge']);
        $regularUser = $userRepository->findOneBy(['email' => 'user@pcs.ge']);
        
        // Test admin user
        if ($adminUser) {
            $output[] = "Admin user exists with ID: " . $adminUser->getId();
            $output[] = "Admin roles: " . implode(', ', $adminUser->getRoles());
            $output[] = "Admin password hash: " . substr($adminUser->getPassword(), 0, 20) . '...';
            
            // Test password verification
            $testPassword = 'admin123';
            $isPasswordValid = $passwordHasher->isPasswordValid($adminUser, $testPassword);
            $output[] = "Admin password verification with 'admin123': " . ($isPasswordValid ? 'Valid' : 'Invalid');
        } else {
            $output[] = "Admin user not found!";
        }
        
        // Test editor user
        if ($editorUser) {
            $output[] = "\nEditor user exists with ID: " . $editorUser->getId();
            $output[] = "Editor roles: " . implode(', ', $editorUser->getRoles());
            $output[] = "Editor password hash: " . substr($editorUser->getPassword(), 0, 20) . '...';
            
            // Test password verification
            $testPassword = 'admin123'; // We set all passwords to this for testing
            $isPasswordValid = $passwordHasher->isPasswordValid($editorUser, $testPassword);
            $output[] = "Editor password verification with 'admin123': " . ($isPasswordValid ? 'Valid' : 'Invalid');
        } else {
            $output[] = "\nEditor user not found!";
        }
        
        // Test regular user
        if ($regularUser) {
            $output[] = "\nRegular user exists with ID: " . $regularUser->getId();
            $output[] = "Regular user roles: " . implode(', ', $regularUser->getRoles());
            $output[] = "Regular user password hash: " . substr($regularUser->getPassword(), 0, 20) . '...';
            
            // Test password verification
            $testPassword = 'admin123'; // We set all passwords to this for testing
            $isPasswordValid = $passwordHasher->isPasswordValid($regularUser, $testPassword);
            $output[] = "Regular user password verification with 'admin123': " . ($isPasswordValid ? 'Valid' : 'Invalid');
        } else {
            $output[] = "\nRegular user not found!";
        }
        
        // Create a test password hash
        $newUser = new User();
        $hashedPassword = $passwordHasher->hashPassword($newUser, 'admin123');
        $output[] = "\nNew password hash for 'admin123': " . $hashedPassword;
        
        // Security component debug
        $output[] = "\nSecurity Component Debug:";
        $output[] = "Current user: " . ($this->getUser() ? $this->getUser()->getUserIdentifier() : 'Not logged in');
        
        // Manual login test
        $output[] = "\nManual Login Test:";
        try {
            // Get the security token storage
            $tokenStorage = $this->container->get('security.token_storage');
            
            // Try to manually log in as editor user
            if ($editorUser) {
                // Create a token
                $firewallName = 'main';
                $token = new UsernamePasswordToken(
                    $editorUser,
                    $firewallName,
                    $editorUser->getRoles()
                );
                
                // Set the token in the token storage
                $tokenStorage->setToken($token);
                
                // Update the user in the security context
                $this->container->get('session')->set('_security_' . $firewallName, serialize($token));
                
                $output[] = "Manual login attempt as editor: Success";
                $output[] = "Now logged in as: " . ($this->getUser() ? $this->getUser()->getUserIdentifier() : 'Login failed');
            } else {
                $output[] = "Could not test manual login - editor user not found";
            }
        } catch (\Exception $e) {
            $output[] = "Manual login error: " . $e->getMessage();
            $output[] = "Error class: " . get_class($e);
        }
        
        return new Response('<html><body><pre>' . implode("\n", $output) . '</pre></body></html>');
    }
}
