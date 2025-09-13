<?php
// This script checks CRUD functionality for all entities accessible to users

// Define colors for console output
define('GREEN', "\033[32m");
define('RED', "\033[31m");
define('YELLOW', "\033[33m");
define('RESET', "\033[0m");

// Load Symfony environment
require dirname(__DIR__).'/vendor/autoload.php';

use Symfony\Component\Dotenv\Dotenv;

if (method_exists(Dotenv::class, 'bootEnv')) {
    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
}

$kernel = new \App\Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();

// Get services
$container = $kernel->getContainer();
$doctrine = $container->get('doctrine');
$entityManager = $doctrine->getManager();
$userRepository = $doctrine->getRepository(\App\Entity\User::class);

// Find a test user
$testUser = $userRepository->findOneBy(['email' => 'user@pcs.ge']);
if (!$testUser) {
    echo RED . "Test user not found. Make sure there's a user with email user@pcs.ge" . RESET . PHP_EOL;
    exit(1);
}

echo YELLOW . "Starting CRUD verification for all user-accessible entities..." . RESET . PHP_EOL;
echo "Using test user: " . $testUser->getEmail() . PHP_EOL;
echo "=====================================================" . PHP_EOL . PHP_EOL;

// Test entities
testResearchPaper($entityManager);
testBlogPost($entityManager);
testStatistics($entityManager);
testProject($entityManager);
testProgram($entityManager);

echo YELLOW . "=====================================================" . RESET . PHP_EOL;
echo GREEN . "CRUD verification completed!" . RESET . PHP_EOL;

