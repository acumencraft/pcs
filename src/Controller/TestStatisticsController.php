<?php

namespace App\Controller;

use App\Entity\Statistics;
use App\Enum\ContentStatus;
use App\Repository\StatisticsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestStatisticsController extends AbstractController
{
    #[Route('/test-statistics', name: 'app_test_statistics')]
    public function index(StatisticsRepository $statisticsRepository, EntityManagerInterface $entityManager): Response
    {
        // Create a test statistic with a unique title
        $testStatistic = $statisticsRepository->findOneBy(['title' => 'TEST_VALUE_UNIT_VERIFICATION_123']);
        
        if (!$testStatistic) {
            $statistic = new Statistics();
            $statistic->setTitle('TEST_VALUE_UNIT_VERIFICATION_123');
            $statistic->setTitleKa('ტესტი სტატისტიკა 123');
            $statistic->setCategory('Test');
            $statistic->setCategoryKa('ტესტი');
            $statistic->setValue(123.45);
            $statistic->setUnit('km');
            
            // Status is managed by ContentWorkflowTrait
            // We don't need to set it manually
            
            $entityManager->persist($statistic);
            $entityManager->flush();
        }
        
        $statistics = $statisticsRepository->findAll();
        
        return $this->render('test_statistics/index.html.twig', [
            'statistics' => $statistics,
        ]);
    }
}
