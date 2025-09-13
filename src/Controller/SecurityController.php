<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\LoginFormType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(Request $request, AuthenticationUtils $authenticationUtils, ManagerRegistry $doctrine): Response
    {
        // This now handles ONLY frontend authentication
        // Check if we already have a frontend user logged in
        if ($this->getUser() && $this->isGranted('IS_AUTHENTICATED_FULLY')) {
            return $this->redirectToRoute('app_home');
        }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        // Add debug info
        $errorDetails = [];
        if ($error) {
            $errorDetails = [
                'message' => $error->getMessage(),
                'messageKey' => $error->getMessageKey(),
                'messageData' => $error->getMessageData(),
                'class' => get_class($error)
            ];
            
            if ($error->getPrevious()) {
                $errorDetails['previous'] = [
                    'message' => $error->getPrevious()->getMessage(),
                    'class' => get_class($error->getPrevious())
                ];
            }
        }

        // Debug request data
        $requestInfo = [
            'method' => $request->getMethod(),
            'isPost' => $request->isMethod('POST'),
            'requestFields' => $request->request->all(),
            'login_form_data' => $request->request->all('login_form')
        ];
        
        // Check database for regular users
        $dbInfo = [];
        try {
            $userRepository = $doctrine->getRepository(User::class);
            $regularUser = $userRepository->findOneBy(['email' => 'user@pcs.ge']);
            $contactUser = $userRepository->findOneBy(['email' => 'contact@acumencraft.com']);
            
            $dbInfo['users'] = [
                'user' => $regularUser ? 'Found (roles: ' . implode(', ', $regularUser->getRoles()) . ')' : 'Not Found',
                'contact' => $contactUser ? 'Found (roles: ' . implode(', ', $contactUser->getRoles()) . ')' : 'Not Found',
            ];
        } catch (\Exception $e) {
            $dbInfo['error'] = $e->getMessage();
        }

        // No need to manually get debug messages since we're using standard flash types
        // that will be automatically displayed by the template
        // Deprecated: $debugMessages = $request->getSession()->getFlashBag()->get('frontend_debug');
        
        $form = $this->createForm(LoginFormType::class);

        return $this->render('security/login.html.twig', [
            'login_form' => $form->createView(),
            'last_username' => $lastUsername, 
            'error' => $error,
            'error_details' => $errorDetails,
            'request_info' => $requestInfo,
            'db_info' => $dbInfo
            // 'debug_messages' => $debugMessages // Removed since we're using standard flash types
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
