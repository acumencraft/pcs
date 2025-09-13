<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Bundle\SecurityBundle\Security;

class DirectLoginController extends AbstractController
{
    #[Route('/direct-login', name: 'app_direct_login')]
    public function directLogin(
        Request $request,
        ManagerRegistry $doctrine,
        UserPasswordHasherInterface $passwordHasher,
        Security $security
    ): Response {
        $email = $request->query->get('email', '');
        $password = $request->query->get('password', '');
        $doLogin = $request->query->get('login', 'no') === 'yes';
        
        $output = [];
        $output[] = "Email: $email";
        $output[] = "Password: " . ($password ? '[PROVIDED]' : '[EMPTY]');
        $output[] = "Do Login: " . ($doLogin ? 'Yes' : 'No');
        
        // Find user
        $userRepository = $doctrine->getRepository(User::class);
        $user = null;
        
        if ($email) {
            $user = $userRepository->findOneBy(['email' => $email]);
            
            if ($user) {
                $output[] = "User found: ID = " . $user->getId();
                $output[] = "Roles: " . implode(', ', $user->getRoles());
                
                // Verify password
                if ($password) {
                    $isValid = $passwordHasher->isPasswordValid($user, $password);
                    $output[] = "Password valid: " . ($isValid ? 'YES' : 'NO');
                    
                    // Try to login
                    if ($doLogin && $isValid) {
                        try {
                            $output[] = "Attempting manual login...";
                            $security->login($user);
                            $output[] = "Login SUCCESS!";
                        } catch (\Exception $e) {
                            $output[] = "Login failed: " . $e->getMessage();
                        }
                    }
                }
                
                // Check the password hash
                $output[] = "Password hash: " . $user->getPassword();
                
                // Generate a new hash for the given password to compare
                $newHash = $passwordHasher->hashPassword($user, $password ?: 'admin123');
                $output[] = "New hash for same password: " . $newHash;
            } else {
                $output[] = "User not found with email: $email";
            }
        }
        
        // Show current login status
        $currentUser = $this->getUser();
        $output[] = "\nCurrent authentication:";
        $output[] = "Authenticated: " . ($currentUser ? 'Yes' : 'No');
        
        if ($currentUser) {
            $output[] = "Logged in as: " . $currentUser->getUserIdentifier();
            $output[] = "Roles: " . implode(', ', $currentUser->getRoles());
        }
        
        // Login form
        $form = <<<HTML
<form method="get" action="">
    <div>
        <label>Email:</label>
        <input type="email" name="email" value="{$email}" />
    </div>
    <div>
        <label>Password:</label>
        <input type="password" name="password" />
    </div>
    <div>
        <label>Try to login:</label>
        <input type="checkbox" name="login" value="yes" />
    </div>
    <button type="submit">Test</button>
</form>
HTML;
        
        $links = <<<HTML
<div>
    <h3>Quick Links:</h3>
    <ul>
        <li><a href="?email=admin@pcs.ge&password=admin123">Test Admin</a></li>
        <li><a href="?email=editor@pcs.ge&password=admin123">Test Editor</a></li>
        <li><a href="?email=user@pcs.ge&password=admin123">Test User</a></li>
        <li><a href="?email=admin@pcs.ge&password=admin123&login=yes">Login as Admin</a></li>
        <li><a href="?email=editor@pcs.ge&password=admin123&login=yes">Login as Editor</a></li>
        <li><a href="?email=user@pcs.ge&password=admin123&login=yes">Login as User</a></li>
        <li><a href="/direct-login">Clear</a></li>
    </ul>
</div>
HTML;
        
        // Get list of all users
        $allUsers = $userRepository->findAll();
        $usersList = "<h3>All Users:</h3><ul>";
        foreach ($allUsers as $u) {
            $usersList .= "<li>" . $u->getEmail() . " (Roles: " . implode(', ', $u->getRoles()) . ")</li>";
        }
        $usersList .= "</ul>";
        
        return new Response(
            '<html><body><h1>Direct Login Test</h1>' . 
            $form . 
            $links .
            $usersList .
            '<h2>Results:</h2><pre>' . implode("\n", $output) . '</pre></body></html>'
        );
    }
}