// Research Paper tests
function testResearchPaper($entityManager) {
    echo YELLOW . "Testing Research Paper CRUD operations:" . RESET . PHP_EOL;
    
    // Create
    echo "  CREATE: ";
    $entity = new \App\Entity\ResearchPaper();
    $entity->setTitle('Test Research Paper');
    $entity->setTitleKa('ტესტური კვლევითი ნაშრომი');
    $entity->setAbstract('This is a test abstract for CRUD verification.');
    $entity->setAbstractKa('ეს არის ტესტური აბსტრაქტი CRUD შემოწმებისთვის.');
    $entity->setAuthors('Test Author');
    $entity->setAuthorsKa('ტესტური ავტორი');
    $entity->setCreatedBy($entityManager->getRepository(\App\Entity\User::class)->findOneBy(['email' => 'user@pcs.ge']));
    $entity->setStatus(\App\Enum\ContentStatus::DRAFT);
    
    try {
        $entityManager->persist($entity);
        $entityManager->flush();
        echo GREEN . "Success ✓" . RESET . " (ID: " . $entity->getId() . ")" . PHP_EOL;
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
        return;
    }
    
    // Read
    echo "  READ: ";
    try {
        $savedEntity = $entityManager->getRepository(\App\Entity\ResearchPaper::class)->find($entity->getId());
        if ($savedEntity && $savedEntity->getTitle() === 'Test Research Paper') {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Entity not found or data incorrect" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    // Update
    echo "  UPDATE: ";
    try {
        $savedEntity->setTitle('Updated Research Paper');
        $entityManager->flush();
        $entityManager->refresh($savedEntity);
        
        if ($savedEntity->getTitle() === 'Updated Research Paper') {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Update not applied correctly" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    // Delete
    echo "  DELETE: ";
    try {
        $id = $savedEntity->getId();
        $entityManager->remove($savedEntity);
        $entityManager->flush();
        
        $deletedEntity = $entityManager->getRepository(\App\Entity\ResearchPaper::class)->find($id);
        if (!$deletedEntity) {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Entity still exists after deletion" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    echo PHP_EOL;
}

// Blog Post tests
function testBlogPost($entityManager) {
    echo YELLOW . "Testing Blog Post CRUD operations:" . RESET . PHP_EOL;
    
    // Create
    echo "  CREATE: ";
    $entity = new \App\Entity\BlogPost();
    $entity->setTitle('Test Blog Post');
    $entity->setTitleKa('ტესტური ბლოგის პოსტი');
    $entity->setContent('This is test content for CRUD verification.');
    $entity->setContentKa('ეს არის ტესტური შინაარსი CRUD შემოწმებისთვის.');
    $entity->setAuthor($entityManager->getRepository(\App\Entity\User::class)->findOneBy(['email' => 'user@pcs.ge']));
    $entity->setStatus(\App\Enum\ContentStatus::DRAFT);
    
    try {
        $entityManager->persist($entity);
        $entityManager->flush();
        echo GREEN . "Success ✓" . RESET . " (ID: " . $entity->getId() . ")" . PHP_EOL;
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
        return;
    }
    
    // Read
    echo "  READ: ";
    try {
        $savedEntity = $entityManager->getRepository(\App\Entity\BlogPost::class)->find($entity->getId());
        if ($savedEntity && $savedEntity->getTitle() === 'Test Blog Post') {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Entity not found or data incorrect" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    // Update
    echo "  UPDATE: ";
    try {
        $savedEntity->setTitle('Updated Blog Post');
        $entityManager->flush();
        $entityManager->refresh($savedEntity);
        
        if ($savedEntity->getTitle() === 'Updated Blog Post') {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Update not applied correctly" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    // Delete
    echo "  DELETE: ";
    try {
        $id = $savedEntity->getId();
        $entityManager->remove($savedEntity);
        $entityManager->flush();
        
        $deletedEntity = $entityManager->getRepository(\App\Entity\BlogPost::class)->find($id);
        if (!$deletedEntity) {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Entity still exists after deletion" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    echo PHP_EOL;
}

// Statistics tests
function testStatistics($entityManager) {
    echo YELLOW . "Testing Statistics CRUD operations:" . RESET . PHP_EOL;
    
    // Create
    echo "  CREATE: ";
    $entity = new \App\Entity\Statistics();
    $entity->setTitle('Test Statistics');
    $entity->setTitleKa('ტესტური სტატისტიკა');
    $entity->setDescription('This is a test description for CRUD verification.');
    $entity->setDescriptionKa('ეს არის ტესტური აღწერა CRUD შემოწმებისთვის.');
    $entity->setCategory('Test Category');
    $entity->setCategoryKa('ტესტური კატეგორია');
    $entity->setCreatedBy($entityManager->getRepository(\App\Entity\User::class)->findOneBy(['email' => 'user@pcs.ge']));
    $entity->setStatus(\App\Enum\ContentStatus::DRAFT);
    $entity->setValue(123.45);
    $entity->setUnit('units');
    
    try {
        $entityManager->persist($entity);
        $entityManager->flush();
        echo GREEN . "Success ✓" . RESET . " (ID: " . $entity->getId() . ")" . PHP_EOL;
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
        return;
    }
    
    // Read
    echo "  READ: ";
    try {
        $savedEntity = $entityManager->getRepository(\App\Entity\Statistics::class)->find($entity->getId());
        if ($savedEntity && $savedEntity->getTitle() === 'Test Statistics') {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Entity not found or data incorrect" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    // Update
    echo "  UPDATE: ";
    try {
        $savedEntity->setTitle('Updated Statistics');
        $savedEntity->setValue(987.65);
        $entityManager->flush();
        $entityManager->refresh($savedEntity);
        
        if ($savedEntity->getTitle() === 'Updated Statistics' && $savedEntity->getValue() === 987.65) {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Update not applied correctly" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    // Delete
    echo "  DELETE: ";
    try {
        $id = $savedEntity->getId();
        $entityManager->remove($savedEntity);
        $entityManager->flush();
        
        $deletedEntity = $entityManager->getRepository(\App\Entity\Statistics::class)->find($id);
        if (!$deletedEntity) {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Entity still exists after deletion" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    echo PHP_EOL;
}

// Project tests
function testProject($entityManager) {
    echo YELLOW . "Testing Project CRUD operations:" . RESET . PHP_EOL;
    
    // Create
    echo "  CREATE: ";
    $entity = new \App\Entity\Project();
    $entity->setTitle('Test Project');
    $entity->setTitleKa('ტესტური პროექტი');
    $entity->setContent('This is test content for CRUD verification.');
    $entity->setContentKa('ეს არის ტესტური შინაარსი CRUD შემოწმებისთვის.');
    $entity->setSummary('Test summary');
    $entity->setSummaryKa('ტესტური შეჯამება');
    $entity->setGoals('Test goals');
    $entity->setGoalsKa('ტესტური მიზნები');
    $entity->setCreatedBy($entityManager->getRepository(\App\Entity\User::class)->findOneBy(['email' => 'user@pcs.ge']));
    $entity->setStatus(\App\Enum\ContentStatus::DRAFT);
    
    try {
        $entityManager->persist($entity);
        $entityManager->flush();
        echo GREEN . "Success ✓" . RESET . " (ID: " . $entity->getId() . ")" . PHP_EOL;
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
        return;
    }
    
    // Read
    echo "  READ: ";
    try {
        $savedEntity = $entityManager->getRepository(\App\Entity\Project::class)->find($entity->getId());
        if ($savedEntity && $savedEntity->getTitle() === 'Test Project') {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Entity not found or data incorrect" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    // Update
    echo "  UPDATE: ";
    try {
        $savedEntity->setTitle('Updated Project');
        $savedEntity->setGoals('Updated goals');
        $entityManager->flush();
        $entityManager->refresh($savedEntity);
        
        if ($savedEntity->getTitle() === 'Updated Project' && $savedEntity->getGoals() === 'Updated goals') {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Update not applied correctly" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    // Delete
    echo "  DELETE: ";
    try {
        $id = $savedEntity->getId();
        $entityManager->remove($savedEntity);
        $entityManager->flush();
        
        $deletedEntity = $entityManager->getRepository(\App\Entity\Project::class)->find($id);
        if (!$deletedEntity) {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Entity still exists after deletion" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    echo PHP_EOL;
}

// Program tests
function testProgram($entityManager) {
    echo YELLOW . "Testing Program CRUD operations:" . RESET . PHP_EOL;
    
    // Create
    echo "  CREATE: ";
    $entity = new \App\Entity\Program();
    $entity->setTitle('Test Program');
    $entity->setTitleKa('ტესტური პროგრამა');
    $entity->setContent('This is test content for CRUD verification.');
    $entity->setContentKa('ეს არის ტესტური შინაარსი CRUD შემოწმებისთვის.');
    $entity->setShortDescription('Test short description');
    $entity->setShortDescriptionKa('ტესტური მოკლე აღწერა');
    $entity->setObjectives('Test objectives');
    $entity->setObjectivesKa('ტესტური მიზნები');
    $entity->setCreatedBy($entityManager->getRepository(\App\Entity\User::class)->findOneBy(['email' => 'user@pcs.ge']));
    $entity->setStatus(\App\Enum\ContentStatus::DRAFT);
    
    try {
        $entityManager->persist($entity);
        $entityManager->flush();
        echo GREEN . "Success ✓" . RESET . " (ID: " . $entity->getId() . ")" . PHP_EOL;
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
        return;
    }
    
    // Read
    echo "  READ: ";
    try {
        $savedEntity = $entityManager->getRepository(\App\Entity\Program::class)->find($entity->getId());
        if ($savedEntity && $savedEntity->getTitle() === 'Test Program') {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Entity not found or data incorrect" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    // Update
    echo "  UPDATE: ";
    try {
        $savedEntity->setTitle('Updated Program');
        $savedEntity->setObjectives('Updated objectives');
        $entityManager->flush();
        $entityManager->refresh($savedEntity);
        
        if ($savedEntity->getTitle() === 'Updated Program' && $savedEntity->getObjectives() === 'Updated objectives') {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Update not applied correctly" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    // Delete
    echo "  DELETE: ";
    try {
        $id = $savedEntity->getId();
        $entityManager->remove($savedEntity);
        $entityManager->flush();
        
        $deletedEntity = $entityManager->getRepository(\App\Entity\Program::class)->find($id);
        if (!$deletedEntity) {
            echo GREEN . "Success ✓" . RESET . PHP_EOL;
        } else {
            echo RED . "Failed ✗" . RESET . " Entity still exists after deletion" . PHP_EOL;
        }
    } catch (\Exception $e) {
        echo RED . "Failed ✗" . RESET . " Error: " . $e->getMessage() . PHP_EOL;
    }
    
    echo PHP_EOL;
}
