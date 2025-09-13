<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class ManualLoginController extends AbstractController
{
    #[Route('/manual-login', name: 'app_manual_login')]
    public function login(
        Request $request, 
        ManagerRegistry $doctrine,
        TokenStorageInterface $tokenStorage,
        UserProviderInterface $userProvider
    ): Response {
        $email = $request->query->get('email');
        $debug = [];
        $error = null;
        
        if ($email) {
            try {
                // Try to find the user
                $userRepository = $doctrine->getRepository(User::class);
                $user = $userRepository->findOneBy(['email' => $email]);
                
                if (!$user) {
                    $error = "User not found: $email";
                    
                    // Try loading from provider
                    try {
                        $debug['provider_test'] = "Attempting to load user via provider";
                        $providerUser = $userProvider->loadUserByIdentifier($email);
                        $debug['provider_result'] = "Success: User loaded by provider";
                        $debug['provider_user_id'] = $providerUser->getId();
                        $debug['provider_user_roles'] = $providerUser->getRoles();
                    } catch (\Exception $e) {
                        $debug['provider_error'] = $e->getMessage();
                    }
                } else {
                    $debug['user'] = [
                        'id' => $user->getId(),
                        'email' => $user->getEmail(),
                        'roles' => $user->getRoles()
                    ];
                    
                    // Create a token
                    $token = new UsernamePasswordToken(
                        $user, 
                        'main', // Firewall name
                        $user->getRoles()
                    );
                    
                    // Set the token in the token storage
                    $tokenStorage->setToken($token);
                    
                    // Save in session
                    $request->getSession()->set('_security_main', serialize($token));
                    
                    $this->addFlash('success', 'Manual login successful for ' . $email);
                    return $this->redirectToRoute('app_home');
                }
            } catch (\Exception $e) {
                $error = "Error: " . $e->getMessage();
                $debug['exception'] = [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ];
            }
        }
        
        // Get provider info
        $debug['user_provider'] = [
            'class' => get_class($userProvider),
        ];
        
        // Get connection info
        try {
            $conn = $doctrine->getConnection();
            $debug['connection'] = [
                'connected' => $conn->isConnected(),
                'driver' => $conn->getDriver()->getName(),
                'database' => $conn->getDatabase(),
            ];
        } catch (\Exception $e) {
            $debug['connection_error'] = $e->getMessage();
        }
        
        return $this->render('security/manual_login.html.twig', [
            'error' => $error,
            'debug' => $debug,
        ]);
    }
}
