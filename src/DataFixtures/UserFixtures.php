<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create admin user
        $adminUser = new User();
        $adminUser->setEmail('admin@pcs.ge');
        $adminUser->setRoles(['ROLE_ADMIN']);
        $adminUser->setPassword($this->passwordHasher->hashPassword(
            $adminUser,
            'admin123'
        ));
        $manager->persist($adminUser);
        
        // Create editor user
        $editorUser = new User();
        $editorUser->setEmail('editor@pcs.ge');
        $editorUser->setRoles(['ROLE_EDITOR']);
        $editorUser->setPassword($this->passwordHasher->hashPassword(
            $editorUser,
            'editor123'
        ));
        $manager->persist($editorUser);
        
        // Create regular user
        $regularUser = new User();
        $regularUser->setEmail('user@pcs.ge');
        $regularUser->setRoles(['ROLE_USER']);
        $regularUser->setPassword($this->passwordHasher->hashPassword(
            $regularUser,
            'user123'
        ));
        $manager->persist($regularUser);
        
        $manager->flush();

        // Add references for other fixtures
        $this->addReference('admin-user', $adminUser);
        $this->addReference('editor-user', $editorUser);
        $this->addReference('regular-user', $regularUser);
    }
}
