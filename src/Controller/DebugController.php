<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

class DebugController extends AbstractController
{
    #[Route('/password-test', name: 'app_password_test')]
    public function passwordTest(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        ManagerRegistry $doctrine,
        TokenStorageInterface $tokenStorage
    ): Response {
        $email = $request->request->get('email');
        $password = $request->request->get('password');
        $error = null;
        $debug = [];
        $success = false;
        
        if ($request->isMethod('POST') && $email && $password) {
            $userRepository = $doctrine->getRepository(User::class);
            $user = $userRepository->findOneBy(['email' => $email]);
            
            if (!$user) {
                $error = "User not found with email: $email";
            } else {
                $debug['user_found'] = true;
                $debug['email'] = $email;
                $debug['roles'] = $user->getRoles();
                $debug['password_hash'] = $user->getPassword();
                
                // Check password directly
                $isPasswordValid = $passwordHasher->isPasswordValid($user, $password);
                $debug['password_valid'] = $isPasswordValid;
                
                if ($isPasswordValid) {
                    $success = true;
                    
                    // Try direct login if requested
                    if ($request->request->has('do_login')) {
                        // Create a token and set it in the token storage
                        $token = new UsernamePasswordToken($user, 'main', $user->getRoles());
                        $tokenStorage->setToken($token);
                        
                        // Store the token in the session
                        $request->getSession()->set('_security_main', serialize($token));
                        
                        return $this->redirectToRoute('app_home');
                    }
                } else {
                    $error = "Invalid password for user: $email";
                }
            }
        }
        
        return $this->render('security/password_test.html.twig', [
            'error' => $error,
            'debug' => $debug,
            'success' => $success,
            'last_email' => $email ?? '',
        ]);
    }
}
