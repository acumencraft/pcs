<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LocaleController extends AbstractController
{
    #[Route('/change-locale/{locale}', name: 'app_change_locale')]
    public function changeLocale(string $locale, Request $request): Response
    {
        // Validate the locale (only allow 'en' and 'ka')
        if (!in_array($locale, ['en', 'ka'])) {
            $locale = 'en'; // Default to English if invalid
        }
        
        // Store the locale in the session
        $request->getSession()->set('_locale', $locale);
        
        // Get the referer URL to redirect back to the previous page
        $referer = $request->headers->get('referer');
        
        // If no referer is available, redirect to the homepage
        if (!$referer) {
            return $this->redirectToRoute('app_home');
        }
        
        // Redirect back to the previous page
        return $this->redirect($referer);
    }
}
