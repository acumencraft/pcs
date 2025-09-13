<?php

namespace App\DataFixtures;

use App\Entity\Society;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class SocietyFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $society1 = new Society();
        $society1->setTitle('Digital Literacy for the Elderly');
        $society1->setTitleKa('ციფრული წიგნიერება მოხუცებისთვის');
        $society1->setContent('This program aims to bridge the digital divide by providing technology training for senior citizens. It offers workshops on basic computer skills, internet safety, and using digital communication tools.');
        $society1->setContentKa('ეს პროგრამა მიზნად ისახავს ციფრული განსხვავების აღმოფხვრას ხანდაზმული მოქალაქეებისთვის ტექნოლოგიური ტრენინგების უზრუნველყოფით. იგი გთავაზობთ სემინარებს კომპიუტერის საბაზისო უნარებზე, ინტერნეტ უსაფრთხოებაზე და ციფრული კომუნიკაციის საშუალებების გამოყენებაზე.');
        $society1->setOrganization('Digital Inclusion Foundation');
        $society1->setOrganizationKa('ციფრული ჩართულობის ფონდი');
        $society1->setIsPublished(true);
        $society1->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($society1);

        $society2 = new Society();
        $society2->setTitle('Youth Environmental Action Network');
        $society2->setTitleKa('ახალგაზრდული გარემოსდაცვითი ქსელი');
        $society2->setContent('A network of young activists working to address environmental challenges through community-based projects, advocacy, and education. The organization focuses on sustainable practices, conservation, and raising awareness about climate change.');
        $society2->setContentKa('ახალგაზრდა აქტივისტების ქსელი, რომელიც მუშაობს გარემოსდაცვითი გამოწვევების გადასაჭრელად თემზე დაფუძნებული პროექტების, ადვოკატირებისა და განათლების საშუალებით. ორგანიზაცია ორიენტირებულია მდგრად პრაქტიკაზე, კონსერვაციაზე და კლიმატის ცვლილების შესახებ ცნობიერების ამაღლებაზე.');
        $society2->setOrganization('Green Future');
        $society2->setOrganizationKa('მწვანე მომავალი');
        $society2->setIsPublished(true);
        $society2->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($society2);

        $society3 = new Society();
        $society3->setTitle('Cultural Heritage Preservation Initiative');
        $society3->setTitleKa('კულტურული მემკვიდრეობის დაცვის ინიციატივა');
        $society3->setContent('This initiative works to document, preserve, and promote cultural heritage sites and traditions. It collaborates with local communities to ensure that cultural knowledge and practices are maintained for future generations.');
        $society3->setContentKa('ეს ინიციატივა მუშაობს კულტურული მემკვიდრეობის ძეგლებისა და ტრადიციების დოკუმენტირების, შენარჩუნებისა და პოპულარიზაციისთვის. იგი თანამშრომლობს ადგილობრივ თემებთან, რათა უზრუნველყოს კულტურული ცოდნისა და პრაქტიკის შენარჩუნება მომავალი თაობებისთვის.');
        $society3->setOrganization('Heritage Conservation Alliance');
        $society3->setOrganizationKa('მემკვიდრეობის დაცვის ალიანსი');
        $society3->setIsPublished(true);
        $society3->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($society3);

        $society4 = new Society();
        $society4->setTitle('Mental Health Awareness Campaign');
        $society4->setTitleKa('ფსიქიკური ჯანმრთელობის შესახებ ცნობიერების ამაღლების კამპანია');
        $society4->setContent('A nationwide campaign to reduce stigma around mental health issues and promote access to mental health services. The program includes public education, support groups, and advocacy for improved mental health policies.');
        $society4->setContentKa('ეროვნული კამპანია ფსიქიკური ჯანმრთელობის პრობლემების გარშემო სტიგმის შესამცირებლად და ფსიქიკური ჯანმრთელობის სერვისებზე წვდომის ხელშეწყობისთვის. პროგრამა მოიცავს საზოგადოებრივ განათლებას, მხარდაჭერის ჯგუფებს და ადვოკატირებას ფსიქიკური ჯანმრთელობის პოლიტიკის გაუმჯობესებისთვის.');
        $society4->setOrganization('Minds Matter');
        $society4->setOrganizationKa('გონება მნიშვნელოვანია');
        $society4->setIsPublished(true);
        $society4->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($society4);

        $manager->flush();
    }
}
