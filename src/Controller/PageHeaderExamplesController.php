<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * კომპონენტების მაგალითების კონტროლერი
 */
class PageHeaderExamplesController extends AbstractController
{
    #[Route('/examples/page-header', name: 'app_examples_page_header')]
    public function index(): Response
    {
        return $this->render('examples/page_header_examples.html.twig', [
            'site_name' => 'PCS - Person • Crime • Society',
        ]);
    }
}