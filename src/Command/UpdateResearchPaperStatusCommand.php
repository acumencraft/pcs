<?php

namespace App\Command;

use App\Entity\ResearchPaper;
use App\Enum\ContentStatus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:update-research-paper-status',
    description: 'Update status of existing research papers based on isPublished field',
)]
class UpdateResearchPaperStatusCommand extends Command
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        $researchPaperRepository = $this->entityManager->getRepository(ResearchPaper::class);
        $researchPapers = $researchPaperRepository->findAll();
        
        $updatedCount = 0;
        
        foreach ($researchPapers as $researchPaper) {
            // If the status is already set (not null), skip it
            if ($researchPaper->getStatus() !== null) {
                continue;
            }
            
            // Check if the research paper is published
            if ($researchPaper->isIsPublished()) {
                $researchPaper->setStatus(ContentStatus::PUBLISHED);
                if ($researchPaper->getPublishedAt() === null && $researchPaper->getCreatedAt() !== null) {
                    $researchPaper->setPublishedAt($researchPaper->getCreatedAt());
                }
            } else {
                $researchPaper->setStatus(ContentStatus::DRAFT);
            }
            
            $updatedCount++;
        }
        
        $this->entityManager->flush();
        
        $io->success(sprintf('Successfully updated status for %d research papers.', $updatedCount));
        
        return Command::SUCCESS;
    }
}
