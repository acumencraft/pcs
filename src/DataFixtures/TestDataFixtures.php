<?php

namespace App\DataFixtures;

use App\Entity\Statistics;
use App\Entity\Project;
use App\Entity\Program;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use DateTimeImmutable;

class TestDataFixtures extends Fixture implements FixtureGroupInterface
{
    private $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }
    
    public static function getGroups(): array
    {
        return ['test_data'];
    }

    public function load(ObjectManager $manager): void
    {
        // Get admin user
        $userRepository = $manager->getRepository(User::class);
        $adminUser = $userRepository->findOneBy(['email' => 'admin@pcs.ge']);
        
        if (!$adminUser) {
            throw new \Exception('Admin user not found. Please create a user with email admin@pcs.ge first.');
        }
        
        // Check if fixtures already loaded by looking for a specific statistics record
        $statisticsRepository = $manager->getRepository(Statistics::class);
        $existingStats = $statisticsRepository->findOneBy(['title' => 'Prison Population Statistics 2023']);
        
        if ($existingStats) {
            echo "Test data already exists, skipping...\n";
            return;
        }
        
        // Statistics test data
        $statistics1 = new Statistics();
        $statistics1->setTitle('Prison Population Statistics 2023');
        $statistics1->setTitleKa('სასჯელაღსრულების დაწესებულებების სტატისტიკა 2023');
        $statistics1->setDescription('Annual statistics on prison population, including demographic breakdowns and offense categories.');
        $statistics1->setDescriptionKa('წლიური სტატისტიკა სასჯელაღსრულების დაწესებულებებში მყოფ პირთა შესახებ, მათ შორის დემოგრაფიული მონაცემები და დანაშაულის კატეგორიები.');
        $statistics1->setCategory('Prison');
        $statistics1->setCategoryKa('სასჯელაღსრულება');
        $statistics1->setSource('Ministry of Justice');
        $statistics1->setSourceKa('იუსტიციის სამინისტრო');
        $statistics1->setData('{"total": 9500, "male": 9000, "female": 500}');
        $statistics1->setImageFilename('prison-stats-2023.jpg');
        $statistics1->setYear(2023);
        $statistics1->setIsPublished(true);
        $statistics1->setCreatedAt(new DateTimeImmutable('2023-01-15 10:00:00'));
        $statistics1->setUpdatedAt(new DateTimeImmutable('2023-01-15 10:00:00'));
        $statistics1->setCreatedBy($adminUser);
        
        $statistics2 = new Statistics();
        $statistics2->setTitle('Crime Rate Analysis 2023');
        $statistics2->setTitleKa('დანაშაულის მაჩვენებლების ანალიზი 2023');
        $statistics2->setDescription('Analysis of crime rates across different regions of Georgia with year-over-year comparisons.');
        $statistics2->setDescriptionKa('საქართველოს სხვადასხვა რეგიონში დანაშაულის მაჩვენებლების ანალიზი წლიური შედარებებით.');
        $statistics2->setCategory('Crime');
        $statistics2->setCategoryKa('დანაშაული');
        $statistics2->setSource('National Statistics Office');
        $statistics2->setSourceKa('სტატისტიკის ეროვნული სამსახური');
        $statistics2->setData('{"total_crimes": 12500, "violent_crimes": 2000, "property_crimes": 7000}');
        $statistics2->setImageFilename('crime-analysis-2023.jpg');
        $statistics2->setYear(2023);
        $statistics2->setIsPublished(true);
        $statistics2->setCreatedAt(new DateTimeImmutable('2023-02-20 14:30:00'));
        $statistics2->setUpdatedAt(new DateTimeImmutable('2023-02-20 14:30:00'));
        $statistics2->setCreatedBy($adminUser);
        
        $statistics3 = new Statistics();
        $statistics3->setTitle('Rehabilitation Success Rates');
        $statistics3->setTitleKa('რეაბილიტაციის წარმატების მაჩვენებლები');
        $statistics3->setDescription('Statistics on rehabilitation program success rates and recidivism reduction.');
        $statistics3->setDescriptionKa('სტატისტიკა რეაბილიტაციის პროგრამების წარმატების მაჩვენებლებზე და რეციდივიზმის შემცირებაზე.');
        $statistics3->setCategory('Rehabilitation');
        $statistics3->setCategoryKa('რეაბილიტაცია');
        $statistics3->setSource('Rehabilitation Center of Georgia');
        $statistics3->setSourceKa('საქართველოს რეაბილიტაციის ცენტრი');
        $statistics3->setData('{"success_rate": 65, "recidivism_reduction": 30}');
        $statistics3->setImageFilename('rehab-success.jpg');
        $statistics3->setYear(2023);
        $statistics3->setIsPublished(true);
        $statistics3->setCreatedAt(new DateTimeImmutable('2023-03-10 09:15:00'));
        $statistics3->setUpdatedAt(new DateTimeImmutable('2023-03-10 09:15:00'));
        $statistics3->setCreatedBy($adminUser);
        
        $manager->persist($statistics1);
        $manager->persist($statistics2);
        $manager->persist($statistics3);
        
        // Project test data
        $project1 = new Project();
        $project1->setTitle('Prison Reform Initiative');
        $project1->setTitleKa('სასჯელაღსრულების რეფორმის ინიციატივა');
        $project1->setContent('<p>A comprehensive project to reform prison conditions and improve rehabilitation services in Georgian prisons.</p><p>The project includes infrastructure improvements, staff training, and new rehabilitation programs.</p>');
        $project1->setContentKa('<p>ყოვლისმომცველი პროექტი საქართველოს ციხეებში პირობების გასაუმჯობესებლად და სარეაბილიტაციო სერვისების გასაუმჯობესებლად.</p><p>პროექტი მოიცავს ინფრასტრუქტურის გაუმჯობესებას, პერსონალის ტრენინგს და ახალ სარეაბილიტაციო პროგრამებს.</p>');
        $project1->setSummary('Improving prison conditions and rehabilitation services across Georgia');
        $project1->setSummaryKa('საქართველოს მასშტაბით ციხის პირობებისა და სარეაბილიტაციო მომსახურების გაუმჯობესება');
        $project1->setImageFilename('prison-reform.jpg');
        $project1->setCategory('Reform');
        $project1->setCategoryKa('რეფორმა');
        $project1->setStatus(\App\Enum\ContentStatus::PUBLISHED);
        $project1->setStartDate(new DateTimeImmutable('2023-01-01'));
        $project1->setEndDate(new DateTimeImmutable('2025-12-31'));
        $project1->setFundingSource('EU Justice Program');
        $project1->setFundingSourceKa('ევროკავშირის იუსტიციის პროგრამა');
        $project1->setPartners('Ministry of Justice, NGO Coalition for Justice Reform');
        $project1->setPartnersKa('იუსტიციის სამინისტრო, არასამთავრობო ორგანიზაციების კოალიცია იუსტიციის რეფორმისთვის');
        $project1->setIsPublished(true);
        $project1->setCreatedAt(new DateTimeImmutable('2023-01-05 11:20:00'));
        $project1->setUpdatedAt(new DateTimeImmutable('2023-01-05 11:20:00'));
        $project1->setCreatedBy($adminUser);
        
        $project2 = new Project();
        $project2->setTitle('Youth Crime Prevention');
        $project2->setTitleKa('ახალგაზრდების დანაშაულის პრევენცია');
        $project2->setContent('<p>A project focused on preventing youth crime through education, community engagement, and mentorship.</p><p>The project works with schools, community centers, and families to provide positive alternatives to crime.</p>');
        $project2->setContentKa('<p>პროექტი, რომელიც ფოკუსირებულია ახალგაზრდების დანაშაულის პრევენციაზე განათლების, თემის ჩართულობისა და მენტორობის გზით.</p><p>პროექტი მუშაობს სკოლებთან, საზოგადოებრივ ცენტრებთან და ოჯახებთან, რათა უზრუნველყოს დანაშაულის დადებითი ალტერნატივები.</p>');
        $project2->setSummary('Preventing youth crime through education and community engagement');
        $project2->setSummaryKa('ახალგაზრდების დანაშაულის პრევენცია განათლებისა და თემის ჩართულობის გზით');
        $project2->setImageFilename('youth-crime-prevention.jpg');
        $project2->setCategory('Prevention');
        $project2->setCategoryKa('პრევენცია');
        $project2->setStatus(\App\Enum\ContentStatus::PUBLISHED);
        $project2->setStartDate(new DateTimeImmutable('2022-06-01'));
        $project2->setEndDate(new DateTimeImmutable('2023-05-31'));
        $project2->setFundingSource('Ministry of Education');
        $project2->setFundingSourceKa('განათლების სამინისტრო');
        $project2->setPartners('Schools Association, Youth Centers Network');
        $project2->setPartnersKa('სკოლების ასოციაცია, ახალგაზრდული ცენტრების ქსელი');
        $project2->setIsPublished(true);
        $project2->setCreatedAt(new DateTimeImmutable('2022-05-20 09:45:00'));
        $project2->setUpdatedAt(new DateTimeImmutable('2023-06-15 16:30:00'));
        $project2->setCreatedBy($adminUser);
        
        $manager->persist($project1);
        $manager->persist($project2);
        
        // Program test data
        $program1 = new Program();
        $program1->setTitle('Vocational Training for Inmates');
        $program1->setTitleKa('პატიმრების პროფესიული მომზადება');
        $program1->setContent('<p>A comprehensive vocational training program for inmates to develop marketable skills before release.</p><p>The program offers training in carpentry, welding, IT, and culinary arts.</p>');
        $program1->setContentKa('<p>პატიმრებისთვის ყოვლისმომცველი პროფესიული მომზადების პროგრამა, რათა განვითარდეს სამარკეტო უნარები გათავისუფლებამდე.</p><p>პროგრამა გთავაზობთ ტრენინგს ხუროობაში, შედუღებაში, IT-ში და კულინარიულ ხელოვნებაში.</p>');
        $program1->setShortDescription('Vocational skills training for inmates to facilitate successful reintegration');
        $program1->setShortDescriptionKa('პატიმრებისთვის პროფესიული უნარების ტრენინგი წარმატებული რეინტეგრაციის ხელშეწყობისთვის');
        $program1->setImageFilename('vocational-training.jpg');
        $program1->setCategory('Education');
        $program1->setCategoryKa('განათლება');
        $program1->setStartDate(new DateTimeImmutable('2023-01-15'));
        $program1->setEndDate(new DateTimeImmutable('2024-01-14'));
        $program1->setStatus(\App\Enum\ContentStatus::PUBLISHED);
        $program1->setIsPublished(true);
        $program1->setCreatedAt(new DateTimeImmutable('2022-12-10 10:30:00'));
        $program1->setUpdatedAt(new DateTimeImmutable('2022-12-10 10:30:00'));
        $program1->setCreatedBy($adminUser);
        
        $program2 = new Program();
        $program2->setTitle('Community Supervision Enhancement');
        $program2->setTitleKa('საზოგადოებრივი ზედამხედველობის გაუმჯობესება');
        $program2->setContent('<p>A program to enhance community supervision methods for probationers and parolees.</p><p>Includes risk assessment tools, case management improvements, and support services.</p>');
        $program2->setContentKa('<p>პროგრამა პრობაციონერებისა და პირობით ვადამდე გათავისუფლებულთათვის საზოგადოებრივი ზედამხედველობის მეთოდების გასაუმჯობესებლად.</p><p>მოიცავს რისკების შეფასების ინსტრუმენტებს, საქმის მართვის გაუმჯობესებას და მხარდამჭერ მომსახურებას.</p>');
        $program2->setShortDescription('Improving supervision and support for probationers and parolees');
        $program2->setShortDescriptionKa('პრობაციონერებისა და პირობით ვადამდე გათავისუფლებულთა ზედამხედველობისა და მხარდაჭერის გაუმჯობესება');
        $program2->setImageFilename('community-supervision.jpg');
        $program2->setCategory('Probation');
        $program2->setCategoryKa('პრობაცია');
        $program2->setStartDate(new DateTimeImmutable('2023-03-01'));
        $program2->setEndDate(new DateTimeImmutable('2025-02-28'));
        $program2->setStatus(\App\Enum\ContentStatus::PUBLISHED);
        $program2->setIsPublished(true);
        $program2->setCreatedAt(new DateTimeImmutable('2023-02-15 14:20:00'));
        $program2->setUpdatedAt(new DateTimeImmutable('2023-02-15 14:20:00'));
        $program2->setCreatedBy($adminUser);
        
        $manager->persist($program1);
        $manager->persist($program2);
        
        $manager->flush();
    }
}
