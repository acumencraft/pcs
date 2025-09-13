<?php

namespace App\Controller;

use App\Entity\Society;
use App\Repository\SocietyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/society', name: 'app_society_', priority: 2000)]
class SocietyController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(Request $request, SocietyRepository $societyRepository): Response
    {
        // Get unique organizations for filter
        $organizations = $societyRepository->findUniqueOrganizations();
        
        // Get filter parameters
        $organization = $request->query->get('organization');
        $search = $request->query->get('search');
        
        // Apply filters
        if ($organization || $search) {
            $societies = $societyRepository->findByFilters($organization, $search);
        } else {
            $societies = $societyRepository->findPublished();
        }
        
        return $this->render('society_page/index.html.twig', [
            'societies' => $societies,
            'organizations' => $organizations,
            'currentOrganization' => $organization,
            'currentSearch' => $search,
        ]);
    }
    
    #[Route('/organization/{organization}', name: 'organization')]
    public function organization(string $organization, SocietyRepository $societyRepository): Response
    {
        $societies = $societyRepository->findByOrganization($organization);
        
        // Find the Georgian name of the organization from the first result
        $organizationKa = '';
        if (!empty($societies)) {
            $organizationKa = $societies[0]->getOrganizationKa();
        }
        
        return $this->render('society_page/index.html.twig', [
            'societies' => $societies,
            'organizations' => [$organization => $organizationKa],
            'currentOrganization' => $organization,
        ]);
    }
    
    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Society $society): Response
    {
        if (!$society->isPublished() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createNotFoundException('The requested society does not exist or is not published.');
        }
        
        return $this->render('society_page/show.html.twig', [
            'society' => $society,
        ]);
    }
}
