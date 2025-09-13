<?php
// ფაილი, რომელიც ამოწმებს FileLocator-ის მუშაობას

require_once __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Config\FileLocator;

// გზა რომელსაც იყენებს DoctrineMigrationsExtension
$dir = __DIR__ . '/vendor/doctrine/doctrine-migrations-bundle/src/DependencyInjection';
$configDir = $dir . '/../../config/';

echo "Base directory: $dir\n";
echo "Config directory calculation: $dir/../../config/\n";
echo "Resolved config directory: " . realpath($configDir) . "\n";

try {
    $locator = new FileLocator($configDir);
    
    // ვცადოთ ფაილის პოვნა
    echo "Trying to locate services.xml\n";
    $file = $locator->locate('services.xml', null, true);
    
    echo "Found file: $file\n";
    
    // შევამოწმოთ შეიცავს თუ არა გზა ორმაგ სლეშს
    if (strpos($file, '//') !== false) {
        echo "Warning: Path contains double slashes\n";
    }
    
    // შევამოწმოთ არსებობს თუ არა ფაილი
    if (file_exists($file)) {
        echo "File exists\n";
        echo "File size: " . filesize($file) . " bytes\n";
    } else {
        echo "File does not exist\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}