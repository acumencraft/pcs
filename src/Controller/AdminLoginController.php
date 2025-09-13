<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\AdminLoginFormType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class AdminLoginController extends AbstractController
{
    #[Route('/admin/login', name: 'admin_login')]
    public function login(Request $request, AuthenticationUtils $authenticationUtils, ManagerRegistry $doctrine): Response
    {
        // Check if we already have an admin user logged in
        if ($this->getUser() && $this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('admin');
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
        
        // Check database for admin users
        $dbInfo = [];
        try {
            $userRepository = $doctrine->getRepository(User::class);
            $admin = $userRepository->findOneBy(['email' => 'admin@pcs.ge']);
            $editor = $userRepository->findOneBy(['email' => 'editor@pcs.ge']);
            
            $dbInfo['users'] = [
                'admin' => $admin ? 'Found (roles: ' . implode(', ', $admin->getRoles()) . ')' : 'Not Found',
                'editor' => $editor ? 'Found (roles: ' . implode(', ', $editor->getRoles()) . ')' : 'Not Found'
            ];
        } catch (\Exception $e) {
            $dbInfo['error'] = $e->getMessage();
        }
        
        // Now we're not collecting debug messages, since they're displayed automatically by EasyAdmin
        // Deprecated: $debugMessages = $request->getSession()->getFlashBag()->get('admin_debug');
        
        $form = $this->createForm(AdminLoginFormType::class);

        return $this->render('admin/login.html.twig', [
            'admin_login_form' => $form->createView(),
            'last_username' => $lastUsername,
            'error' => $error,
            'error_details' => $errorDetails,
            'db_info' => $dbInfo,
            // 'debug_messages' => $debugMessages, // Removed since we're using standard flash types
        ]);
    }

    #[Route('/admin/logout', name: 'admin_logout')]
    public function logout(): void
    {
        // controller can be blank: it will never be called!
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
