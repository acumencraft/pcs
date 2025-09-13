<?php

namespace App\DataFixtures;

use App\Entity\Program;
use App\Entity\Project;
use App\Entity\Statistics;
use App\Entity\User;
use App\Enum\ContentStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class NewContentFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        // Get or create users from database
        $admin = $manager->getRepository(User::class)->findOneBy(['email' => 'admin@pcs.ge']);
        $editor = $manager->getRepository(User::class)->findOneBy(['email' => 'editor@pcs.ge']);
        $user = $manager->getRepository(User::class)->findOneBy(['email' => 'user@pcs.ge']);
        
        if (!$admin || !$editor || !$user) {
            throw new \Exception('User fixtures must be loaded first. Missing admin, editor or user.');
        }
        
        // Create Programs
        $this->createPrograms($manager, $admin, $editor, $user);
        
        // Create Projects
        $this->createProjects($manager, $admin, $editor, $user);
        
        // Create Statistics
        $this->createStatistics($manager, $admin, $editor, $user);
        
        $manager->flush();
    }
    
    private function createPrograms(ObjectManager $manager, User $admin, User $editor, User $user): void
    {
        // Program 1 - Published
        $program1 = new Program();
        $program1->setTitle('Educational Program');
        $program1->setTitleKa('საგანმანათლებლო პროგრამა');
        $program1->setContent('<p>This is a comprehensive educational program aimed at developing skills in various areas.</p>');
        $program1->setContentKa('<p>ეს არის ყოვლისმომცველი საგანმანათლებლო პროგრამა, რომელიც მიზნად ისახავს სხვადასხვა სფეროში უნარების განვითარებას.</p>');
        $program1->setShortDescription('Educational program for skill development');
        $program1->setShortDescriptionKa('საგანმანათლებლო პროგრამა უნარების განვითარებისთვის');
        $program1->setCategory('Education');
        $program1->setCategoryKa('განათლება');
        $program1->setStartDate(new \DateTimeImmutable('2025-01-01'));
        $program1->setEndDate(new \DateTimeImmutable('2025-12-31'));
        $program1->setStatus(ContentStatus::PUBLISHED);
        $program1->setIsPublished(true);
        $program1->setCreatedBy($admin);
        $program1->setApprovedBy($editor);
        $program1->setIsSubmitted(true);
        $program1->setSubmittedAt(new \DateTimeImmutable('-2 days'));
        $program1->setPublishedAt(new \DateTimeImmutable('-1 day'));
        $manager->persist($program1);
        
        // Program 2 - Draft
        $program2 = new Program();
        $program2->setTitle('Research Program');
        $program2->setTitleKa('კვლევითი პროგრამა');
        $program2->setContent('<p>This program focuses on research methodologies and practices.</p>');
        $program2->setContentKa('<p>ეს პროგრამა ფოკუსირებულია კვლევის მეთოდოლოგიებსა და პრაქტიკებზე.</p>');
        $program2->setShortDescription('Research methodology program');
        $program2->setShortDescriptionKa('კვლევის მეთოდოლოგიის პროგრამა');
        $program2->setCategory('Research');
        $program2->setCategoryKa('კვლევა');
        $program2->setStartDate(new \DateTimeImmutable('2025-03-01'));
        $program2->setEndDate(new \DateTimeImmutable('2025-11-30'));
        $program2->setStatus(ContentStatus::DRAFT);
        $program2->setIsPublished(false);
        $program2->setCreatedBy($user);
        $program2->setIsSubmitted(true);
        $program2->setSubmittedAt(new \DateTimeImmutable('-6 hours'));
        $manager->persist($program2);
        
        // Program 3 - Archived
        $program3 = new Program();
        $program3->setTitle('Past Training Program');
        $program3->setTitleKa('წარსული ტრენინგ პროგრამა');
        $program3->setContent('<p>This was a training program that has now concluded.</p>');
        $program3->setContentKa('<p>ეს იყო ტრენინგ პროგრამა, რომელიც ახლა დასრულებულია.</p>');
        $program3->setShortDescription('Past training program');
        $program3->setShortDescriptionKa('წარსული ტრენინგ პროგრამა');
        $program3->setCategory('Training');
        $program3->setCategoryKa('ტრენინგი');
        $program3->setStartDate(new \DateTimeImmutable('2024-01-01'));
        $program3->setEndDate(new \DateTimeImmutable('2024-12-31'));
        $program3->setStatus(ContentStatus::ARCHIVED);
        $program3->setIsPublished(false);
        $program3->setCreatedBy($editor);
        $program3->setApprovedBy($admin);
        $program3->setIsSubmitted(true);
        $program3->setSubmittedAt(new \DateTimeImmutable('-6 months'));
        $program3->setPublishedAt(new \DateTimeImmutable('-6 months'));
        $program3->setArchivedAt(new \DateTimeImmutable('-1 month'));
        $manager->persist($program3);
    }
    
    private function createProjects(ObjectManager $manager, User $admin, User $editor, User $user): void
    {
        // Project 1 - Published
        $project1 = new Project();
        $project1->setTitle('Community Development Project');
        $project1->setTitleKa('თემის განვითარების პროექტი');
        $project1->setContent('<p>A project focused on developing local communities through various initiatives.</p>');
        $project1->setContentKa('<p>პროექტი, რომელიც ფოკუსირებულია ადგილობრივი თემების განვითარებაზე სხვადასხვა ინიციატივების მეშვეობით.</p>');
        $project1->setSummary('Community development through local initiatives');
        $project1->setSummaryKa('თემის განვითარება ადგილობრივი ინიციატივების მეშვეობით');
        $project1->setCategory('Social Development');
        $project1->setCategoryKa('სოციალური განვითარება');
        $project1->setStartDate(new \DateTimeImmutable('2025-02-01'));
        $project1->setEndDate(new \DateTimeImmutable('2025-08-31'));
        $project1->setFundingSource('International Development Agency');
        $project1->setFundingSourceKa('საერთაშორისო განვითარების სააგენტო');
        $project1->setPartners('Local NGOs, Government Agencies');
        $project1->setPartnersKa('ადგილობრივი არასამთავრობო ორგანიზაციები, სამთავრობო უწყებები');
        $project1->setStatus(ContentStatus::PUBLISHED);
        $project1->setIsPublished(true);
        $project1->setCreatedBy($admin);
        $project1->setApprovedBy($editor);
        $project1->setIsSubmitted(true);
        $project1->setSubmittedAt(new \DateTimeImmutable('-3 days'));
        $project1->setPublishedAt(new \DateTimeImmutable('-2 days'));
        $manager->persist($project1);
        
        // Project 2 - Draft
        $project2 = new Project();
        $project2->setTitle('Policy Research Project');
        $project2->setTitleKa('პოლიტიკის კვლევის პროექტი');
        $project2->setContent('<p>This project aims to research and recommend policy improvements.</p>');
        $project2->setContentKa('<p>ეს პროექტი მიზნად ისახავს პოლიტიკის გაუმჯობესების კვლევასა და რეკომენდაციას.</p>');
        $project2->setSummary('Research on policy improvements');
        $project2->setSummaryKa('კვლევა პოლიტიკის გაუმჯობესებაზე');
        $project2->setCategory('Policy Research');
        $project2->setCategoryKa('პოლიტიკის კვლევა');
        $project2->setStartDate(new \DateTimeImmutable('2025-05-01'));
        $project2->setEndDate(null);
        $project2->setFundingSource('Research Foundation');
        $project2->setFundingSourceKa('კვლევითი ფონდი');
        $project2->setPartners('Universities, Think Tanks');
        $project2->setPartnersKa('უნივერსიტეტები, ანალიტიკური ცენტრები');
        $project2->setStatus(ContentStatus::DRAFT);
        $project2->setIsPublished(false);
        $project2->setCreatedBy($user);
        $project2->setIsSubmitted(true);
        $project2->setSubmittedAt(new \DateTimeImmutable('-12 hours'));
        $manager->persist($project2);
        
        // Project 3 - Archived
        $project3 = new Project();
        $project3->setTitle('Past Environmental Project');
        $project3->setTitleKa('წარსული გარემოსდაცვითი პროექტი');
        $project3->setContent('<p>This was a project focused on environmental conservation.</p>');
        $project3->setContentKa('<p>ეს იყო პროექტი, რომელიც ფოკუსირებული იყო გარემოს დაცვაზე.</p>');
        $project3->setSummary('Environmental conservation initiatives');
        $project3->setSummaryKa('გარემოს დაცვის ინიციატივები');
        $project3->setCategory('Environment');
        $project3->setCategoryKa('გარემო');
        $project3->setStartDate(new \DateTimeImmutable('2024-01-01'));
        $project3->setEndDate(new \DateTimeImmutable('2024-12-31'));
        $project3->setFundingSource('Environmental Protection Agency');
        $project3->setFundingSourceKa('გარემოს დაცვის სააგენტო');
        $project3->setPartners('Environmental NGOs, Local Communities');
        $project3->setPartnersKa('გარემოსდაცვითი არასამთავრობო ორგანიზაციები, ადგილობრივი თემები');
        $project3->setStatus(ContentStatus::ARCHIVED);
        $project3->setIsPublished(false);
        $project3->setCreatedBy($editor);
        $project3->setApprovedBy($admin);
        $project3->setIsSubmitted(true);
        $project3->setSubmittedAt(new \DateTimeImmutable('-8 months'));
        $project3->setPublishedAt(new \DateTimeImmutable('-8 months'));
        $project3->setArchivedAt(new \DateTimeImmutable('-2 months'));
        $manager->persist($project3);
    }
    
    private function createStatistics(ObjectManager $manager, User $admin, User $editor, User $user): void
    {
        // Statistics 1 - Published
        $stats1 = new Statistics();
        $stats1->setTitle('Economic Indicators 2024');
        $stats1->setTitleKa('ეკონომიკური ინდიკატორები 2024');
        $stats1->setDescription('Key economic indicators for the year 2024, including GDP growth, inflation, and employment.');
        $stats1->setDescriptionKa('2024 წლის ძირითადი ეკონომიკური ინდიკატორები, მათ შორის მშპ-ს ზრდა, ინფლაცია და დასაქმება.');
        $stats1->setCategory('Economy');
        $stats1->setCategoryKa('ეკონომიკა');
        $stats1->setSource('National Statistics Office');
        $stats1->setSourceKa('ეროვნული სტატისტიკის სამსახური');
        $stats1->setData('{"gdp_growth": 3.5, "inflation": 2.1, "unemployment": 8.2}');
        $stats1->setYear(2024);
        $stats1->setStatus(ContentStatus::PUBLISHED);
        $stats1->setIsPublished(true);
        $stats1->setCreatedBy($admin);
        $stats1->setApprovedBy($editor);
        $stats1->setIsSubmitted(true);
        $stats1->setSubmittedAt(new \DateTimeImmutable('-5 days'));
        $stats1->setPublishedAt(new \DateTimeImmutable('-4 days'));
        $manager->persist($stats1);
        
        // Statistics 2 - Draft
        $stats2 = new Statistics();
        $stats2->setTitle('Education Statistics 2025');
        $stats2->setTitleKa('განათლების სტატისტიკა 2025');
        $stats2->setDescription('Education statistics covering enrollment rates, graduation rates, and educational achievement.');
        $stats2->setDescriptionKa('განათლების სტატისტიკა, რომელიც მოიცავს ჩარიცხვის მაჩვენებლებს, კურსდამთავრებულთა მაჩვენებლებს და საგანმანათლებლო მიღწევებს.');
        $stats2->setCategory('Education');
        $stats2->setCategoryKa('განათლება');
        $stats2->setSource('Ministry of Education');
        $stats2->setSourceKa('განათლების სამინისტრო');
        $stats2->setData('{"enrollment_rate": 92.5, "graduation_rate": 78.3, "literacy_rate": 99.1}');
        $stats2->setYear(2025);
        $stats2->setStatus(ContentStatus::DRAFT);
        $stats2->setIsPublished(false);
        $stats2->setCreatedBy($user);
        $stats2->setIsSubmitted(true);
        $stats2->setSubmittedAt(new \DateTimeImmutable('-18 hours'));
        $manager->persist($stats2);
        
        // Statistics 3 - Archived
        $stats3 = new Statistics();
        $stats3->setTitle('Health Statistics 2023');
        $stats3->setTitleKa('ჯანმრთელობის სტატისტიკა 2023');
        $stats3->setDescription('Health statistics from 2023, including healthcare access, disease prevalence, and healthcare outcomes.');
        $stats3->setDescriptionKa('2023 წლის ჯანმრთელობის სტატისტიკა, მათ შორის ჯანდაცვაზე წვდომა, დაავადებების გავრცელება და ჯანდაცვის შედეგები.');
        $stats3->setCategory('Health');
        $stats3->setCategoryKa('ჯანმრთელობა');
        $stats3->setSource('Ministry of Health');
        $stats3->setSourceKa('ჯანდაცვის სამინისტრო');
        $stats3->setData('{"healthcare_coverage": 87.2, "life_expectancy": 76.5, "infant_mortality": 3.2}');
        $stats3->setYear(2023);
        $stats3->setStatus(ContentStatus::ARCHIVED);
        $stats3->setIsPublished(false);
        $stats3->setCreatedBy($editor);
        $stats3->setApprovedBy($admin);
        $stats3->setIsSubmitted(true);
        $stats3->setSubmittedAt(new \DateTimeImmutable('-14 months'));
        $stats3->setPublishedAt(new \DateTimeImmutable('-14 months'));
        $stats3->setArchivedAt(new \DateTimeImmutable('-3 months'));
        $manager->persist($stats3);
    }
}
