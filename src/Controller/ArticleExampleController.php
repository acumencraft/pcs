<?php

namespace App\Controller;

use App\Entity\Article;
use App\Repository\ArticleRepository;
use App\Repository\TagRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ArticleExampleController extends AbstractController
{
    /**
     * მაგალითი სტატიის დეტალური გვერდის
     * ყველა კომპონენტის ჩვენებით
     */
    #[Route('/resources/articles/{slug}/complete-example', name: 'app_article_complete_example')]
    public function showCompleteExample(
        string $slug, 
        ArticleRepository $articleRepository,
        TagRepository $tagRepository
    ): Response {
        // მივიღოთ სტატია slug-ის მიხედვით
        $article = $articleRepository->findOneBy(['slug' => $slug]);
        
        if (!$article) {
            throw $this->createNotFoundException('სტატია ვერ მოიძებნა');
        }
        
        // დაკავშირებული სტატიები
        $relatedArticles = $articleRepository->findRelatedArticles($article, 5);
        
        // პოპულარული თეგები
        $popularTags = $tagRepository->findPopularTags(10);
        
        // მსგავსი კონტენტი
        $relatedContent = $articleRepository->findMixedContent($article, 3);
        
        return $this->render('article/show_complete_example.html.twig', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
            'popularTags' => $popularTags,
            'relatedContent' => $relatedContent,
            'site_name' => 'PCS - Person • Crime • Society',
        ]);
    }
}