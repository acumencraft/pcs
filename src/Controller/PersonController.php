<?php

namespace App\Controller;

use App\Entity\Person;
use App\Repository\PersonRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/persons')]
class PersonController extends AbstractController
{
    #[Route('/', name: 'app_person_index')]
    public function index(PersonRepository $personRepository): Response
    {
        return $this->render('person/index.html.twig', [
            'persons' => $personRepository->findPublished(),
        ]);
    }

    #[Route('/{id}', name: 'app_person_show', methods: ['GET'])]
    public function show(Person $person): Response
    {
        if (!$person->isPublished() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createNotFoundException('The requested person does not exist or is not published.');
        }
        
        return $this->render('person/show.html.twig', [
            'person' => $person,
        ]);
    }
}
