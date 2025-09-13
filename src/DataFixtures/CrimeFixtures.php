<?php

namespace App\DataFixtures;

use App\Entity\Crime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class CrimeFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $crime1 = new Crime();
        $crime1->setTitle('Cybercrime in Modern Society');
        $crime1->setTitleKa('კიბერდანაშაული თანამედროვე საზოგადოებაში');
        $crime1->setContent('Cybercrime has become a significant threat in our digital age. This article examines the most common forms of cybercrime and their impact on individuals and businesses.');
        $crime1->setContentKa('კიბერდანაშაული მნიშვნელოვან საფრთხედ იქცა ჩვენს ციფრულ ეპოქაში. ეს სტატია განიხილავს კიბერდანაშაულის ყველაზე გავრცელებულ ფორმებს და მათ გავლენას ინდივიდებსა და ბიზნესებზე.');
        $crime1->setCategory('Cybercrime');
        $crime1->setCategoryKa('კიბერდანაშაული');
        $crime1->setIsPublished(true);
        $crime1->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($crime1);

        $crime2 = new Crime();
        $crime2->setTitle('Financial Fraud Prevention');
        $crime2->setTitleKa('ფინანსური თაღლითობის პრევენცია');
        $crime2->setContent('Financial fraud affects millions of people worldwide. Learn about the common types of financial fraud and how to protect yourself from becoming a victim.');
        $crime2->setContentKa('ფინანსური თაღლითობა მილიონობით ადამიანზე ახდენს გავლენას მთელ მსოფლიოში. გაეცანით ფინანსური თაღლითობის გავრცელებულ ტიპებს და როგორ დაიცვათ თავი მსხვერპლად ქცევისგან.');
        $crime2->setCategory('Fraud');
        $crime2->setCategoryKa('თაღლითობა');
        $crime2->setIsPublished(true);
        $crime2->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($crime2);

        $crime3 = new Crime();
        $crime3->setTitle('Environmental Crimes and Their Consequences');
        $crime3->setTitleKa('გარემოსდაცვითი დანაშაული და მისი შედეგები');
        $crime3->setContent('Environmental crimes such as illegal logging, wildlife trafficking, and pollution have devastating long-term effects on our planet. This article explores the scope of these crimes and international efforts to combat them.');
        $crime3->setContentKa('გარემოსდაცვითი დანაშაულები, როგორიცაა უკანონო ტყის ჭრა, ველური ბუნების ტრეფიკინგი და დაბინძურება, გამანადგურებელ გრძელვადიან ეფექტებს ახდენს ჩვენს პლანეტაზე. ეს სტატია იკვლევს ამ დანაშაულების მასშტაბებს და საერთაშორისო ძალისხმევას მათთან საბრძოლველად.');
        $crime3->setCategory('Environmental');
        $crime3->setCategoryKa('გარემოსდაცვითი');
        $crime3->setIsPublished(true);
        $crime3->setCreatedAt(new \DateTimeImmutable());
        $manager->persist($crime3);

        $manager->flush();
    }
}
