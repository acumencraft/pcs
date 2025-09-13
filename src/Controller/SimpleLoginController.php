<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\UserAuthenticatorInterface;
use Symfony\Component\Security\Http\Authenticator\FormLoginAuthenticator;
use App\Security\AppAuthenticator;
use Symfony\Component\Security\Core\Exception\AuthenticationException;

class SimpleLoginController extends AbstractController
{
    #[Route('/simple-login', name: 'app_simple_login')]
    public function login(
        Request $request,
        UserAuthenticatorInterface $authenticator,
        AppAuthenticator $formAuthenticator,
        ManagerRegistry $doctrine,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        // Get parameters
        $email = $request->request->get('email');
        $password = $request->request->get('password');
        $error = null;
        $debug = [];
        
        // If form submitted
        if ($request->isMethod('POST') && $email && $password) {
            // Find user
            $userRepository = $doctrine->getRepository(User::class);
            $user = $userRepository->findOneBy(['email' => $email]);
            
            // Check if user exists
            if (!$user) {
                $error = "User not found with email: $email";
            } else {
                $debug['user_found'] = true;
                $debug['email'] = $email;
                $debug['roles'] = $user->getRoles();
                
                // Verify password
                $isPasswordValid = $passwordHasher->isPasswordValid($user, $password);
                $debug['password_valid'] = $isPasswordValid;
                
                if (!$isPasswordValid) {
                    $error = "Invalid password for user: $email";
                } else {
                    try {
                        // Try direct authentication
                        $result = $authenticator->authenticateUser(
                            $user,
                            $formAuthenticator,
                            $request
                        );
                        
                        $debug['authentication_result'] = 'Success';
                        
                        // If we got here, authentication succeeded
                        return $this->redirectToRoute('app_home');
                    } catch (AuthenticationException $e) {
                        $error = "Authentication failed: " . $e->getMessage();
                        $debug['authentication_error'] = $e->getMessage();
                        $debug['exception_trace'] = $e->getTraceAsString();
                    }
                }
            }
        }
        
        return $this->render('security/simple_login.html.twig', [
            'error' => $error,
            'debug' => $debug,
            'last_email' => $email ?? '',
        ]);
    }
}
