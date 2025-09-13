<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Controller for component examples and documentation
 */
#[Route('/examples')]
class ExamplesController extends AbstractController
{
    #[Route('/action-buttons', name: 'app_examples_action_buttons')]
    public function actionButtons(): Response
    {
        return $this->render('examples/action_buttons.html.twig');
    }
}