<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_EDITOR')]
class EditorDashboardController extends AbstractController
{
    #[Route('/editor-dashboard', name: 'app_editor_dashboard')]
    public function index(): Response
    {
        return $this->render('editor/dashboard.html.twig', [
            'controller_name' => 'EditorDashboardController',
        ]);
    }
}