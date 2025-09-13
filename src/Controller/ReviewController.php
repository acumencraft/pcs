<?php

namespace App\Controller;

use App\Entity\Review;
use App\Repository\ReviewRepository;
use App\Service\ReviewService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/reviews')]
#[IsGranted('ROLE_REVIEWER')]
class ReviewController extends AbstractController
{
    private ReviewService $reviewService;
    private ReviewRepository $reviewRepository;

    public function __construct(
        ReviewService $reviewService,
        ReviewRepository $reviewRepository
    ) {
        $this->reviewService = $reviewService;
        $this->reviewRepository = $reviewRepository;
    }

    #[Route('/', name: 'app_reviews_index')]
    public function index(): Response
    {
        // Get reviews assigned to this reviewer
        $pendingReviews = $this->reviewService->getPendingReviewsForReviewer($this->getUser());
        
        // Get completed reviews by this reviewer
        $completedReviews = $this->reviewRepository->findBy([
            'reviewer' => $this->getUser(),
            'approved' => [true, false], // both approved and rejected
        ], ['createdAt' => 'DESC']);
        
        return $this->render('review/index.html.twig', [
            'pendingReviews' => $pendingReviews,
            'completedReviews' => $completedReviews,
        ]);
    }

    #[Route('/{id}', name: 'app_reviews_show', methods: ['GET'])]
    public function show(Review $review): Response
    {
        // Ensure the review belongs to the current user or user is an admin/editor
        if ($review->getReviewer() !== $this->getUser() && !$this->isGranted('ROLE_EDITOR')) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ მიმოხილვაზე წვდომა');
        }
        
        // Get the content being reviewed
        $contentClass = $review->getContentClass();
        $contentId = $review->getContentId();
        
        // Load the content entity if possible
        $content = null;
        if (class_exists($contentClass)) {
            $repository = $this->getDoctrine()->getRepository($contentClass);
            $content = $repository->find($contentId);
        }
        
        return $this->render('review/show.html.twig', [
            'review' => $review,
            'content' => $content,
        ]);
    }

    #[Route('/{id}/complete', name: 'app_reviews_complete', methods: ['GET', 'POST'])]
    public function complete(Request $request, Review $review): Response
    {
        // Ensure the review belongs to the current user or user is an admin/editor
        if ($review->getReviewer() !== $this->getUser() && !$this->isGranted('ROLE_EDITOR')) {
            throw $this->createAccessDeniedException('თქვენ არ გაქვთ ამ მიმოხილვაზე წვდომა');
        }
        
        // Don't allow re-reviewing if already completed
        if ($review->isApproved() !== null) {
            $this->addFlash('warning', 'ეს მიმოხილვა უკვე დასრულებულია');
            return $this->redirectToRoute('app_reviews_show', ['id' => $review->getId()]);
        }
        
        // Handle form submission
        if ($request->isMethod('POST')) {
            $approved = $request->request->get('approved') === '1';
            $comment = $request->request->get('comment', '');
            $improvements = $request->request->get('improvements', '');
            
            // Complete the review
            $this->reviewService->completeReview($review, $approved, $comment, $improvements);
            
            $this->addFlash('success', 'მიმოხილვა წარმატებით დასრულდა');
            return $this->redirectToRoute('app_reviews_index');
        }
        
        // Get the content being reviewed
        $contentClass = $review->getContentClass();
        $contentId = $review->getContentId();
        
        // Load the content entity if possible
        $content = null;
        if (class_exists($contentClass)) {
            $repository = $this->getDoctrine()->getRepository($contentClass);
            $content = $repository->find($contentId);
        }
        
        return $this->render('review/complete.html.twig', [
            'review' => $review,
            'content' => $content,
        ]);
    }
}