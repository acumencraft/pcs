<?php

namespace App\Controller;

use App\Entity\Crime;
use App\Repository\CrimeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/crimes')]
class CrimeController extends AbstractController
{
    #[Route('/', name: 'app_crime_index')]
    public function index(CrimeRepository $crimeRepository): Response
    {
        return $this->render('crime/index.html.twig', [
            'crimes' => $crimeRepository->findPublished(),
        ]);
    }

    #[Route('/{id}', name: 'app_crime_show', methods: ['GET'])]
    public function show(Crime $crime): Response
    {
        if (!$crime->isPublished() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createNotFoundException('The requested crime does not exist or is not published.');
        }
        
        return $this->render('crime/show.html.twig', [
            'crime' => $crime,
        ]);
    }

    #[Route('/category/{category}', name: 'app_crime_category')]
    public function category(string $category, CrimeRepository $crimeRepository): Response
    {
        return $this->render('crime/category.html.twig', [
            'crimes' => $crimeRepository->findByCategory($category),
            'category' => $category,
        ]);
    }
}
