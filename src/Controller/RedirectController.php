<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class RedirectController extends AbstractController
{
    #[Route('/user/content', name: 'app_user_content_redirect')]
    public function userContentRedirect(): Response
    {
        return $this->redirectToRoute('app_user_content');
    }

    #[Route('/user/content/{path}', name: 'app_user_content_path_redirect', requirements: ['path' => '.+'])]
    public function userContentPathRedirect(string $path): Response
    {
        return $this->redirect('/user-content/' . $path);
    }
}
