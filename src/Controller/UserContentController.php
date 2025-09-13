<?php

namespace App\Controller;

use App\Entity\BlogPost;
use App\Entity\Project;
use App\Entity\Program;
use App\Entity\ResearchPaper;
use App\Entity\Statistics;
use App\Enum\ContentStatus;
use App\Form\BlogPostType;
use App\Form\ProjectType;
use App\Form\ProgramType;
use App\Form\ResearchPaperType;
use App\Form\StatisticsType;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/user-content')]
#[IsGranted('ROLE_USER')]
class UserContentController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private FileUploader $fileUploader;

    public function __construct(
        EntityManagerInterface $entityManager,
        FileUploader $fileUploader
    ) {
        $this->entityManager = $entityManager;
        $this->fileUploader = $fileUploader;
    }

    #[Route('/', name: 'app_user_content')]
    public function index(Request $request): Response
    {
        $user = $this->getUser();
        $searchQuery = $request->query->get('search', '');
        $status = $request->query->get('status', '');
        $sortBy = $request->query->get('sort', 'createdAt');
        $sortDir = $request->query->get('direction', 'DESC');
        $contentType = $request->query->get('type', 'all');
        $dateFrom = $request->query->get('date_from', '');
        $dateTo = $request->query->get('date_to', '');
        
        // Validate sort field and direction
        $validSortFields = ['title', 'createdAt', 'status', 'updatedAt', 'publishedAt'];
        $sortBy = in_array($sortBy, $validSortFields) ? $sortBy : 'createdAt';
        $sortDir = in_array(strtoupper($sortDir), ['ASC', 'DESC']) ? strtoupper($sortDir) : 'DESC';
        
        // Build criteria for repositories
        $basicCriteria = [];
        if ($status) {
            // Use the enum directly instead of from() method
            $statusEnum = match ($status) {
                'draft' => ContentStatus::DRAFT->value,
                'published' => ContentStatus::PUBLISHED->value,
                'archived' => ContentStatus::ARCHIVED->value,
                default => null
            };
            
            if ($statusEnum) {
                $basicCriteria['status'] = $statusEnum;
            }
        }
        
        // Handle date filters
        $dateFilters = [];
        if ($dateFrom) {
            try {
                $dateFilters['from'] = new \DateTime($dateFrom . ' 00:00:00');
            } catch (\Exception $e) {
                // Invalid date format, ignore
            }
        }
        
        if ($dateTo) {
            try {
                $dateFilters['to'] = new \DateTime($dateTo . ' 23:59:59');
            } catch (\Exception $e) {
                // Invalid date format, ignore
            }
        }
        
        $orderBy = [$sortBy => $sortDir];
        
        // Initialize empty arrays
        $researchPapers = [];
        $blogPosts = [];
        $statistics = [];
        $projects = [];
        $programs = [];
        
        // Get user's content based on content type filter
        if ($contentType === 'all' || $contentType === 'research') {
            $researchPaperRepo = $this->entityManager->getRepository(ResearchPaper::class);
            $researchPaperCriteria = array_merge($basicCriteria, ['createdBy' => $user]);
            $researchPapers = $researchPaperRepo->findByFilters($searchQuery, $researchPaperCriteria, $orderBy, $dateFilters);
        }
            
        if ($contentType === 'all' || $contentType === 'blog') {
            $blogPostRepo = $this->entityManager->getRepository(BlogPost::class);
            $blogPostCriteria = array_merge($basicCriteria, ['author' => $user]);
            $blogPosts = $blogPostRepo->findByFilters($searchQuery, $blogPostCriteria, $orderBy, $dateFilters);
        }
            
        if ($contentType === 'all' || $contentType === 'statistics') {
            $statisticsRepo = $this->entityManager->getRepository(Statistics::class);
            $statisticsCriteria = array_merge($basicCriteria, ['createdBy' => $user]);
            $statistics = $statisticsRepo->findByFilters($searchQuery, $statisticsCriteria, $orderBy, $dateFilters);
        }
            
        if ($contentType === 'all' || $contentType === 'project') {
            $projectRepo = $this->entityManager->getRepository(Project::class);
            $projectCriteria = array_merge($basicCriteria, ['createdBy' => $user]);
            $projects = $projectRepo->findByFilters($searchQuery, $projectCriteria, $orderBy, $dateFilters);
        }
        
        if ($contentType === 'all' || $contentType === 'program') {
            $programRepo = $this->entityManager->getRepository(Program::class);
            $programCriteria = array_merge($basicCriteria, ['createdBy' => $user]);
            $programs = $programRepo->findByFilters($searchQuery, $programCriteria, $orderBy, $dateFilters);
        }
        
        // For editors and admins, also get content waiting for approval
        $pendingResearchPapers = [];
        $pendingBlogPosts = [];
        $pendingStatistics = [];
        $pendingProjects = [];
        $pendingPrograms = [];
        
        if ($this->isGranted('ROLE_EDITOR')) {
            $pendingStatusCriteria = ['status' => ContentStatus::DRAFT->value];
            $pendingSubmittedCriteria = ['isSubmitted' => true];
            
            // Get pending content based on content type filter
            if ($contentType === 'all' || $contentType === 'research') {
                $pendingResearchPapers = $researchPaperRepo->findByFilters('', $pendingStatusCriteria + $pendingSubmittedCriteria, $orderBy, $dateFilters);
            }
            
            if ($contentType === 'all' || $contentType === 'blog') {
                $pendingBlogPosts = $blogPostRepo->findByFilters('', $pendingStatusCriteria + $pendingSubmittedCriteria, $orderBy, $dateFilters);
            }
            
            if ($contentType === 'all' || $contentType === 'statistics') {
                $pendingStatistics = $statisticsRepo->findByFilters('', $pendingStatusCriteria + $pendingSubmittedCriteria, $orderBy, $dateFilters);
            }
            
            if ($contentType === 'all' || $contentType === 'project') {
                $pendingProjects = $projectRepo->findByFilters('', $pendingStatusCriteria + $pendingSubmittedCriteria, $orderBy, $dateFilters);
            }
            
            if ($contentType === 'all' || $contentType === 'program') {
                $pendingPrograms = $programRepo->findByFilters('', $pendingStatusCriteria + $pendingSubmittedCriteria, $orderBy, $dateFilters);
            }
        }
        
        return $this->render('user_content/index.html.twig', [
            'researchPapers' => $researchPapers,
            'blogPosts' => $blogPosts,
            'statistics' => $statistics,
            'projects' => $projects,
            'programs' => $programs,
            'searchQuery' => $searchQuery,
            'statusFilter' => $status,
            'sortBy' => $sortBy,
            'sortDir' => $sortDir,
            'contentType' => $contentType,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'statuses' => [
                'draft' => 'დრაფტი',
                'published' => 'გამოქვეყნებული',
                'archived' => 'არქივირებული'
            ],
            'contentTypes' => [
                'all' => 'ყველა ტიპი',
                'research' => 'კვლევითი ნაშრომი',
                'blog' => 'ბლოგ პოსტი',
                'statistics' => 'სტატისტიკა',
                'project' => 'პროექტი',
                'program' => 'პროგრამა'
            ],
            'pendingResearchPapers' => $pendingResearchPapers,
            'pendingBlogPosts' => $pendingBlogPosts,
            'pendingStatistics' => $pendingStatistics,
            'pendingProjects' => $pendingProjects,
            'pendingPrograms' => $pendingPrograms
        ]);
    }
    
    // Project management routes
    
    #[Route('/project/new', name: 'app_user_project_new')]
    public function newProject(Request $request): Response
    {
        $project = new Project();
        $project->setCreatedBy($this->getUser());
        $project->setStatus(ContentStatus::DRAFT);
        
        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($project);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროექტი წარმატებით შეიქმნა');
            
            return $this->redirectToRoute('app_user_content', [
                'type' => 'project'
            ]);
        }
        
        return $this->render('user_content/project/edit.html.twig', [
            'form' => $form->createView(),
            'project' => $project,
            'isNew' => true
        ]);
    }
    
    #[Route('/project/{id}/edit', name: 'app_user_project_edit')]
    public function editProject(Request $request, Project $project): Response
    {
        // Only allow editing if the user is the creator or has ROLE_EDITOR
        if ($project->getCreatedBy() !== $this->getUser() && !$this->isGranted('ROLE_EDITOR')) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროექტის რედაქტირების უფლება');
        }
        
        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროექტი წარმატებით განახლდა');
            
            return $this->redirectToRoute('app_user_content', [
                'type' => 'project'
            ]);
        }
        
        return $this->render('user_content/project/edit.html.twig', [
            'form' => $form->createView(),
            'project' => $project,
            'isNew' => false
        ]);
    }
    
    #[Route('/project/{id}/delete', name: 'app_user_project_delete', methods: ['POST'])]
    public function deleteProject(Request $request, Project $project): Response
    {
        // Only allow deletion if the user is the creator or has ROLE_ADMIN
        if ($project->getCreatedBy() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროექტის წაშლის უფლება');
        }
        
        if ($this->isCsrfTokenValid('delete'.$project->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($project);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროექტი წარმატებით წაიშალა');
        }
        
        return $this->redirectToRoute('app_user_content', [
            'type' => 'project'
        ]);
    }
    
    #[Route('/project/{id}/submit', name: 'app_user_project_submit', methods: ['POST'])]
    public function submitProject(Request $request, Project $project): Response
    {
        // Only allow submission if the user is the creator
        if ($project->getCreatedBy() !== $this->getUser()) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროექტის გაგზავნის უფლება');
        }
        
        if ($this->isCsrfTokenValid('submit'.$project->getId(), $request->request->get('_token'))) {
            $project->submitForReview($this->getUser());
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროექტი წარმატებით გაიგზავნა დასამტკიცებლად');
        }
        
        return $this->redirectToRoute('app_user_content', [
            'type' => 'project'
        ]);
    }
    
    #[Route('/project/{id}/approve', name: 'app_user_project_approve', methods: ['POST'])]
    #[IsGranted('ROLE_EDITOR')]
    public function approveProject(Request $request, Project $project): Response
    {
        // Check if user has permission to approve
        if (!$this->isGranted('CONTENT_PUBLISH', $project)) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროექტის დამტკიცების უფლება');
        }
        
        if ($this->isCsrfTokenValid('approve'.$project->getId(), $request->request->get('_token'))) {
            $project->approve($this->getUser());
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროექტი წარმატებით დამტკიცდა და გამოქვეყნდა');
        }
        
        return $this->redirectToRoute('app_user_content', [
            'type' => 'project'
        ]);
    }
    
    #[Route('/project/{id}/reject', name: 'app_user_project_reject', methods: ['POST'])]
    #[IsGranted('ROLE_EDITOR')]
    public function rejectProject(Request $request, Project $project): Response
    {
        // Check if user has permission to reject
        if (!$this->isGranted('CONTENT_REJECT', $project)) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროექტის უარყოფის უფლება');
        }
        
        if ($this->isCsrfTokenValid('reject'.$project->getId(), $request->request->get('_token'))) {
            $reason = $request->request->get('rejection_reason');
            $project->reject($this->getUser(), $reason);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროექტი უარყოფილ იქნა');
        }
        
        return $this->redirectToRoute('app_user_content', [
            'type' => 'project'
        ]);
    }
    
    // Program management routes
    
    #[Route('/program/new', name: 'app_user_program_new')]
    public function newProgram(Request $request): Response
    {
        $program = new Program();
        $program->setCreatedBy($this->getUser());
        $program->setStatus(ContentStatus::DRAFT);
        
        $form = $this->createForm(ProgramType::class, $program);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($program);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროგრამა წარმატებით შეიქმნა');
            
            return $this->redirectToRoute('app_user_content', [
                'type' => 'program'
            ]);
        }
        
        return $this->render('user_content/program/edit.html.twig', [
            'form' => $form->createView(),
            'program' => $program,
            'isNew' => true
        ]);
    }
    
    #[Route('/program/{id}/show', name: 'app_user_program_show')]
    public function showProgram(Program $program): Response
    {
        // Only allow viewing if the user is the creator or has ROLE_EDITOR
        if ($program->getCreatedBy() !== $this->getUser() && !$this->isGranted('ROLE_EDITOR')) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროგრამის ნახვის უფლება');
        }
        
        return $this->render('user_content/program/show.html.twig', [
            'program' => $program
        ]);
    }
    
    #[Route('/program/{id}/edit', name: 'app_user_program_edit')]
    public function editProgram(Request $request, Program $program): Response
    {
        // Only allow editing if the user is the creator or has ROLE_EDITOR
        if ($program->getCreatedBy() !== $this->getUser() && !$this->isGranted('ROLE_EDITOR')) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროგრამის რედაქტირების უფლება');
        }
        
        $form = $this->createForm(ProgramType::class, $program);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროგრამა წარმატებით განახლდა');
            
            return $this->redirectToRoute('app_user_content', [
                'type' => 'program'
            ]);
        }
        
        return $this->render('user_content/program/edit.html.twig', [
            'form' => $form->createView(),
            'program' => $program,
            'isNew' => false
        ]);
    }
    
    #[Route('/program/{id}/delete', name: 'app_user_program_delete', methods: ['POST'])]
    public function deleteProgram(Request $request, Program $program): Response
    {
        // Only allow deletion if the user is the creator or has ROLE_ADMIN
        if ($program->getCreatedBy() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროგრამის წაშლის უფლება');
        }
        
        if ($this->isCsrfTokenValid('delete'.$program->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($program);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროგრამა წარმატებით წაიშალა');
        }
        
        return $this->redirectToRoute('app_user_content', [
            'type' => 'program'
        ]);
    }
    
    #[Route('/program/{id}/submit', name: 'app_user_program_submit', methods: ['POST'])]
    public function submitProgram(Request $request, Program $program): Response
    {
        // Only allow submission if the user is the creator
        if ($program->getCreatedBy() !== $this->getUser()) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროგრამის გაგზავნის უფლება');
        }
        
        if ($this->isCsrfTokenValid('submit'.$program->getId(), $request->request->get('_token'))) {
            $program->submitForReview($this->getUser());
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროგრამა წარმატებით გაიგზავნა დასამტკიცებლად');
        }
        
        return $this->redirectToRoute('app_user_content', [
            'type' => 'program'
        ]);
    }
    
    #[Route('/program/{id}/approve', name: 'app_user_program_approve', methods: ['POST'])]
    #[IsGranted('ROLE_EDITOR')]
    public function approveProgram(Request $request, Program $program): Response
    {
        // Check if user has permission to approve
        if (!$this->isGranted('CONTENT_PUBLISH', $program)) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროგრამის დამტკიცების უფლება');
        }
        
        if ($this->isCsrfTokenValid('approve'.$program->getId(), $request->request->get('_token'))) {
            $program->approve($this->getUser());
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროგრამა წარმატებით დამტკიცდა და გამოქვეყნდა');
        }
        
        return $this->redirectToRoute('app_user_content', [
            'type' => 'program'
        ]);
    }
    
    #[Route('/program/{id}/reject', name: 'app_user_program_reject', methods: ['POST'])]
    #[IsGranted('ROLE_EDITOR')]
    public function rejectProgram(Request $request, Program $program): Response
    {
        // Check if user has permission to reject
        if (!$this->isGranted('CONTENT_REJECT', $program)) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ პროგრამის უარყოფის უფლება');
        }
        
        if ($this->isCsrfTokenValid('reject'.$program->getId(), $request->request->get('_token'))) {
            $reason = $request->request->get('rejection_reason');
            $program->reject($this->getUser(), $reason);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'პროგრამა უარყოფილ იქნა');
        }
        
        return $this->redirectToRoute('app_user_content', [
            'type' => 'program'
        ]);
    }
    
    #[Route('/research/new', name: 'app_user_research_new')]
    public function newResearchPaper(Request $request): Response
    {
        $researchPaper = new ResearchPaper();
        $researchPaper->setCreatedBy($this->getUser());
        
        $form = $this->createForm(ResearchPaperType::class, $researchPaper);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($researchPaper);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'კვლევითი ნაშრომი წარმატებით შეიქმნა');
            
            return $this->redirectToRoute('app_user_content');
        }
        
        return $this->render('user_content/research_form.html.twig', [
            'form' => $form->createView(),
            'research' => $researchPaper,
            'editing' => false,
        ]);
    }
    
    #[Route('/blog/new', name: 'app_user_blog_new')]
    public function newBlogPost(Request $request): Response
    {
        $blogPost = new BlogPost();
        $blogPost->setAuthor($this->getUser());
        
        $form = $this->createForm(BlogPostType::class, $blogPost);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($blogPost);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'ბლოგ პოსტი წარმატებით შეიქმნა');
            
            return $this->redirectToRoute('app_user_content');
        }
        
        return $this->render('user_content/blog_form.html.twig', [
            'form' => $form->createView(),
            'blog' => $blogPost,
            'editing' => false,
        ]);
    }
    
    #[Route('/statistics/new', name: 'app_user_statistics_new')]
    public function newStatistics(Request $request): Response
    {
        $statistics = new Statistics();
        $statistics->setCreatedBy($this->getUser());
        
        $form = $this->createForm(StatisticsType::class, $statistics);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($statistics);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'სტატისტიკა წარმატებით შეიქმნა');
            
            return $this->redirectToRoute('app_user_content');
        }
        
        return $this->render('user_content/statistics_form.html.twig', [
            'form' => $form->createView(),
            'statistics' => $statistics,
            'editing' => false,
        ]);
    }
}