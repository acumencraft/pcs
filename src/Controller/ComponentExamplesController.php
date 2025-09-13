<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * კომპონენტების მაგალითების კონტროლერი
 */
class ComponentExamplesController extends AbstractController
{
    /**
     * კონტენტის კომპონენტების მაგალითი
     */
    #[Route('/examples/content-components', name: 'app_examples_content_components')]
    public function contentComponentsExample(): Response
    {
        // მოდელირებული სტატიის მონაცემები მაგალითისთვის
        $article = [
            'id' => 1,
            'title' => 'საქართველოს სისხლის სამართლის კოდექსის ანალიზი',
            'slug' => 'saqartvelos-sisxlis-samartlis-kodeqsis-analizi',
            'content' => '<p>სტატიის შინაარსი აქ იქნება. დეტალური ანალიზი საქართველოს სისხლის სამართლის კოდექსის შესახებ...</p><p>მეორე პარაგრაფი სტატიის შინაარსით.</p><p>მესამე პარაგრაფი სტატიის შინაარსით.</p>',
            'readingTime' => 8,
            'status' => 'published',
            'publicationDate' => new \DateTime('2023-12-15'),
            'updatedAt' => new \DateTime('2024-01-10'),
            'featuredImage' => 'https://via.placeholder.com/1200x600',
            'author' => [
                'id' => 1,
                'firstName' => 'გიორგი',
                'lastName' => 'მაისურაძე',
                'profileImage' => 'https://via.placeholder.com/150',
                'bio' => 'იურისტი და მკვლევარი სისხლის სამართლის მიმართულებით'
            ],
            'tags' => [
                ['id' => 1, 'name' => 'სისხლის სამართალი', 'count' => 42],
                ['id' => 2, 'name' => 'კანონმდებლობა', 'count' => 27],
                ['id' => 3, 'name' => 'სამართლებრივი ანალიზი', 'count' => 15],
                ['id' => 4, 'name' => 'იურიდიული კვლევა', 'count' => 8]
            ],
            'comments' => [
                [
                    'id' => 101,
                    'author' => [
                        'name' => 'ნინო გელაშვილი',
                        'avatar' => 'https://via.placeholder.com/50'
                    ],
                    'content' => 'ძალიან საინტერესო სტატიაა, მადლობა გაზიარებისთვის!',
                    'createdAt' => new \DateTime('2024-01-15 14:23'),
                    'replies' => []
                ],
                [
                    'id' => 102,
                    'author' => [
                        'name' => 'დავით კვარაცხელია',
                        'avatar' => null
                    ],
                    'content' => 'ვფიქრობ, რომ ამ საკითხთან დაკავშირებით უფრო დეტალური კვლევაა საჭირო. რა აზრის ხართ ახალ ცვლილებებთან დაკავშირებით?',
                    'createdAt' => new \DateTime('2024-01-16 09:45'),
                    'replies' => [
                        [
                            'id' => 103,
                            'author' => [
                                'name' => 'გიორგი მაისურაძე',
                                'avatar' => 'https://via.placeholder.com/50'
                            ],
                            'content' => 'გმადლობთ კომენტარისთვის! ახალ ცვლილებებს შემდეგ სტატიაში განვიხილავ დეტალურად.',
                            'createdAt' => new \DateTime('2024-01-16 10:12')
                        ]
                    ]
                ]
            ]
        ];
        
        // მსგავსი სტატიები
        $relatedArticles = [
            [
                'id' => 2,
                'title' => 'ადმინისტრაციული სამართალდარღვევის კოდექსის რეფორმა',
                'slug' => 'administraciuli-samartaldargvevis-kodeqsis-reforma',
                'publicationDate' => new \DateTime('2023-11-20')
            ],
            [
                'id' => 3,
                'title' => 'პროკურატურის როლი სისხლის სამართლის საქმეებში',
                'slug' => 'prokuraturis-roli-sisxlis-samartlis-saqmeebshi',
                'publicationDate' => new \DateTime('2023-12-05')
            ],
            [
                'id' => 4,
                'title' => 'ევროკავშირის სტანდარტები და საქართველოს სისხლის სამართალი',
                'slug' => 'evrokavshiris-standartebi-da-saqartvelos-sisxlis-samartali',
                'publicationDate' => new \DateTime('2024-01-03')
            ]
        ];
        
        // პოპულარული თეგები
        $popularTags = [
            ['id' => 1, 'name' => 'სისხლის სამართალი', 'count' => 42],
            ['id' => 5, 'name' => 'სამოქალაქო სამართალი', 'count' => 38],
            ['id' => 2, 'name' => 'კანონმდებლობა', 'count' => 27],
            ['id' => 6, 'name' => 'მოსამართლეები', 'count' => 24],
            ['id' => 7, 'name' => 'ადვოკატები', 'count' => 19],
            ['id' => 3, 'name' => 'სამართლებრივი ანალიზი', 'count' => 15],
            ['id' => 8, 'name' => 'უზენაესი სასამართლო', 'count' => 12],
            ['id' => 9, 'name' => 'საკონსტიტუციო სასამართლო', 'count' => 10],
            ['id' => 4, 'name' => 'იურიდიული კვლევა', 'count' => 8],
            ['id' => 10, 'name' => 'ევროკავშირი', 'count' => 7]
        ];
        
        // სხვა მსგავსი კონტენტი
        $relatedContent = [
            [
                'id' => 5,
                'title' => 'საქართველოს კანონი ადვოკატთა შესახებ',
                'slug' => 'saqartvelos-kanoni-advokatebis-shesaxeb',
                'type' => 'article',
                'image' => 'https://via.placeholder.com/400x250',
                'excerpt' => 'კანონის დეტალური მიმოხილვა და ახალი ცვლილებები',
                'date' => new \DateTime('2023-12-01')
            ],
            [
                'id' => 6,
                'title' => 'იურიდიული პროფესიის ეთიკის საკითხები',
                'slug' => 'iuridiuli-profesiis-etikis-sakitxebi',
                'type' => 'course',
                'image' => 'https://via.placeholder.com/400x250',
                'excerpt' => 'ონლაინ კურსი იურისტებისთვის ეთიკის საკითხებზე',
                'date' => new \DateTime('2024-01-05')
            ],
            [
                'id' => 7,
                'title' => 'სასამართლო პრაქტიკის მიმოხილვა - 2023 წელი',
                'slug' => 'sasamartlo-praqtikis-mimoxilva-2023',
                'type' => 'research',
                'image' => 'https://via.placeholder.com/400x250',
                'excerpt' => 'ყველაზე მნიშვნელოვანი სასამართლო გადაწყვეტილებები 2023 წელს',
                'date' => new \DateTime('2024-01-20')
            ]
        ];
        
        return $this->render('article/show_complete_example.html.twig', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
            'popularTags' => $popularTags,
            'relatedContent' => $relatedContent,
            'site_name' => 'PCS - Person • Crime • Society',
        ]);
    }
    
    /**
     * ფორმის კომპონენტების მაგალითი
     */
    #[Route('/examples/form-components', name: 'app_examples_form_components')]
    public function formComponentsExample(): Response
    {
        return $this->render('components/form_examples.html.twig', [
            'site_name' => 'PCS - Person • Crime • Society',
        ]);
    }
}