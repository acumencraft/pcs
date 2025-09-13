<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class NavigationExamplesController extends AbstractController
{
    #[Route('/examples/navigation', name: 'app_examples_navigation')]
    public function index(): Response
    {
        return $this->render('examples/navigation_examples.html.twig', [
            'controller_name' => 'NavigationExamplesController',
        ]);
    }
}