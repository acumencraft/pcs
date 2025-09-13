<?php
require_once 'vendor/autoload.php';

// Replace setter methods in NewContentFixtures.php
$filePath = __DIR__ . '/src/DataFixtures/NewContentFixtures.php';
$content = file_get_contents($filePath);

// Replace all setter methods with the proper format
$replacements = [
    'setTitle_ka' => 'setTitleKa',
    'setContent_ka' => 'setContentKa',
    'setShortDescription_ka' => 'setShortDescriptionKa',
    'setCategory_ka' => 'setCategoryKa',
    'setSummary_ka' => 'setSummaryKa',
    'setFundingSource_ka' => 'setFundingSourceKa',
    'setPartners_ka' => 'setPartnersKa',
    'setDescription_ka' => 'setDescriptionKa',
    'setSource_ka' => 'setSourceKa'
];

foreach ($replacements as $oldMethod => $newMethod) {
    $content = str_replace($oldMethod, $newMethod, $content);
}

// Write back to the file
file_put_contents($filePath, $content);

// Now fix TestDataFixtures.php
$filePath = __DIR__ . '/src/DataFixtures/TestDataFixtures.php';
if (file_exists($filePath)) {
    $content = file_get_contents($filePath);
    
    foreach ($replacements as $oldMethod => $newMethod) {
        $content = str_replace($oldMethod, $newMethod, $content);
    }
    
    // Also fix status methods
    $content = str_replace("setStatus('Ongoing')", "setStatus(\\App\\Enum\\ContentStatus::PUBLISHED)", $content);
    $content = str_replace("setStatus('Completed')", "setStatus(\\App\\Enum\\ContentStatus::PUBLISHED)", $content);
    $content = str_replace("setStatus('Active')", "setStatus(\\App\\Enum\\ContentStatus::PUBLISHED)", $content);
    
    // Write back to the file
    file_put_contents($filePath, $content);
    echo "TestDataFixtures.php updated successfully!\n";
}

echo "Files updated successfully!\n";
